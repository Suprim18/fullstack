<?php
// add.php - CREATE: a form that inserts a new course (with an image upload).
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];

// Empty values for the first time the form is shown
$values = [
    'title' => '', 'description' => '', 'weeks' => '', 'level_id' => '',
    'category_id' => '', 'course_url' => '', 'link_text' => '',
    'image_url' => '', 'image_alt' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $clean] = validateCourse($pdo, $_POST);
    $values = $clean; // keep what the user typed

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
            $stmt = $pdo->prepare(
                'INSERT INTO Course (Title, Description, ImageURL, ImageAlt, CourseURL,
                                     LinkText, LengthWeeks, LevelID, CategoryID, ThumbnailFile)
                 VALUES (:title, :description, :image_url, :image_alt, :course_url,
                         :link_text, :weeks, :level, :category, :thumbnail)'
            );
            $stmt->execute([
                'title'       => $clean['title'],
                'description' => $clean['description'],
                'image_url'   => $clean['image_url'] ?: null,   // empty -> NULL
                'image_alt'   => $clean['image_alt'] ?: null,
                'course_url'  => $clean['course_url'] ?: null,
                'link_text'   => $clean['link_text'] ?: null,
                'weeks'       => $clean['weeks'],
                'level'       => $clean['level_id'],
                'category'    => $clean['category_id'],
                'thumbnail'   => $thumbnailFile, // NULL when no file was chosen
            ]);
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

// Dropdown lists (aliases give both tables the same names: id and name)
$levels = $pdo->query('SELECT LevelID AS id, LevelName AS name FROM Level ORDER BY LevelID')->fetchAll();
$categories = $pdo->query('SELECT CategoryID AS id, CategoryName AS name FROM Category ORDER BY CategoryName')->fetchAll();

$buttonText = 'Add course';
require __DIR__ . '/header.php';
?>

<section class="welcome">
<h2>Add course</h2>
<?php require __DIR__ . '/course-form.php'; ?>
</section>

<?php require __DIR__ . '/footer.php'; ?>
