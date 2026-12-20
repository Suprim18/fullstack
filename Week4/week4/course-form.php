<?php
// course-form.php - the form fields, shared by add.php and edit.php.
// Needs: $errors, $values (array), $levels, $categories, $buttonText
?>
<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= e($values['title']) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= e($values['description']) ?></textarea>

    <label for="weeks">Length (weeks)</label>
    <input type="text" id="weeks" name="weeks" value="<?= e($values['weeks']) ?>">

    <label for="level_id">Level</label>
    <select id="level_id" name="level_id">
        <option value="">-- Choose a level --</option>
        <?php foreach ($levels as $l): ?>
            <option value="<?= (int) $l['id'] ?>"
                <?= (int) $l['id'] === (int) $values['level_id'] ? 'selected' : '' ?>>
                <?= e($l['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="category_id">Category</label>
    <select id="category_id" name="category_id">
        <option value="">-- Choose a category --</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int) $c['id'] ?>"
                <?= (int) $c['id'] === (int) $values['category_id'] ? 'selected' : '' ?>>
                <?= e($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="course_url">Course URL (optional)</label>
    <input type="text" id="course_url" name="course_url" value="<?= e($values['course_url']) ?>">

    <label for="link_text">Link text (optional)</label>
    <input type="text" id="link_text" name="link_text" value="<?= e($values['link_text']) ?>">

    <label for="image_url">Image URL (optional)</label>
    <input type="text" id="image_url" name="image_url" value="<?= e($values['image_url']) ?>">

    <label for="image_alt">Image description (optional)</label>
    <input type="text" id="image_alt" name="image_alt" value="<?= e($values['image_alt']) ?>">

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <?php if (!empty($currentImageSrc)): ?>
        <p>Current image:<br>
            <img src="<?= e($currentImageSrc) ?>" alt="" width="120"><br>
            Choose a new file only if you want to replace it.</p>
    <?php endif; ?>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <button type="submit"><?= e($buttonText) ?></button>
    <a href="index.php">Cancel</a>
</form>