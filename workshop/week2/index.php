

<?php

require_once __DIR__ . '/functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML5, CSS Flexbox, CSS Grid, and responsive website design.",
        "image" => "https://plus.unsplash.com/premium_photo-1678566111481-8e275550b700?q=80&w=987",
        "alt" => "Web development on a computer screen",
        "category" => [
            "Type" => "Programming",
            "Level" => "Beginner",
            "Length" => "6"
        ]
    ],

    [
        "title" => "Data Structures",
        "description" => "Understand arrays, linked lists, trees, sorting, and searching algorithms.",
        "image" => "https://plus.unsplash.com/premium_photo-1723849222657-e1e48a0a306e?q=80&w=1721",
        "alt" => "Computer screen with programming logic",
        "category" => [
            "Type" => "Computer Science",
            "Level" => "Intermediate",
            "Length" => "7"
        ]
    ],

    [
        "title" => "Database Systems",
        "description" => "Practice SQL queries, table design, normalization, and transactions.",
        "image" => "https://plus.unsplash.com/premium_photo-1740363268539-cd9093c3b5d1?q=80&w=2070",
        "alt" => "Database server hardware",
        "category" => [
            "Type" => "Database",
            "Level" => "Beginner",
            "Length" => "6"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIC Study Hub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div class="header-box">
            <h1>BIC Study Hub</h1>
            <img
                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQurHbuVhm_P6bJpL0q5XgnzbpeR3DtQ43yGvZFf6-mtZHuZZfkXPkNs4Li&s=10"
                alt="BIC Study Hub logo">
            <nav>
                <ul>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#media">Videos &amp; Audio</a></li>
                    <li><a href="#notes">Study Notes</a></li>
                    <li><a href="#notices">Notices</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="banner">
        <h2>Welcome to Your Student Learning Portal</h2>
        <p>Find your semester courses, video tutorials, audio lessons, and exam notes in one place.</p>
        <a href="#courses" class="button">Start Learning</a>
    </section>

    <div class="main-layout">

        <main>

            <section id="courses" class="box">
                <h2>Semester Courses</h2>

                <div class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="card">
                            <img
                                src="<?= $course['image'] ?>"
                                alt="<?= $course['alt'] ?>">

                            <h3><?= $course['title'] ?></h3>
                            <p><?= $course['description'] ?></p>
                            <p>Category: <?= $course['category']['Type'] ?></p>
                            <p>Level: <?= $course['category']['Level'] ?></p>
                            <p>Duration: <?= formatDuration((int)$course['category']['Length']) ?></p>

                            <a href="#notes">View Notes</a>
                        </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <section class="box">
                <h2>Beginner Courses</h2>

                <div class="course-grid">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="card">
                            <img
                                src="<?= $course['image'] ?>"
                                alt="<?= $course['alt'] ?>">

                            <h3><?= $course['title'] ?></h3>
                            <p><?= $course['description'] ?></p>
                            <p>Category: <?= $course['category']['Type'] ?></p>
                            <p>Level: <?= $course['category']['Level'] ?></p>

                            <a href="#notes">View Notes</a>
                        </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <section class="box">
                <h2>Course at a Glance</h2>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= $summary ?></li>

                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="box">
                <h2>Total Study Time</h2>

                <p>Total study time: <?= $totalWeeks ?> weeks</p>
            </section>

            <section id="media" class="box">
                <h2>Multimedia Lectures</h2>

                <figure>
                    <img
                        src="https://plus.unsplash.com/premium_photo-1664299792298-52b53119ec78?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                        alt="Students studying together with laptops">
                    <figcaption>Students working together</figcaption>
                </figure>

                <div class="media-row">

                    <article class="media-card">
                        <h3>Video Lecture: CSS Basics</h3>
                        <video controls>
                            <source src="videoplayback.mp4" type="video/mp4">
                            Your browser cannot play this video.
                        </video>
                    </article>

                    <article class="media-card">
                        <h3>Audio Podcast: Exam Tips</h3>
                        <audio controls>
                            <source src="exam tips.mp3" type="audio/mpeg">
                            Your browser cannot play this audio.
                        </audio>
                    </article>

                </div>
            </section>

            <section id="notes" class="box">
                <h2>Downloadable Study Notes</h2>

                <ul class="notes-list">
                    <li>
                        <strong>HTML5 Tag Guide</strong> - Complete list of basic and semantic HTML tags.
                        <a href="https://www.w3schools.com/html/" target="_blank">Open Guide</a>
                    </li>

                    <li>
                        <strong>CSS Layout Cheat Sheet</strong> - Simple examples of Flexbox and Grid.
                        <a href="https://www.w3schools.com/css/default.asp" target="_blank">Open Guide</a>
                    </li>
                </ul>
            </section>

        </main>

        <aside id="notices">

            <div class="box">
                <h3>Latest Notices</h3>
                <ul class="sidebar-list">
                    <li><strong>Week 1 Project:</strong> Upload your site to the BIC server before Friday.</li>
                    <li><strong>Lab Exam:</strong> Practice responsive layouts for next week's test.</li>
                </ul>
            </div>

            <div class="box">
                <h3>Class Routine</h3>
                <ul class="sidebar-list">
                    <li>Sunday: Web Tech (10:00 AM)</li>
                    <li>Tuesday: Database Lab (12:00 PM)</li>
                    <li>Thursday: Data Structures (2:00 PM)</li>
                </ul>
            </div>

        </aside>

    </div>

    <footer>
        <p>&copy; 2026 BIC Study Hub. Created for Week 2 Web Workshop.</p>
    </footer>

</body>
</html>
