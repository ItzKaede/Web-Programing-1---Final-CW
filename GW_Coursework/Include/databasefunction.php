<?php
// Generic query helper so every DB call is one line.
function query($pdo, $sql, $parameters = []) {
    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);
    return $statement;
}

function logException($exception) {
    error_log(
        $exception->getMessage() .
        ' in ' . $exception->getFile() .
        ':' . $exception->getLine()
    );
}

function excerptText($text, $length = 160) {
    $text = trim(preg_replace('/\s+/', ' ', (string) $text));

    if (strlen($text) <= $length) {
        return $text;
    }

    return rtrim(substr($text, 0, max(0, $length - 3))) . '...';
}

function normaliseFilmType($filmType) {
    $filmType = strtolower(trim((string) $filmType));
    $validTypes = ['show', 'movie', 'game'];

    return in_array($filmType, $validTypes, true) ? $filmType : null;
}

function adminEmailExists($pdo, $email) {
    $email = strtolower(trim((string) $email));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    return (bool) query(
        $pdo,
        'SELECT COUNT(*)
         FROM adminuser
         WHERE email = :email',
        [':email' => $email]
    )->fetchColumn();
}

function isAdminLinkedReviewer($pdo, $reviewerId) {
    $reviewerId = filter_var($reviewerId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;

    if ($reviewerId === null) {
        return false;
    }

    return (bool) query(
        $pdo,
        'SELECT COUNT(*)
         FROM reviewer
         INNER JOIN adminuser ON adminuser.email = reviewer.email
         WHERE reviewer.id = :id',
        [':id' => $reviewerId]
    )->fetchColumn();
}

function adminOnlyPermissionCodes() {
    return [
        'manage_reviews',
        'manage_permissions',
    ];
}

function isAdminOnlyPermissionCode($permissionCode) {
    return in_array(
        strtolower(trim((string) $permissionCode)),
        adminOnlyPermissionCodes(),
        true
    );
}

function filmTypeLabel($filmType) {
    $filmType = normaliseFilmType($filmType);

    if ($filmType === 'show') {
        return 'Shows';
    }

    if ($filmType === 'game') {
        return 'Games';
    }

    return 'Movies';
}

function reviewSelectSql() {
    return 'SELECT
                review.id,
                review.reviewtext,
                review.reviewdate,
                review.rating,
                review.image,
                review.isadminreview,
                reviewer.id        AS reviewerid,
                reviewer.name      AS reviewer_name,
                reviewer.email     AS email,
                reviewer.email     AS reviewer_email,
                film.id            AS filmid,
                film.filmname      AS filmname,
                film.filmtype      AS filmtype,
                film.synopsis      AS synopsis,
                film.runtime       AS runtime,
                film.awardwins     AS awardwins,
                film.top10history  AS top10history,
                film.keycast       AS keycast,
                CASE WHEN adminuser.id IS NULL THEN 0 ELSE 1 END AS is_admin_review
            FROM review
            INNER JOIN reviewer ON review.reviewerid = reviewer.id
            INNER JOIN film      ON review.filmid = film.id
            LEFT JOIN adminuser  ON adminuser.email = reviewer.email';
}

// Count all reviews (keeps historical name from slides).
function totalJokes($pdo) {
    return query($pdo, 'SELECT COUNT(*) FROM review')->fetchColumn();
}

function listReviews($pdo, $options = []) {
    $sql = reviewSelectSql();
    $parameters = [];
    $conditions = [];

    $filmType = normaliseFilmType($options['type'] ?? null);
    if ($filmType !== null) {
        $conditions[] = 'film.filmtype = :filmtype';
        $parameters[':filmtype'] = $filmType;
    }

    $searchTerm = trim((string) ($options['search'] ?? ''));
    if ($searchTerm !== '') {
        $conditions[] = '(film.filmname LIKE :search
                        OR COALESCE(film.synopsis, "") LIKE :search
                        OR COALESCE(film.keycast, "") LIKE :search
                        OR COALESCE(review.reviewtext, "") LIKE :search)';
        $parameters[':search'] = '%' . $searchTerm . '%';
    }

    $excludeIds = array_values(array_filter(array_map('intval', $options['exclude_ids'] ?? [])));
    if ($excludeIds) {
        $placeholders = [];
        foreach ($excludeIds as $index => $excludeId) {
            $placeholder = ':exclude_' . $index;
            $placeholders[] = $placeholder;
            $parameters[$placeholder] = $excludeId;
        }
        $conditions[] = 'review.id NOT IN (' . implode(', ', $placeholders) . ')';
    }

    $filmId = filter_var($options['film_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($filmId !== false && $filmId !== null) {
        $conditions[] = 'film.id = :film_id';
        $parameters[':film_id'] = (int) $filmId;
    }

    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY review.reviewdate DESC, review.id DESC';

    $limit = filter_var($options['limit'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($limit !== false && $limit !== null) {
        $sql .= ' LIMIT ' . (int) $limit;
    }

    return query($pdo, $sql, $parameters)->fetchAll();
}

function listReviewers($pdo) {
    return query(
        $pdo,
        'SELECT reviewer.id, reviewer.name, reviewer.email
         FROM reviewer
         LEFT JOIN adminuser ON adminuser.email = reviewer.email
         WHERE adminuser.id IS NULL
         ORDER BY reviewer.name, reviewer.id'
    )->fetchAll();
}

function listFilms($pdo, $options = []) {
    $filmType = normaliseFilmType($options['type'] ?? null);

    if ($filmType === null) {
        return query(
            $pdo,
            'SELECT id, filmname, filmtype, runtime
             FROM film
             ORDER BY filmname'
        )->fetchAll();
    }

    return query(
        $pdo,
        'SELECT id, filmname, filmtype, runtime
         FROM film
         WHERE filmtype = :filmtype
         ORDER BY filmname',
        [':filmtype' => $filmType]
    )->fetchAll();
}

function getReview($pdo, $id) {
    return query($pdo, 'SELECT * FROM review WHERE id = :id', [':id' => $id])->fetch();
}

function getReviewDetails($pdo, $id) {
    $sql = reviewSelectSql() . ' WHERE review.id = :id';

    return query($pdo, $sql, [':id' => (int) $id])->fetch();
}

function normaliseCreateReviewData($source) {
    return [
        'reviewtext' => trim((string) ($source['reviewtext'] ?? '')),
        'rating' => trim((string) ($source['rating'] ?? '')),
        'reviewerid' => trim((string) ($source['reviewerid'] ?? '')),
        'filmid' => trim((string) ($source['filmid'] ?? '')),
    ];
}

function normaliseEditReviewData($source) {
    return [
        'reviewtext' => trim((string) ($source['reviewtext'] ?? '')),
        'rating' => trim((string) ($source['rating'] ?? '')),
    ];
}

function normaliseReviewerData($source) {
    return [
        'name' => trim((string) ($source['name'] ?? '')),
        'email' => strtolower(trim((string) ($source['email'] ?? ''))),
        'password' => trim((string) ($source['password'] ?? '')),
        'confirm_password' => trim((string) ($source['confirm_password'] ?? '')),
    ];
}

function normaliseFilmData($source) {
    return [
        'filmname' => trim((string) ($source['filmname'] ?? '')),
        'filmtype' => normaliseFilmType($source['filmtype'] ?? '') ?? 'movie',
        'synopsis' => trim((string) ($source['synopsis'] ?? '')),
        'runtime' => trim((string) ($source['runtime'] ?? '')),
        'awardwins' => trim((string) ($source['awardwins'] ?? '')),
        'top10history' => trim((string) ($source['top10history'] ?? '')),
        'keycast' => trim((string) ($source['keycast'] ?? '')),
    ];
}

function normaliseAdminMessageData($source) {
    return [
        'sendername' => trim((string) ($source['sendername'] ?? '')),
        'senderemail' => strtolower(trim((string) ($source['senderemail'] ?? ''))),
        'subject' => trim((string) ($source['subject'] ?? '')),
        'messagebody' => trim((string) ($source['messagebody'] ?? '')),
    ];
}

function containsDisallowedNegativeComment($reviewText) {
    $reviewText = strtolower(trim((string) $reviewText));

    if ($reviewText === '') {
        return false;
    }

    $blockedPhrases = [
        'negative comment',
    ];

    foreach ($blockedPhrases as $phrase) {
        if (str_contains($reviewText, $phrase)) {
            return true;
        }
    }

    return false;
}

function validateCreateReviewData($pdo, $data) {
    $errors = [];

    if ($data['reviewtext'] === '') {
        $errors[] = 'Review text is required.';
    } elseif (strlen($data['reviewtext']) > 2000) {
        $errors[] = 'Review text must be 2000 characters or fewer.';
    } elseif (containsDisallowedNegativeComment($data['reviewtext'])) {
        $errors[] = 'Negative comments are not allowed. Please write a constructive review.';
    }

    $rating = filter_var(
        $data['rating'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 5]]
    );
    if ($rating === false) {
        $errors[] = 'Rating must be a number between 1 and 5.';
    }

    $reviewerId = filter_var(
        $data['reviewerid'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
    if ($reviewerId === false) {
        $errors[] = 'Please choose a valid reviewer.';
    } elseif (!query($pdo, 'SELECT COUNT(*) FROM reviewer WHERE id = :id', [':id' => $reviewerId])->fetchColumn()) {
        $errors[] = 'The selected reviewer does not exist.';
    }

    $filmId = filter_var(
        $data['filmid'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
    if ($filmId === false) {
        $errors[] = 'Please choose a valid film.';
    } elseif (!query($pdo, 'SELECT COUNT(*) FROM film WHERE id = :id', [':id' => $filmId])->fetchColumn()) {
        $errors[] = 'The selected film does not exist.';
    }

    return $errors;
}

function validateEditReviewData($data) {
    $errors = [];

    if ($data['reviewtext'] === '') {
        $errors[] = 'Review text is required.';
    } elseif (strlen($data['reviewtext']) > 2000) {
        $errors[] = 'Review text must be 2000 characters or fewer.';
    } elseif (containsDisallowedNegativeComment($data['reviewtext'])) {
        $errors[] = 'Negative comments are not allowed. Please write a constructive review.';
    }

    $rating = filter_var(
        $data['rating'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 5]]
    );
    if ($rating === false) {
        $errors[] = 'Rating must be a number between 1 and 5.';
    }

    return $errors;
}

function validateReviewerData($pdo, $data, $ignoreId = null, $requirePassword = true) {
    $errors = [];
    $ignoreId = filter_var($ignoreId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;

    if ($data['name'] === '') {
        $errors[] = 'User name is required.';
    } elseif (strlen($data['name']) > 255) {
        $errors[] = 'User name must be 255 characters or fewer.';
    }

    if ($data['email'] === '') {
        $errors[] = 'User email is required.';
    } elseif (strlen($data['email']) > 255) {
        $errors[] = 'User email must be 255 characters or fewer.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid user email address.';
    } elseif (adminEmailExists($pdo, $data['email'])) {
        $errors[] = 'That email address is reserved for a local admin account.';
    } else {
        $parameters = [':email' => $data['email']];
        $sql = 'SELECT COUNT(*) FROM reviewer WHERE email = :email';

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $parameters[':id'] = $ignoreId;
        }

        if (query($pdo, $sql, $parameters)->fetchColumn()) {
            $errors[] = 'That email address is already used by another user.';
        }
    }

    $password = (string) ($data['password'] ?? '');
    $confirmPassword = (string) ($data['confirm_password'] ?? '');

    if ($requirePassword && $password === '') {
        $errors[] = 'User password is required.';
    }

    if ($password !== '') {
        if (strlen($password) < 6) {
            $errors[] = 'User password must be at least 6 characters.';
        }

        if (strlen($password) > 255) {
            $errors[] = 'User password must be 255 characters or fewer.';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Password confirmation does not match.';
        }
    }

    return $errors;
}

function validateFilmData($pdo, $data, $ignoreId = null) {
    $errors = [];
    $ignoreId = filter_var($ignoreId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;

    if ($data['filmname'] === '') {
        $errors[] = 'Film name is required.';
    } elseif (strlen($data['filmname']) > 255) {
        $errors[] = 'Film name must be 255 characters or fewer.';
    } else {
        $parameters = [':filmname' => $data['filmname']];
        $sql = 'SELECT COUNT(*) FROM film WHERE filmname = :filmname';

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $parameters[':id'] = $ignoreId;
        }

        if (query($pdo, $sql, $parameters)->fetchColumn()) {
            $errors[] = 'That film already exists.';
        }
    }

    if (normaliseFilmType($data['filmtype'] ?? null) === null) {
        $errors[] = 'Please choose a valid title type (show, movie, or game).';
    }

    if ($data['synopsis'] !== '' && strlen($data['synopsis']) > 3000) {
        $errors[] = 'Synopsis must be 3000 characters or fewer.';
    }

    if ($data['runtime'] !== '' && strlen($data['runtime']) > 50) {
        $errors[] = 'Runtime must be 50 characters or fewer.';
    }

    if ($data['awardwins'] !== '' && strlen($data['awardwins']) > 255) {
        $errors[] = 'Award wins must be 255 characters or fewer.';
    }

    if ($data['top10history'] !== '' && strlen($data['top10history']) > 255) {
        $errors[] = 'Top 10 history must be 255 characters or fewer.';
    }

    if ($data['keycast'] !== '' && strlen($data['keycast']) > 255) {
        $errors[] = 'Key cast must be 255 characters or fewer.';
    }

    return $errors;
}

function validateAdminMessageData($data) {
    $errors = [];

    if ($data['sendername'] === '') {
        $errors[] = 'Your name is required.';
    } elseif (strlen($data['sendername']) > 255) {
        $errors[] = 'Your name must be 255 characters or fewer.';
    }

    if ($data['senderemail'] === '') {
        $errors[] = 'Your email is required.';
    } elseif (strlen($data['senderemail']) > 255) {
        $errors[] = 'Your email must be 255 characters or fewer.';
    } elseif (!filter_var($data['senderemail'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($data['subject'] === '') {
        $errors[] = 'A subject is required.';
    } elseif (strlen($data['subject']) > 255) {
        $errors[] = 'The subject must be 255 characters or fewer.';
    }

    if ($data['messagebody'] === '') {
        $errors[] = 'A message is required.';
    } elseif (strlen($data['messagebody']) > 5000) {
        $errors[] = 'The message must be 5000 characters or fewer.';
    }

    return $errors;
}

function uploadReviewImage($file, $imageDirectory) {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed. Please try again.');
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('Image must be 2MB or smaller.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedTypes[$mimeType])) {
        throw new RuntimeException('Only JPG, PNG, GIF, and WEBP images are allowed.');
    }

    if (!is_dir($imageDirectory) && !mkdir($imageDirectory, 0777, true) && !is_dir($imageDirectory)) {
        throw new RuntimeException('The image folder is not writable.');
    }

    $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
    $destination = rtrim($imageDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Unable to save the uploaded image.');
    }

    return $fileName;
}

function insertReview($pdo, $reviewtext, $rating, $imageFileName, $reviewerId, $filmId, $isAdminReview = false) {
    $sql = 'INSERT INTO review SET
                reviewtext = :reviewtext,
                reviewdate = CURDATE(),
                rating     = :rating,
                image      = :image,
                reviewerid = :reviewerid,
                filmid     = :filmid,
                isadminreview = :isadminreview';

    query($pdo, $sql, [
        ':reviewtext' => $reviewtext,
        ':rating'     => (int) $rating,
        ':image'      => $imageFileName,
        ':reviewerid' => (int) $reviewerId,
        ':filmid'     => (int) $filmId,
        ':isadminreview' => $isAdminReview ? 1 : 0,
    ]);
}

function updateReview($pdo, $id, $reviewtext, $rating) {
    $sql = 'UPDATE review
            SET reviewtext = :reviewtext,
                rating     = :rating
            WHERE id = :id';

    query($pdo, $sql, [
        ':reviewtext' => $reviewtext,
        ':rating'     => (int) $rating,
        ':id'         => (int) $id,
    ]);
}

function deleteReview($pdo, $id) {
    query($pdo, 'DELETE FROM review WHERE id = :id', [':id' => (int) $id]);
}

function listPermissions($pdo, $includeAdminOnly = false) {
    $sql = 'SELECT id, permissioncode, description
            FROM permission';
    $parameters = [];

    if (!$includeAdminOnly) {
        $placeholders = [];

        foreach (adminOnlyPermissionCodes() as $index => $permissionCode) {
            $placeholder = ':admin_permission_' . $index;
            $placeholders[] = $placeholder;
            $parameters[$placeholder] = $permissionCode;
        }

        $sql .= ' WHERE permissioncode NOT IN (' . implode(', ', $placeholders) . ')';
    }

    $sql .= ' ORDER BY permissioncode';

    return query($pdo, $sql, $parameters)->fetchAll();
}

function listReviewerPermissions($pdo) {
    $sql = 'SELECT
                reviewer.id,
                reviewer.name,
                reviewer.email,
                COALESCE(
                    GROUP_CONCAT(permission.permissioncode ORDER BY permission.permissioncode SEPARATOR ", "),
                    "No permissions assigned"
                ) AS permissions
            FROM reviewer
            LEFT JOIN adminuser ON adminuser.email = reviewer.email
            LEFT JOIN reviewerpermission ON reviewer.id = reviewerpermission.reviewerid
            LEFT JOIN permission ON reviewerpermission.permissionid = permission.id
            WHERE adminuser.id IS NULL
            GROUP BY reviewer.id, reviewer.name, reviewer.email
            ORDER BY reviewer.name, reviewer.id';

    return query($pdo, $sql)->fetchAll();
}

function assignPermissionToReviewer($pdo, $reviewerId, $permissionCode, $description = null) {
    $reviewerId = (int) $reviewerId;
    $permissionCode = strtolower(trim((string) $permissionCode));
    $description = trim((string) $description);

    if ($reviewerId <= 0) {
        throw new InvalidArgumentException('A valid user must be selected.');
    }

    if ($permissionCode === '') {
        throw new InvalidArgumentException('Permission name is required.');
    }

    if (!preg_match('/^[a-z0-9_]+$/', $permissionCode)) {
        throw new InvalidArgumentException('Permission names can only contain letters, numbers, and underscores.');
    }

    if (isAdminOnlyPermissionCode($permissionCode)) {
        throw new InvalidArgumentException('Administrative permissions are reserved for the local admin account.');
    }

    $pdo->beginTransaction();

    try {
        $reviewer = query(
            $pdo,
            'SELECT reviewer.id
             FROM reviewer
             LEFT JOIN adminuser ON adminuser.email = reviewer.email
             WHERE reviewer.id = :id
               AND adminuser.id IS NULL',
            [':id' => $reviewerId]
        )->fetch();

        if (!$reviewer) {
            throw new InvalidArgumentException('The selected user does not exist or cannot receive reviewer permissions.');
        }

        $permission = query(
            $pdo,
            'SELECT id FROM permission WHERE permissioncode = :permissioncode',
            [':permissioncode' => $permissionCode]
        )->fetch();

        if (!$permission) {
            query(
                $pdo,
                'INSERT INTO permission (permissioncode, description)
                 VALUES (:permissioncode, :description)',
                [
                    ':permissioncode' => $permissionCode,
                    ':description' => $description !== '' ? $description : null,
                ]
            );

            $permissionId = (int) $pdo->lastInsertId();
        } else {
            $permissionId = (int) $permission['id'];

            if ($description !== '') {
                query(
                    $pdo,
                    'UPDATE permission
                     SET description = :description
                     WHERE id = :id',
                    [
                        ':description' => $description,
                        ':id' => $permissionId,
                    ]
                );
            }
        }

        query(
            $pdo,
            'INSERT IGNORE INTO reviewerpermission (reviewerid, permissionid)
             VALUES (:reviewerid, :permissionid)',
            [
                ':reviewerid' => $reviewerId,
                ':permissionid' => $permissionId,
            ]
        );

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}

function deleteImageFile($imageDirectory, $imageFileName) {
    $safeFileName = basename((string) $imageFileName);

    if ($safeFileName === '') {
        return;
    }

    $imagePath = rtrim($imageDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $safeFileName;

    if (is_file($imagePath) && !unlink($imagePath)) {
        error_log('Unable to delete image file: ' . $imagePath);
    }
}

function deleteReviewAndImage($pdo, $id, $imageDirectory) {
    $review = getReview($pdo, $id);

    if (!$review) {
        throw new InvalidArgumentException('Review not found.');
    }

    query($pdo, 'DELETE FROM review WHERE id = :id', [':id' => (int) $id]);

    if (!empty($review['image'])) {
        deleteImageFile($imageDirectory, $review['image']);
    }
}

function listReviewerDirectory($pdo) {
    $sql = 'SELECT
                reviewer.id,
                reviewer.name,
                reviewer.email,
                COUNT(review.id) AS review_count
            FROM reviewer
            LEFT JOIN adminuser ON adminuser.email = reviewer.email
            LEFT JOIN review ON review.reviewerid = reviewer.id
            WHERE adminuser.id IS NULL
            GROUP BY reviewer.id, reviewer.name, reviewer.email
            ORDER BY reviewer.name, reviewer.id';

    return query($pdo, $sql)->fetchAll();
}

function getReviewer($pdo, $id) {
    return query(
        $pdo,
        'SELECT id, name, email, passwordhash
         FROM reviewer
         WHERE id = :id',
        [':id' => (int) $id]
    )->fetch();
}

function insertReviewer($pdo, $name, $email, $password) {
    query(
        $pdo,
        'INSERT INTO reviewer (name, email, passwordhash) VALUES (:name, :email, :passwordhash)',
        [
            ':name' => $name,
            ':email' => $email,
            ':passwordhash' => password_hash($password, PASSWORD_DEFAULT),
        ]
    );
}

function updateReviewer($pdo, $id, $name, $email, $password = '') {
    $sql = 'UPDATE reviewer
            SET name = :name,
                email = :email';
    $parameters = [
        ':name' => $name,
        ':email' => $email,
        ':id' => (int) $id,
    ];

    if (trim((string) $password) !== '') {
        $sql .= ', passwordhash = :passwordhash';
        $parameters[':passwordhash'] = password_hash($password, PASSWORD_DEFAULT);
    }

    $sql .= ' WHERE id = :id';

    query($pdo, $sql, $parameters);
}

function deleteReviewerAndReviews($pdo, $id, $imageDirectory) {
    $reviewer = getReviewer($pdo, $id);

    if (!$reviewer) {
        throw new InvalidArgumentException('User not found.');
    }

    if (isAdminLinkedReviewer($pdo, $id)) {
        throw new InvalidArgumentException('The local admin user is managed separately and cannot be deleted here.');
    }

    $imageFileNames = query(
        $pdo,
        'SELECT image
         FROM review
         WHERE reviewerid = :id
           AND image IS NOT NULL
           AND image <> ""',
        [':id' => (int) $id]
    )->fetchAll(PDO::FETCH_COLUMN);

    query($pdo, 'DELETE FROM reviewer WHERE id = :id', [':id' => (int) $id]);

    foreach (array_unique($imageFileNames) as $imageFileName) {
        deleteImageFile($imageDirectory, $imageFileName);
    }
}

function listFilmDirectory($pdo) {
    $sql = 'SELECT
                film.id,
                film.filmname,
                film.filmtype,
                film.runtime,
                COUNT(review.id) AS review_count
            FROM film
            LEFT JOIN review ON review.filmid = film.id
            GROUP BY film.id, film.filmname, film.filmtype, film.runtime
            ORDER BY film.filmname, film.id';

    return query($pdo, $sql)->fetchAll();
}

function getFilm($pdo, $id) {
    return query(
        $pdo,
        'SELECT
            id,
            filmname,
            filmtype,
            synopsis,
            runtime,
            awardwins,
            top10history,
            keycast
         FROM film
         WHERE id = :id',
        [':id' => (int) $id]
    )->fetch();
}

function insertFilm($pdo, $filmData) {
    query(
        $pdo,
        'INSERT INTO film
            (filmname, filmtype, synopsis, runtime, awardwins, top10history, keycast)
         VALUES
            (:filmname, :filmtype, :synopsis, :runtime, :awardwins, :top10history, :keycast)',
        [
            ':filmname' => $filmData['filmname'],
            ':filmtype' => $filmData['filmtype'],
            ':synopsis' => $filmData['synopsis'] !== '' ? $filmData['synopsis'] : null,
            ':runtime' => $filmData['runtime'] !== '' ? $filmData['runtime'] : null,
            ':awardwins' => $filmData['awardwins'] !== '' ? $filmData['awardwins'] : null,
            ':top10history' => $filmData['top10history'] !== '' ? $filmData['top10history'] : null,
            ':keycast' => $filmData['keycast'] !== '' ? $filmData['keycast'] : null,
        ]
    );
}

function updateFilm($pdo, $id, $filmData) {
    query(
        $pdo,
        'UPDATE film
         SET filmname = :filmname,
             filmtype = :filmtype,
             synopsis = :synopsis,
             runtime = :runtime,
             awardwins = :awardwins,
             top10history = :top10history,
             keycast = :keycast
         WHERE id = :id',
        [
            ':filmname' => $filmData['filmname'],
            ':filmtype' => $filmData['filmtype'],
            ':synopsis' => $filmData['synopsis'] !== '' ? $filmData['synopsis'] : null,
            ':runtime' => $filmData['runtime'] !== '' ? $filmData['runtime'] : null,
            ':awardwins' => $filmData['awardwins'] !== '' ? $filmData['awardwins'] : null,
            ':top10history' => $filmData['top10history'] !== '' ? $filmData['top10history'] : null,
            ':keycast' => $filmData['keycast'] !== '' ? $filmData['keycast'] : null,
            ':id' => (int) $id,
        ]
    );
}

function deleteFilmAndReviews($pdo, $id, $imageDirectory) {
    $film = getFilm($pdo, $id);

    if (!$film) {
        throw new InvalidArgumentException('Film not found.');
    }

    $imageFileNames = query(
        $pdo,
        'SELECT image
         FROM review
         WHERE filmid = :id
           AND image IS NOT NULL
           AND image <> ""',
        [':id' => (int) $id]
    )->fetchAll(PDO::FETCH_COLUMN);

    query($pdo, 'DELETE FROM film WHERE id = :id', [':id' => (int) $id]);

    foreach (array_unique($imageFileNames) as $imageFileName) {
        deleteImageFile($imageDirectory, $imageFileName);
    }
}

function countFilms($pdo, $filmType = null) {
    $filmType = normaliseFilmType($filmType);

    if ($filmType === null) {
        return (int) query($pdo, 'SELECT COUNT(*) FROM film')->fetchColumn();
    }

    return (int) query(
        $pdo,
        'SELECT COUNT(*)
         FROM film
         WHERE filmtype = :filmtype',
        [':filmtype' => $filmType]
    )->fetchColumn();
}

function countReviewsForReviewer($pdo, $reviewerId) {
    return (int) query(
        $pdo,
        'SELECT COUNT(*)
         FROM review
         WHERE reviewerid = :reviewerid',
        [':reviewerid' => (int) $reviewerId]
    )->fetchColumn();
}

function listFilmsWithPosters($pdo) {
    $sql = 'SELECT
                film.id,
                film.filmname,
                film.filmtype,
                film.synopsis,
                film.runtime,
                film.awardwins,
                film.top10history,
                film.keycast,
                COUNT(review.id) AS review_count,
                (
                    SELECT review2.image
                    FROM review AS review2
                    WHERE review2.filmid = film.id
                      AND review2.image IS NOT NULL
                      AND review2.image <> ""
                    ORDER BY review2.reviewdate DESC, review2.id DESC
                    LIMIT 1
                ) AS poster_image
            FROM film
            LEFT JOIN review ON review.filmid = film.id
            GROUP BY
                film.id,
                film.filmname,
                film.filmtype,
                film.synopsis,
                film.runtime,
                film.awardwins,
                film.top10history,
                film.keycast
            ORDER BY film.filmname, film.id';

    return query($pdo, $sql)->fetchAll();
}

function getFilmCatalogueEntry($pdo, $filmId) {
    $filmId = (int) $filmId;

    if ($filmId <= 0) {
        return null;
    }

    $sql = 'SELECT
                film.id,
                film.filmname,
                film.filmtype,
                film.synopsis,
                film.runtime,
                film.awardwins,
                film.top10history,
                film.keycast,
                COUNT(review.id) AS review_count,
                (
                    SELECT review2.image
                    FROM review AS review2
                    WHERE review2.filmid = film.id
                      AND review2.image IS NOT NULL
                      AND review2.image <> ""
                    ORDER BY review2.reviewdate DESC, review2.id DESC
                    LIMIT 1
                ) AS poster_image
            FROM film
            LEFT JOIN review ON review.filmid = film.id
            WHERE film.id = :filmid
            GROUP BY
                film.id,
                film.filmname,
                film.filmtype,
                film.synopsis,
                film.runtime,
                film.awardwins,
                film.top10history,
                film.keycast';

    return query($pdo, $sql, [':filmid' => $filmId])->fetch();
}

function listReviewsForFilm($pdo, $filmId) {
    return listReviews($pdo, ['film_id' => (int) $filmId]);
}

function getReviewerByEmail($pdo, $email) {
    $email = strtolower(trim((string) $email));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return null;
    }

    return query(
        $pdo,
        'SELECT id, name, email, passwordhash
         FROM reviewer
         WHERE email = :email',
        [':email' => $email]
    )->fetch();
}

function getOrCreateReviewerForAdmin($pdo, $adminUser) {
    $adminEmail = strtolower(trim((string) ($adminUser['email'] ?? '')));
    $displayName = trim((string) ($adminUser['displayname'] ?? 'Admin'));

    if ($adminEmail === '' || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Invalid admin account email.');
    }

    $reviewer = getReviewerByEmail($pdo, $adminEmail);

    if ($reviewer) {
        if (empty($reviewer['passwordhash'])) {
            updateReviewer($pdo, (int) $reviewer['id'], $displayName, $adminEmail, bin2hex(random_bytes(8)));
            $reviewer = getReviewer($pdo, (int) $reviewer['id']);
        }

        return $reviewer;
    }

    $generatedPassword = bin2hex(random_bytes(8));
    insertReviewer($pdo, $displayName, $adminEmail, $generatedPassword);

    return getReviewerByEmail($pdo, $adminEmail);
}

function insertModerationNotice($pdo, $reviewerId, $filmId, $reason, $adminEmail) {
    $reviewerId = (int) $reviewerId;
    $filmId = filter_var($filmId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
    $reason = trim((string) $reason);
    $adminEmail = strtolower(trim((string) $adminEmail));

    if ($reviewerId <= 0 || $reason === '' || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Invalid moderation notice data.');
    }

    query(
        $pdo,
        'INSERT INTO moderationnotice
            (reviewerid, filmid, reason, adminemail)
         VALUES
            (:reviewerid, :filmid, :reason, :adminemail)',
        [
            ':reviewerid' => $reviewerId,
            ':filmid' => $filmId,
            ':reason' => $reason,
            ':adminemail' => $adminEmail,
        ]
    );
}

function listModerationNoticesForReviewer($pdo, $reviewerId) {
    $reviewerId = (int) $reviewerId;

    if ($reviewerId <= 0) {
        return [];
    }

    return query(
        $pdo,
        'SELECT
            moderationnotice.id,
            moderationnotice.reason,
            moderationnotice.adminemail,
            moderationnotice.createdat,
            film.filmname
         FROM moderationnotice
         LEFT JOIN film ON film.id = moderationnotice.filmid
         WHERE moderationnotice.reviewerid = :reviewerid
         ORDER BY moderationnotice.createdat DESC, moderationnotice.id DESC',
        [':reviewerid' => $reviewerId]
    )->fetchAll();
}

function listReviewsByIds($pdo, $reviewIds) {
    $reviewIds = array_values(array_filter(array_map('intval', (array) $reviewIds)));

    if (!$reviewIds) {
        return [];
    }

    $placeholders = [];
    $parameters = [];
    foreach ($reviewIds as $index => $reviewId) {
        $placeholder = ':review_' . $index;
        $placeholders[] = $placeholder;
        $parameters[$placeholder] = $reviewId;
    }

    $sql = reviewSelectSql() .
        ' WHERE review.id IN (' . implode(', ', $placeholders) . ')' .
        ' ORDER BY FIELD(review.id, ' . implode(', ', $reviewIds) . ')';

    return query($pdo, $sql, $parameters)->fetchAll();
}

function ensureViewerProfile() {
    if (session_status() === PHP_SESSION_NONE) {
        if (function_exists('startAdminSession')) {
            startAdminSession();
        } else {
            session_start();
        }
    }

    if (!isset($_SESSION['viewer_profile']) || !is_array($_SESSION['viewer_profile'])) {
        $_SESSION['viewer_profile'] = [
            'film_scores' => [],
            'type_scores' => [],
            'hub' => [
                'continue_watching' => [],
                'my_list' => [],
                'remind_me' => [],
            ],
        ];
    }

    foreach (['continue_watching', 'my_list', 'remind_me'] as $listName) {
        if (!isset($_SESSION['viewer_profile']['hub'][$listName]) || !is_array($_SESSION['viewer_profile']['hub'][$listName])) {
            $_SESSION['viewer_profile']['hub'][$listName] = [];
        }
    }
}

function trackReviewInteraction($review) {
    ensureViewerProfile();

    $reviewId = (int) ($review['id'] ?? 0);
    $filmId = (int) ($review['filmid'] ?? 0);
    $filmType = normaliseFilmType($review['filmtype'] ?? '');
    $interactionTime = time();

    if ($filmId > 0) {
        $_SESSION['viewer_profile']['film_scores'][$filmId] = ((int) ($_SESSION['viewer_profile']['film_scores'][$filmId] ?? 0)) + 1;
    }

    if ($filmType !== null) {
        $_SESSION['viewer_profile']['type_scores'][$filmType] = ((int) ($_SESSION['viewer_profile']['type_scores'][$filmType] ?? 0)) + 1;
    }

    if ($reviewId > 0) {
        $_SESSION['viewer_profile']['hub']['continue_watching'][(string) $reviewId] = $interactionTime;
    }
}

function trackBrowseTypePreference($filmType) {
    ensureViewerProfile();
    $filmType = normaliseFilmType($filmType);

    if ($filmType === null) {
        return;
    }

    $_SESSION['viewer_profile']['type_scores'][$filmType] = ((int) ($_SESSION['viewer_profile']['type_scores'][$filmType] ?? 0)) + 1;
}

function setHubReviewState($listName, $reviewId, $enabled) {
    ensureViewerProfile();

    $allowedLists = ['continue_watching', 'my_list', 'remind_me'];
    $reviewId = (int) $reviewId;

    if (!in_array($listName, $allowedLists, true) || $reviewId <= 0) {
        return;
    }

    if ($enabled) {
        $_SESSION['viewer_profile']['hub'][$listName][(string) $reviewId] = time();
        return;
    }

    unset($_SESSION['viewer_profile']['hub'][$listName][(string) $reviewId]);
}

function normaliseHubListName($listName) {
    $listName = trim((string) $listName);
    $allowedLists = ['continue_watching', 'my_list', 'remind_me'];

    return in_array($listName, $allowedLists, true) ? $listName : null;
}

function parseHubToggleRequest($source) {
    $listName = normaliseHubListName($source['hub_list'] ?? null);
    $reviewId = filter_var($source['review_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($listName === null || $reviewId === false) {
        return null;
    }

    $enabled = filter_var(
        $source['hub_enabled'] ?? null,
        FILTER_VALIDATE_BOOLEAN,
        FILTER_NULL_ON_FAILURE
    );

    if ($enabled === null) {
        return null;
    }

    return [
        'list_name' => $listName,
        'review_id' => (int) $reviewId,
        'enabled' => (bool) $enabled,
    ];
}

function isReviewInHubList($listName, $reviewId) {
    ensureViewerProfile();

    $listName = normaliseHubListName($listName);
    $reviewId = (int) $reviewId;

    if ($listName === null || $reviewId <= 0) {
        return false;
    }

    return isset($_SESSION['viewer_profile']['hub'][$listName][(string) $reviewId]);
}

function getHubReviewIds($listName, $limit = 24) {
    ensureViewerProfile();

    $listItems = $_SESSION['viewer_profile']['hub'][$listName] ?? [];
    if (!is_array($listItems) || !$listItems) {
        return [];
    }

    arsort($listItems, SORT_NUMERIC);

    $reviewIds = array_map('intval', array_keys($listItems));

    $limit = filter_var($limit, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 24;

    return array_slice($reviewIds, 0, $limit);
}

function getPreferredFilmType() {
    ensureViewerProfile();
    $typeScores = $_SESSION['viewer_profile']['type_scores'] ?? [];

    if (!is_array($typeScores) || !$typeScores) {
        return null;
    }

    arsort($typeScores, SORT_NUMERIC);

    foreach ($typeScores as $filmType => $score) {
        $normalised = normaliseFilmType($filmType);
        if ($normalised !== null && (int) $score > 0) {
            return $normalised;
        }
    }

    return null;
}

function getPreferredFilmIds($limit = 6) {
    ensureViewerProfile();
    $filmScores = $_SESSION['viewer_profile']['film_scores'] ?? [];

    if (!is_array($filmScores) || !$filmScores) {
        return [];
    }

    arsort($filmScores, SORT_NUMERIC);
    $limit = filter_var($limit, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 6;

    return array_slice(array_map('intval', array_keys($filmScores)), 0, $limit);
}

function listRecommendedReviews($pdo, $limit = 8, $excludeReviewIds = []) {
    $limit = filter_var($limit, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 8;
    $excludeReviewIds = array_values(array_filter(array_map('intval', (array) $excludeReviewIds)));

    $preferredFilmIds = getPreferredFilmIds($limit);
    $recommended = [];

    if ($preferredFilmIds) {
        $sql = reviewSelectSql();
        $parameters = [];

        $filmPlaceholders = [];
        foreach ($preferredFilmIds as $index => $filmId) {
            $placeholder = ':film_' . $index;
            $filmPlaceholders[] = $placeholder;
            $parameters[$placeholder] = $filmId;
        }

        $conditions = ['film.id IN (' . implode(', ', $filmPlaceholders) . ')'];

        if ($excludeReviewIds) {
            $excludePlaceholders = [];
            foreach ($excludeReviewIds as $index => $reviewId) {
                $placeholder = ':exclude_' . $index;
                $excludePlaceholders[] = $placeholder;
                $parameters[$placeholder] = $reviewId;
            }
            $conditions[] = 'review.id NOT IN (' . implode(', ', $excludePlaceholders) . ')';
        }

        $sql .= ' WHERE ' . implode(' AND ', $conditions);
        $sql .= ' ORDER BY review.reviewdate DESC, review.id DESC LIMIT ' . (int) $limit;

        $recommended = query($pdo, $sql, $parameters)->fetchAll();
    }

    if (count($recommended) >= $limit) {
        return $recommended;
    }

    $preferredType = getPreferredFilmType();
    if ($preferredType === null) {
        return $recommended;
    }

    $currentIds = array_map(static function ($review) {
        return (int) $review['id'];
    }, $recommended);

    $additional = listReviews($pdo, [
        'type' => $preferredType,
        'exclude_ids' => array_merge($excludeReviewIds, $currentIds),
        'limit' => $limit - count($recommended),
    ]);

    return array_merge($recommended, $additional);
}

function insertAdminMessage($pdo, $senderName, $senderEmail, $subject, $messageBody) {
    query(
        $pdo,
        'INSERT INTO adminmessage
            (sendername, senderemail, subject, messagebody)
         VALUES
            (:sendername, :senderemail, :subject, :messagebody)',
        [
            ':sendername' => $senderName,
            ':senderemail' => $senderEmail,
            ':subject' => $subject,
            ':messagebody' => $messageBody,
        ]
    );
}

function listAdminMessages($pdo) {
    return query(
        $pdo,
        'SELECT id, sendername, senderemail, subject, messagebody, createdat
         FROM adminmessage
         ORDER BY createdat DESC, id DESC'
    )->fetchAll();
}
