<?php
// edit.php - UPDATE: load a course, show it in a form, save changes.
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

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE Course SET Title = :title, Description = :description,
                    ImageURL = :image_url, ImageAlt = :image_alt,
                    CourseURL = :course_url, LinkText = :link_text,
                    LengthWeeks = :weeks, LevelID = :level, CategoryID = :category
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
            'id'          => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}

$levels = $pdo->query('SELECT LevelID AS id, LevelName AS name FROM Level ORDER BY LevelID')->fetchAll();
$categories = $pdo->query('SELECT CategoryID AS id, CategoryName AS name FROM Category ORDER BY CategoryName')->fetchAll();

$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

<section class="welcome">
<h2>Edit course</h2>
<?php require __DIR__ . '/course-form.php'; ?>

</section>

<?php require __DIR__ . '/footer.php'; ?>
