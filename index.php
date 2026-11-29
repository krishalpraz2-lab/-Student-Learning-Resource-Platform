
<?php

require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Programming",
        "description" => "Learn programming basics, variables, loops, functions and problem-solving.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Programming code on a computer screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],
    [
        "title" => "Web Development",
        "description" => "Learn how HTML and CSS are used to create websites and web pages.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Computer displaying web development code",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Java",
        "description" => "Practice classes, objects, inheritance, methods and Java concepts.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Java programming on a laptop",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Databases",
        "description" => "Understand tables, SQL queries and how information is stored.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600",
        "alt" => "Database information displayed on a screen",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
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
    <title>Study Corner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo">
            <h1>Study Corner</h1>
            <p>Notes, links and learning materials</p>
        </div>

        <nav>
            <a href="#home">Home</a>
            <a href="#subjects">Subjects</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main id="home">

        <section class="welcome">
            <div class="welcome-text">
                <h2>Welcome to Study Corner</h2>
                <p>
                    This website is a small collection of learning materials
                    and useful links for students. It includes different
                    subjects, websites and media that can help with studying.
                </p>
                <a href="#subjects" class="button">Explore Subjects</a>
            </div>

            <figure>
                <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=800&q=80"
                     alt="Student studying with books and notes">
                <figcaption>A place to collect useful study materials.</figcaption>
            </figure>
        </section>

        
<!-- Subjects -->
<section id="subjects">
    <h2>Subjects I'm Learning</h2>
    <p class="section-description">
        Here are some subjects and topics students can explore.
    </p>

    <div class="subject-grid">

        <?php foreach ($featuredCourses as $course): ?>

            <article class="subject-card">
                <img src="<?= htmlspecialchars($course['image']) ?>"
                     alt="<?= htmlspecialchars($course['alt']) ?>"
                     style="width:100%; height:150px; object-fit:cover; border-radius:5px;">

                <h3><?= htmlspecialchars($course['title']) ?></h3>

                <p><?= htmlspecialchars($course['description']) ?></p>

                <p>
                    <strong>Level:</strong>
                    <?= htmlspecialchars($course['category']['Level']) ?>
                </p>

                <p>
                    <strong>Duration:</strong>
                    <?= htmlspecialchars($course['category']['Length']) ?>
                </p>
            </article>

        <?php endforeach; ?>

    </div>
</section>


<!-- Beginner Courses -->
<section id="beginner">
    <h2>Beginner Courses</h2>

    <div class="subject-grid">

        <?php foreach ($beginnerCourses as $course): ?>

            <article class="subject-card">
                <h3><?= htmlspecialchars($course['title']) ?></h3>
                <p><?= htmlspecialchars($course['description']) ?></p>
                <p>
                    <strong>Duration:</strong>
                    <?= htmlspecialchars($course['category']['Length']) ?>
                </p>
            </article>

        <?php endforeach; ?>

    </div>
</section>

<!-- Course at a Glance -->
<section>
    <h2>Course at a Glance</h2>

    <ul>
        <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<!-- Total Study Time -->
<section>
    <h2>Total Study Time</h2>
    <p>Total study time: <?= $totalWeeks ?> weeks</p>
</section>



        <!-- Learning Resources -->
        <section id="resources">
            <h2>Useful Learning Resources</h2>
            <p class="section-description">
                These websites are useful when learning or practicing
                programming and web development.
            </p>

            <div class="resource-layout">

                <div class="resource-list">

                    <article class="resource-item">
                        <h3>W3Schools</h3>
                        <p>
                            A beginner-friendly website for learning
                            HTML, CSS, JavaScript and other languages.
                        </p>
                        <a href="https://www.w3schools.com/"
                           target="_blank" rel="noopener noreferrer">
                           Visit W3Schools
                        </a>
                    </article>

                    <article class="resource-item">
                        <h3>MDN Web Docs</h3>
                        <p>
                            Detailed guides and references for HTML,
                            CSS and web technologies.
                        </p>
                        <a href="https://developer.mozilla.org/"
                           target="_blank" rel="noopener noreferrer">
                           Visit MDN
                        </a>
                    </article>

                    <article class="resource-item">
                        <h3>HackerRank</h3>
                        <p>
                            A platform where students can practice
                            coding problems and improve their skills.
                        </p>
                        <a href="https://www.hackerrank.com/"
                           target="_blank" rel="noopener noreferrer">
                           Visit HackerRank
                        </a>
                    </article>

                </div>

                <aside class="study-note">
                    <h3>Study Reminder</h3>
                    <p>Some things I try to follow while studying:</p>

                    <ul>
                        <li>Practice coding regularly.</li>
                        <li>Take breaks between study sessions.</li>
                        <li>Write notes on difficult topics.</li>
                        <li>Try projects instead of only reading.</li>
                    </ul>

                    <img src="https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=600&q=80"
                         alt="Notebook and pen on a desk">
                </aside>

            </div>
        </section>

        <!-- Media -->
        <section id="media">
            <h2>Learning Media</h2>
            <p class="section-description">
                This section contains a sample video and audio player.
            </p>

            <div class="media-layout">

                <article class="media-box">
                    <h3>Sample Video</h3>
                    <p>A video example using the HTML video element.</p>

                    <video controls width="100%">
                        <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                                type="video/mp4">
                        Your browser does not support video playback.
                    </video>
                </article>

                <article class="media-box">
                    <h3>Sample Audio</h3>
                    <p>Listen to an audio sample while studying.</p>

                    <audio controls>
                        <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                                type="audio/mpeg">
                        Your browser does not support audio playback.
                    </audio>
                </article>

            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div>
                <h3>Study Corner</h3>
                <p>A simple student learning resource website.</p>
            </div>

            <div>
                <p>Made for a web development workshop.</p>
                <p>&copy; 2026 Study Corner</p>
            </div>
        </div>
    </footer>

</body>
</html>
