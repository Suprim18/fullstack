<?php
// delete.php - DELETE: an "Are you sure?" page; only a POST deletes.
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title, ThumbnailFile FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        // The record is gone: remove its uploaded image file too.
        if (!empty($course['ThumbnailFile'])) {
            $path = __DIR__ . '/uploads/' . basename($course['ThumbnailFile']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still be in use.';
    }
}

require __DIR__ . '/header.php';
?>

<section class="welcome">
<h2>Delete course</h2>

<?php if ($error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<p>Are you sure you want to delete <strong><?= e($course['Title']) ?></strong>?</p>

<form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
</form>

</section>

<?php require __DIR__ . '/footer.php'; ?>
