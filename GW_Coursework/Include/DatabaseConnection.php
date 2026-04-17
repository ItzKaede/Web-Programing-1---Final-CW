<?php
$databaseName = 'coursework_gw';

$pdo = new PDO('mysql:host=localhost:3307;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create the coursework database and core tables automatically if they do not exist yet.
$pdo->exec(
    "CREATE DATABASE IF NOT EXISTS `$databaseName`
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_general_ci"
);
$pdo->exec("USE `$databaseName`");

$schemaStatements = [
    'CREATE TABLE IF NOT EXISTS adminuser (
        id INT NOT NULL AUTO_INCREMENT,
        email VARCHAR(255) NOT NULL,
        passwordhash VARCHAR(255) NOT NULL,
        displayname VARCHAR(255) NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci',
    'CREATE TABLE IF NOT EXISTS reviewer (
        id INT NOT NULL AUTO_INCREMENT,
        name VARCHAR(255) DEFAULT NULL,
        email VARCHAR(255) DEFAULT NULL,
        passwordhash VARCHAR(255) DEFAULT NULL,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci',
    'CREATE TABLE IF NOT EXISTS film (
        id INT NOT NULL AUTO_INCREMENT,
        filmname VARCHAR(255) DEFAULT NULL,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci',
    'CREATE TABLE IF NOT EXISTS review (
        id INT NOT NULL AUTO_INCREMENT,
        reviewtext TEXT DEFAULT NULL,
        reviewdate DATE NOT NULL,
        rating INT DEFAULT NULL,
        image VARCHAR(255) DEFAULT NULL,
        reviewerid INT DEFAULT NULL,
        filmid INT DEFAULT NULL,
        PRIMARY KEY (id),
        KEY reviewerid (reviewerid),
        KEY filmid (filmid),
        CONSTRAINT review_ibfk_1 FOREIGN KEY (reviewerid) REFERENCES reviewer (id) ON DELETE CASCADE,
        CONSTRAINT review_ibfk_2 FOREIGN KEY (filmid) REFERENCES film (id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci',
    'CREATE TABLE IF NOT EXISTS adminmessage (
        id INT NOT NULL AUTO_INCREMENT,
        sendername VARCHAR(255) NOT NULL,
        senderemail VARCHAR(255) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        messagebody TEXT NOT NULL,
        createdat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci',
    'CREATE TABLE IF NOT EXISTS moderationnotice (
        id INT NOT NULL AUTO_INCREMENT,
        reviewerid INT NOT NULL,
        filmid INT DEFAULT NULL,
        reason TEXT NOT NULL,
        adminemail VARCHAR(255) NOT NULL,
        createdat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY reviewerid (reviewerid),
        KEY filmid (filmid),
        CONSTRAINT moderationnotice_ibfk_1 FOREIGN KEY (reviewerid) REFERENCES reviewer (id) ON DELETE CASCADE,
        CONSTRAINT moderationnotice_ibfk_2 FOREIGN KEY (filmid) REFERENCES film (id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci',
    'CREATE TABLE IF NOT EXISTS permission (
        id INT NOT NULL AUTO_INCREMENT,
        permissioncode VARCHAR(100) NOT NULL,
        description VARCHAR(255) DEFAULT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY permissioncode (permissioncode)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci',
    'CREATE TABLE IF NOT EXISTS reviewerpermission (
        reviewerid INT NOT NULL,
        permissionid INT NOT NULL,
        PRIMARY KEY (reviewerid, permissionid),
        KEY permissionid (permissionid),
        CONSTRAINT reviewerpermission_ibfk_1 FOREIGN KEY (reviewerid) REFERENCES reviewer (id) ON DELETE CASCADE,
        CONSTRAINT reviewerpermission_ibfk_2 FOREIGN KEY (permissionid) REFERENCES permission (id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci',
];

foreach ($schemaStatements as $statement) {
    $pdo->exec($statement);
}

$columnExistsStatement = $pdo->prepare(
    'SELECT COUNT(*)
     FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = :schema
       AND TABLE_NAME = :table_name
       AND COLUMN_NAME = :column_name'
);

$ensureColumn = static function ($tableName, $columnName, $definition) use ($pdo, $databaseName, $columnExistsStatement) {
    $columnExistsStatement->execute([
        ':schema' => $databaseName,
        ':table_name' => $tableName,
        ':column_name' => $columnName,
    ]);

    if ((int) $columnExistsStatement->fetchColumn() > 0) {
        return;
    }

    $pdo->exec("ALTER TABLE `$tableName` ADD COLUMN `$columnName` $definition");
};

$ensureColumn('film', 'filmtype', "VARCHAR(20) NOT NULL DEFAULT 'movie' AFTER `filmname`");
$ensureColumn('film', 'synopsis', "TEXT DEFAULT NULL AFTER `filmtype`");
$ensureColumn('film', 'runtime', "VARCHAR(50) DEFAULT NULL AFTER `synopsis`");
$ensureColumn('film', 'awardwins', "VARCHAR(255) DEFAULT NULL AFTER `runtime`");
$ensureColumn('film', 'top10history', "VARCHAR(255) DEFAULT NULL AFTER `awardwins`");
$ensureColumn('film', 'keycast', "VARCHAR(255) DEFAULT NULL AFTER `top10history`");
$ensureColumn('reviewer', 'passwordhash', "VARCHAR(255) DEFAULT NULL AFTER `email`");
$ensureColumn('review', 'isadminreview', "TINYINT(1) NOT NULL DEFAULT 0 AFTER `filmid`");

$seedReviewerPassword = $pdo->prepare(
    'UPDATE reviewer
     SET passwordhash = :passwordhash
     WHERE passwordhash IS NULL OR passwordhash = ""'
);

$seedReviewerPassword->execute([
    ':passwordhash' => password_hash('User123!', PASSWORD_DEFAULT),
]);

$seedAdmin = $pdo->prepare(
    'INSERT IGNORE INTO adminuser (email, passwordhash, displayname)
     VALUES (:email, :passwordhash, :displayname)'
);

$seedAdmin->execute([
    ':email' => 'admin@coursework.local',
    ':passwordhash' => password_hash('Admin123!', PASSWORD_DEFAULT),
    ':displayname' => 'Coursework Admin',
]);

$seedPermission = $pdo->prepare(
    'INSERT IGNORE INTO permission (permissioncode, description)
     VALUES (:permissioncode, :description)'
);

$defaultReviewerPermissions = [
    [
        'permissioncode' => 'add_review',
        'description' => 'Can add film reviews.',
    ],
    [
        'permissioncode' => 'edit_review',
        'description' => 'Can edit film reviews.',
    ],
    [
        'permissioncode' => 'delete_review',
        'description' => 'Can delete film reviews.',
    ],
    [
        'permissioncode' => 'add_image',
        'description' => 'Can upload images for reviews.',
    ],
    [
        'permissioncode' => 'rate_review',
        'description' => 'Can give a rating from 1 to 5.',
    ],
];

$adminPermissions = [
    [
        'permissioncode' => 'manage_reviews',
        'description' => 'Can manage all review actions.',
    ],
    [
        'permissioncode' => 'manage_permissions',
        'description' => 'Can assign permissions to other users.',
    ],
];

foreach (array_merge($defaultReviewerPermissions, $adminPermissions) as $permission) {
    $seedPermission->execute($permission);
}

$assignDefaultPermission = $pdo->prepare(
    'INSERT IGNORE INTO reviewerpermission (reviewerid, permissionid)
     SELECT reviewer.id, permission.id
     FROM reviewer
     LEFT JOIN adminuser ON adminuser.email = reviewer.email
     INNER JOIN permission ON permission.permissioncode = :permissioncode
     WHERE adminuser.id IS NULL'
);

$removeAdminReviewerPermissions = $pdo->prepare(
    'DELETE reviewerpermission
     FROM reviewerpermission
     INNER JOIN reviewer ON reviewer.id = reviewerpermission.reviewerid
     INNER JOIN adminuser ON adminuser.email = reviewer.email'
);

$removeAdminOnlyReviewerPermissions = $pdo->prepare(
    'DELETE reviewerpermission
     FROM reviewerpermission
     INNER JOIN permission ON permission.id = reviewerpermission.permissionid
     WHERE permission.permissioncode IN ("manage_reviews", "manage_permissions")'
);

foreach ($defaultReviewerPermissions as $permission) {
    $assignDefaultPermission->execute([
        ':permissioncode' => $permission['permissioncode'],
    ]);
}

$removeAdminReviewerPermissions->execute();
$removeAdminOnlyReviewerPermissions->execute();

// NOTE: DB connection now bootstraps the coursework database schema automatically.
