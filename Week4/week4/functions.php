<?php
// functions.php - helpers shared by every page.

// Safely print text on a page (stops HTML/JS injection).
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// From Week 2: 1 -> "1 week", 6 -> "6 weeks"
function formatDuration($weeks)
{
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Checks the Course form. Returns [errors, cleanValues].
// Used by BOTH add.php and edit.php so we do not repeat ourselves.
function validateCourse(PDO $pdo, array $post): array
{
    $errors = [];

    // 1. Clean the text the user typed
    $clean = [
        'title'       => trim($post['title'] ?? ''),
        'description' => trim($post['description'] ?? ''),
        'weeks'       => filter_var($post['weeks'] ?? '', FILTER_VALIDATE_INT),
        'level_id'    => filter_var($post['level_id'] ?? '', FILTER_VALIDATE_INT),
        'category_id' => filter_var($post['category_id'] ?? '', FILTER_VALIDATE_INT),
        'course_url'  => trim($post['course_url'] ?? ''),
        'link_text'   => trim($post['link_text'] ?? ''),
        'image_url'   => trim($post['image_url'] ?? ''),
        'image_alt'   => trim($post['image_alt'] ?? ''),
    ];

    // 2. Check each field. Use the VARCHAR lengths from YOUR schema
    //    (Structure tab in phpMyAdmin) instead of 100 / 255.
    if ($clean['title'] === '' || mb_strlen($clean['title']) > 100) {
        $errors[] = 'Title is required (max 100 characters).';
    }
    if ($clean['description'] === '') {
        $errors[] = 'Description is required.';
    }
    if ($clean['weeks'] === false || $clean['weeks'] < 1) {
        $errors[] = 'Length (weeks) must be a whole number, 1 or more.';
    }
    if ($clean['course_url'] !== '' &&
        (filter_var($clean['course_url'], FILTER_VALIDATE_URL) === false
         || mb_strlen($clean['course_url']) > 255)) {
        $errors[] = 'Course URL must be a valid web address.';
    }
    if ($clean['image_url'] !== '' &&
        (filter_var($clean['image_url'], FILTER_VALIDATE_URL) === false
         || mb_strlen($clean['image_url']) > 255)) {
        $errors[] = 'Image URL must be a valid web address.';
    }
    if (mb_strlen($clean['link_text']) > 100 || mb_strlen($clean['image_alt']) > 255) {
        $errors[] = 'Link text or image description is too long.';
    }

    // 3. The chosen Level and Category must really exist
    foreach ([['Level', 'LevelID', 'level_id'], ['Category', 'CategoryID', 'category_id']] as [$table, $col, $key]) {
        if ($clean[$key] === false || $clean[$key] < 1) {
            $errors[] = "Please choose a valid $table.";
        } else {
            $check = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE $col = :id");
            $check->execute(['id' => $clean[$key]]);
            if (!$check->fetchColumn()) {
                $errors[] = "Please choose an existing $table.";
            }
        }
    }

    return [$errors, $clean];
}
