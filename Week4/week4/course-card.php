<?php
// course-card.php - ONE course card. Needs a $course row from the database.
?>
<article class="course">
    <figure>
        <?php if (!empty($course['ThumbnailFile'])): ?>
            <img src="uploads/<?= rawurlencode($course['ThumbnailFile']) ?>"
                 alt="<?= e($course['ImageAlt'] ?? $course['Title']) ?>">
        <?php elseif (!empty($course['ImageURL'])): ?>
            <img src="<?= e($course['ImageURL']) ?>"
                 alt="<?= e($course['ImageAlt'] ?? '') ?>">
        <?php else: ?>
            <img src="images/placeholder.png" alt="">
        <?php endif; ?>
        <figcaption><?= e($course['CategoryName']) ?></figcaption>
    </figure>

    <h3><?= e($course['Title']) ?></h3>
    <p><?= e($course['Description'] ?? '') ?></p>
    <p class="meta"><?= e($course['LevelName']) ?> &middot; <?= e(formatDuration($course['LengthWeeks'])) ?></p>

    <?php if (!empty($course['CourseURL'])): ?>
        <p><a href="<?= e($course['CourseURL']) ?>"><?= e($course['LinkText'] ?: 'Visit course') ?></a></p>
    <?php endif; ?>

    <p class="actions">
        <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
        <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
    </p>
</article>
