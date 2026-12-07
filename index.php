<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "HTML",
        "description" => "Learn how to make a website.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3",
        "alt" => "Student learning on computer",
        "caption" => "Computer Learning",
        "link" => "https://www.w3schools.com/html/",
        "linkText" => "Learn HTML",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "Python",
        "description" => "Learn basic programming skills.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4",
        "alt" => "Programming code on screen",
        "caption" => "Programming",
        "link" => "https://www.w3schools.com/python/",
        "linkText" => "Learn Python",
        "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
    ],
    [
        "title" => "CSS",
        "description" => "Learn how to design a webpage.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085",
        "alt" => "Laptop for computer learning",
        "caption" => "Technology",
        "link" => "https://www.w3schools.com/css/",
        "linkText" => "Learn CSS",
        "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Study Hub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Study Center</h1>
        <p>Learn and study together</p>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
    </nav>

    <main>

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

                    <div class="course-container">

                        <?php foreach ($featuredCourses as $course): ?>
                        <article class="course">
                            <figure>
                                <img src="<?= $course["image"] ?>"
                                     alt="<?= $course["alt"] ?>">
                                <figcaption><?= $course["caption"] ?></figcaption>
                            </figure>

                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>

                            <a href="<?= $course["link"] ?>"><?= $course["linkText"] ?></a>
                        </article>
                        <?php endforeach; ?>


                    </div>

                    <h3>Beginner Courses</h3>

                    <div class="course-container">

                        <?php foreach ($beginnerCourses as $course): ?>
                        <article class="course">
                            <figure>
                                <img src="<?= $course["image"] ?>"
                                     alt="<?= $course["alt"] ?>">
                                <figcaption><?= $course["caption"] ?></figcaption>
                            </figure>

                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>

                            <a href="<?= $course["link"] ?>"><?= $course["linkText"] ?></a>
                        </article>
                        <?php endforeach; ?>

                    </div>

                    <h3>Course at a glance</h3>

                    <ul>
                        <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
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

    </main>

    <footer>
        <p>Study Center</p>
        <p>Student Learning Resource Platform . Suprim Dahal</p>
    </footer>

</body>
</html>