<?php
// index.php - your Week 2 page, now reading courses from the database.
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// The columns every course card needs (joined with Level and Category)
$select = 'SELECT c.CourseID, c.Title, c.Description, c.ImageURL, c.ImageAlt,
                  c.CourseURL, c.LinkText, c.LengthWeeks, c.ThumbnailFile,
                  l.LevelName, g.CategoryName
           FROM Course c
           INNER JOIN Level l    ON c.LevelID = l.LevelID
           INNER JOIN Category g ON c.CategoryID = g.CategoryID';

// 1. Our Courses (with search, done in SQL)
$q = trim($_GET['q'] ?? '');
$sql = $select;
$params = [];
if ($q !== '') {
    $sql .= ' WHERE c.Title LIKE :q1 OR g.CategoryName LIKE :q2 OR l.LevelName LIKE :q3';
    $params = ['q1' => "%$q%", 'q2' => "%$q%", 'q3' => "%$q%"];
}
$sql .= ' ORDER BY c.CourseID';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$featuredCourses = $stmt->fetchAll();

// 2. Beginner Courses (the filter is in SQL, not array_filter)
$stmt = $pdo->prepare($select . ' WHERE l.LevelName = :level ORDER BY c.CourseID');
$stmt->execute(['level' => 'Beginner']);
$beginnerCourses = $stmt->fetchAll();

// 3. Course at a glance + total weeks (SUM is done by the database)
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

                    <form method="get" class="search" action="index.php#courses">
                        <input type="text" name="q" placeholder="Search title, level or category"
                               value="<?= e($q) ?>">
                        <button type="submit">Search</button>
                    </form>

                    <div class="course-container">
                        <?php if (!$featuredCourses): ?>
                            <p>No records found.</p>
                        <?php endif; ?>

                        <?php foreach ($featuredCourses as $course): ?>
                            <?php require __DIR__ . '/course-card.php'; ?>
                        <?php endforeach; ?>
                    </div>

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
