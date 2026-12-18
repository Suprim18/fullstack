<?php
// add.php - CREATE: a form that inserts a new course.
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$thumbnailFile = null; // Part 2 sets this when an image is uploaded

// Empty values for the first time the form is shown
$values = [
    'title' => '', 'description' => '', 'weeks' => '', 'level_id' => '',
    'category_id' => '', 'course_url' => '', 'link_text' => '',
    'image_url' => '', 'image_alt' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $clean] = validateCourse($pdo, $_POST);
    $values = $clean; // keep what the user typed

    if (!$errors) {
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
            'thumbnail'   => $thumbnailFile,
        ]);
        header('Location: index.php');
        exit;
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
