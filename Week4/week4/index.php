<?php
// index.php - your Week 2 page, reading courses from the database,
// with search, filters and pagination (Part 2).
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// ---- 1. Read what the visitor typed / chose (from the address bar) ----
$search     = trim($_GET['q'] ?? '');
$categoryId = filter_var($_GET['category'] ?? '', FILTER_VALIDATE_INT);
$levelId    = filter_var($_GET['level'] ?? '', FILTER_VALIDATE_INT);
$page       = max(1, (int) ($_GET['page'] ?? 1));
$perPage    = 10;   // tip: set to 2 while testing so you can see page 2

// ---- 2. Build the WHERE part (fixed SQL text only; values are bound) ----
$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($categoryId !== false && $categoryId > 0) {
    $where[] = 'c.CategoryID = :category';
    $params['category'] = $categoryId;
}
if ($levelId !== false && $levelId > 0) {
    $where[] = 'c.LevelID = :level';
    $params['level'] = $levelId;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = ' FROM Course c
             INNER JOIN Level l    ON c.LevelID = l.LevelID
             INNER JOIN Category g ON c.CategoryID = g.CategoryID';

$columns = 'SELECT c.CourseID, c.Title, c.Description, c.ImageURL, c.ImageAlt,
                   c.CourseURL, c.LinkText, c.LengthWeeks, c.ThumbnailFile,
                   l.LevelName, g.CategoryName';

// ---- 3. Count the matches (same FROM, JOIN and WHERE) ----
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page BEFORE working out the offset.
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// ---- 4. Our Courses: one page of results ----
$sql = $columns . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC'
     . ' LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$featuredCourses = $stmt->fetchAll();

// ---- 5. Dropdown lists for the filters ----
$categories = $pdo->query('SELECT CategoryID, CategoryName FROM Category ORDER BY CategoryName')->fetchAll();
$levels     = $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelID')->fetchAll();

// ---- 6. Beginner Courses (the filter is in SQL, not array_filter) ----
$stmt = $pdo->prepare($columns . $fromSql . ' WHERE l.LevelName = :level ORDER BY c.CourseID');
$stmt->execute(['level' => 'Beginner']);
$beginnerCourses = $stmt->fetchAll();

// ---- 7. Course at a glance + total weeks (SUM is done by the database) ----
$summaries = $pdo->query(
    'SELECT Title, LengthWeeks FROM Course ORDER BY CourseID'
)->fetchAll();
$totalWeeks = $pdo->query('SELECT COALESCE(SUM(LengthWeeks), 0) FROM Course')->fetchColumn();

require __DIR__ . '/header.php';
?>

        <section class="welcome" id="home">
            <h2>Welcome to Study Center</h2>

            <p>
                This website is made for students to learn new things.
                Here students can find courses, notes and useful videos.
            </p>
        </section>

        <div class="content">

            <div class="left-content">

                <section id="courses">
                    <h2>Our Courses</h2>

                    <form method="get" action="index.php#courses" class="search">
                        <input type="search" name="q" placeholder="Search courses"
                               value="<?= e($search) ?>">

                        <select name="category">
                            <option value="">All categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int) $cat['CategoryID'] ?>"
                                    <?= (int) $cat['CategoryID'] === $categoryId ? 'selected' : '' ?>>
                                    <?= e($cat['CategoryName']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="level">
                            <option value="">All levels</option>
                            <?php foreach ($levels as $lev): ?>
                                <option value="<?= (int) $lev['LevelID'] ?>"
                                    <?= (int) $lev['LevelID'] === $levelId ? 'selected' : '' ?>>
                                    <?= e($lev['LevelName']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit">Search</button>
                        <a href="index.php#courses">Reset</a>
                    </form>

                    <div class="course-container">
                        <?php if (!$featuredCourses): ?>
                            <p>No records found.</p>
                        <?php endif; ?>

                        <?php foreach ($featuredCourses as $course): ?>
                            <?php require __DIR__ . '/course-card.php'; ?>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($totalPages > 1): ?>
                    <p class="pagination">
                        <?php
                        // Keep the search and filter values in every page link.
                        for ($i = 1; $i <= $totalPages; $i++) {
                            $linkParams = ['page' => $i];
                            if ($search !== '') {
                                $linkParams['q'] = $search;
                            }
                            if ($categoryId !== false && $categoryId > 0) {
                                $linkParams['category'] = $categoryId;
                            }
                            if ($levelId !== false && $levelId > 0) {
                                $linkParams['level'] = $levelId;
                            }
                            $url = 'index.php?' . http_build_query($linkParams) . '#courses';
                            $class = ($i === $page) ? ' class="current"' : '';
                            echo '<a href="' . e($url) . '"' . $class . '>' . $i . '</a> ';
                        }
                        ?>
                    </p>
                    <?php endif; ?>

                    <h3>Beginner Courses</h3>

                    <div class="course-container">
                        <?php if (!$beginnerCourses): ?>
                            <p>No records found.</p>
                        <?php endif; ?>

                        <?php foreach ($beginnerCourses as $course): ?>
                            <?php require __DIR__ . '/course-card.php'; ?>
                        <?php endforeach; ?>
                    </div>

                    <h3>Course at a glance</h3>

                    <ul>
                        <?php foreach ($summaries as $s): ?>
                        <li><?= e($s['Title']) ?> (<?= e(formatDuration($s['LengthWeeks'])) ?>)</li>
                        <?php endforeach; ?>
                    </ul>

                    <p>Total study time: <?= e(formatDuration($totalWeeks)) ?></p>
                </section>

                <section id="resources" class="resources">
                    <h2>Study Resources</h2>

                    <article>
                        <h3>HTML Notes</h3>
                        <p>These notes help students learn HTML.</p>
                        <a href="https://www.w3schools.com/html/">HTML Notes</a>
                    </article>

                    <article>
                        <h3>CSS Notes</h3>
                        <p>These notes help students learn CSS.</p>
                        <a href="https://www.w3schools.com/css/">CSS Notes</a>
                    </article>

                    <article>
                        <h3>Python Notes</h3>
                        <p>These notes help students learn Python.</p>
                        <a href="https://www.w3schools.com/python/">Python Notes</a>
                    </article>
                </section>

                <section id="media" class="media">
                    <h2>Videos and Audio</h2>

                    <h3>Educational Video</h3>

                    <video controls width="100%">
                        <source src="https://loremfile.dev/mp4/sample.mp4" type="video/mp4">
                        Your browser does not support video.
                    </video>

                    <h3>Learning Audio</h3>

                    <audio controls>
                        <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
                    </audio>

                    <p>Listen to audio content.</p>
                </section>

            </div>

            <aside>
                <h2>Announcements</h2>

                <article>
                    <h3>New Materials</h3>
                    <p>New study materials are available for students.</p>
                </article>

                <article>
                    <h3>Study Reminder</h3>
                    <p>Remember to complete your assignments on time.</p>
                </article>

                <h3>Useful Websites</h3>

                <ul>
                    <li><a href="https://www.w3schools.com/">W3Schools</a></li>
                    <li><a href="https://www.youtube.com/">YouTube</a></li>
                    <li><a href="https://www.google.com/">Google</a></li>
                </ul>

            </aside>

        </div>

<?php require __DIR__ . '/footer.php'; ?>
