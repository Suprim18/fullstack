<?php
// edit.php - UPDATE: load a course, show it in a form, save changes (and a new image).
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// 1. Get the id from the address (edit.php?id=3) and check it
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// 2. Load the record
$stmt = $pdo->prepare('SELECT * FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Record not found.');
}

// 3. Start the form with the current values from the database
$errors = [];
$values = [
    'title'       => $course['Title'],
    'description' => $course['Description'] ?? '',
    'weeks'       => $course['LengthWeeks'],
    'level_id'    => $course['LevelID'],
    'category_id' => $course['CategoryID'],
    'course_url'  => $course['CourseURL'] ?? '',
    'link_text'   => $course['LinkText'] ?? '',
    'image_url'   => $course['ImageURL'] ?? '',
    'image_alt'   => $course['ImageAlt'] ?? '',
];

// 4. When the form is sent, validate and save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $clean] = validateCourse($pdo, $_POST);
    $values = $clean;

    // ---- Secure image upload (Part 2) ----
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } elseif ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']); // the REAL type, not the file name
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if (!$errors && $mime !== null) {
        // A random name, so users cannot overwrite or guess files.
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    // 3. Save to the database.
    if (!$errors) {
        try {
            // COALESCE keeps the current image when no new file was uploaded.
            $stmt = $pdo->prepare(
                'UPDATE Course SET Title = :title, Description = :description,
                        ImageURL = :image_url, ImageAlt = :image_alt,
                        CourseURL = :course_url, LinkText = :link_text,
                        LengthWeeks = :weeks, LevelID = :level, CategoryID = :category,
                        ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $clean['title'],
                'description' => $clean['description'],
                'image_url'   => $clean['image_url'] ?: null,
                'image_alt'   => $clean['image_alt'] ?: null,
                'course_url'  => $clean['course_url'] ?: null,
                'link_text'   => $clean['link_text'] ?: null,
                'weeks'       => $clean['weeks'],
                'level'       => $clean['level_id'],
                'category'    => $clean['category_id'],
                'thumbnail'   => $thumbnailFile, // NULL = keep the current image
                'id'          => $id,
            ]);

            // The update worked: now remove the old image, if a new one was saved.
            if ($thumbnailFile !== null && !empty($course['ThumbnailFile'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($course['ThumbnailFile']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); // remove the unused new upload
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$levels = $pdo->query('SELECT LevelID AS id, LevelName AS name FROM Level ORDER BY LevelID')->fetchAll();
$categories = $pdo->query('SELECT CategoryID AS id, CategoryName AS name FROM Category ORDER BY CategoryName')->fetchAll();

// The image shown above the file input: an upload first, else the old image link
$currentImageSrc = null;
if (!empty($course['ThumbnailFile'])) {
    $currentImageSrc = 'uploads/' . rawurlencode($course['ThumbnailFile']);
} elseif (!empty($course['ImageURL'])) {
    $currentImageSrc = $course['ImageURL'];
}
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

<section class="welcome">
<h2>Edit course</h2>
<?php require __DIR__ . '/course-form.php'; ?>
</section>

<?php require __DIR__ . '/footer.php'; ?>