
<?php

require_once __DIR__ . '/function.php';

$featuredCourses = [

    [
        "title" => "HTML for Beginners",

        "description" => "Learn the basics of HTML and how to create webpages.",

        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",

        "alt" => "Computer displaying web development code",

        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "CSS Web Designing",

        "description" => "Learn how to style websites using CSS.",

        "image" => "https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?w=600",

        "alt" => "Web design displayed on a computer",

        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "JavaScript Programming",

        "description" => "Understand programming fundamentals and interactive websites.",

        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",

        "alt" => "JavaScript programming code on a screen",

        "category" => [
            "Level" => "Intermediate",
            "Length" => "9 weeks"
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

    <title>Student Learning Platform</title>

    <link rel="stylesheet" href="./style.css">

</head>

<body>


    <header>

        <h1>EduResource</h1>

        <p>Student Learning Resource Platform</p>

    </header>


    <nav>

        <ul>

            <li><a href="#home">Home</a></li>

            <li><a href="#courses">Courses</a></li>

            <li><a href="#resources">Resources</a></li>

            <li><a href="#about">About Us</a></li>

            <li><a href="#contact">Contact</a></li>

        </ul>

    </nav>


    <main>


        <!-- HOME SECTION -->

        <section id="home">

            <h2>Welcome to EduResource</h2>

            <p>
                Welcome to our Student Learning Resource Platform.
                Explore courses, study materials, tutorials and
                educational resources to improve your knowledge
                and skills.
            </p>

        </section>



        <!-- TASK 2: POPULAR COURSES USING FOREACH -->

        <section id="courses">

            <h2>Our Popular Courses</h2>

            <p>Explore our available learning courses.</p>

            <?php foreach ($featuredCourses as $course): ?>

                <article>

                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                        width="300"
                    >

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p>
                        <?= htmlspecialchars($course["description"]) ?>
                    </p>

                    <p>
                        Category:
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </p>

                    <p>
                        Duration:
                        <?= htmlspecialchars($course["category"]["Length"]) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </section>



    

        <section id="beginner-courses">

            <h2>Beginner Courses</h2>

            <p>Explore courses suitable for beginners.</p>

            <?php foreach ($beginnerCourses as $course): ?>

                <article>

                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                        width="300"
                    >

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p>
                        <?= htmlspecialchars($course["description"]) ?>
                    </p>

                    <p>
                        Category:
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </p>

                    <p>
                        Duration:
                        <?= htmlspecialchars($course["category"]["Length"]) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </section>




        <section id="course-summary">

            <h2>Course at a Glance</h2>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li><?= htmlspecialchars($summary) ?></li>

                <?php endforeach; ?>

            </ul>

        </section>



        <section id="total-study-time">

            <h2>Total Study Time</h2>

            <p>
                Total study time:
                <?= $totalWeeks ?> weeks
            </p>

        </section>



        <section id="resources">

            <h3>Explore Our Learning Environment</h3>


            <figure>

                <img
                    src="https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?w=600"
                    alt="Students studying in a university library"
                    width="300"
                >

                <figcaption>
                    Students learning in a university library.
                </figcaption>

            </figure>


            <figure>

                <img
                    src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600"
                    alt="Students learning computer technology"
                    width="300"
                >

                <figcaption>
                    Learning computer technology and digital skills.
                </figcaption>

            </figure>


            <figure>

                <img
                    src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=600"
                    alt="Bookshelves in a library"
                    width="300"
                >

                <figcaption>
                    Explore books and educational resources.
                </figcaption>

            </figure>


            <h2>Learning Resources</h2>

            <p>Explore useful materials to support your studies.</p>


            <article>

                <h3>HTML Study Notes</h3>

                <p>
                    Learn HTML tags, elements and webpage structure.
                </p>

                <a href="https://www.w3schools.com/html/">
                    Explore HTML
                </a>

            </article>


            <article>

                <h3>CSS Tutorials</h3>

                <p>
                    Learn website styling, colors, layouts and designs.
                </p>

                <a href="https://www.w3schools.com/css/">
                    Explore CSS
                </a>

            </article>


            <article>

                <h3>JavaScript Learning</h3>

                <p>
                    Understand programming and interactive webpages.
                </p>

                <a href="https://www.w3schools.com/js/">
                    Explore JavaScript
                </a>

            </article>

        </section>



        <!-- ABOUT SECTION -->

        <section id="about">

            <h2>About EduResource</h2>

            <p>
                EduResource is a student learning platform
                designed to provide educational materials,
                online tutorials and useful academic resources.
            </p>

            <p>
                Our mission is to make learning easier,
                accessible and enjoyable for every student.
            </p>

        </section>


        <section id="media">

            <h2>Learning Video and Audio</h2>


            <div class="media-box">

                <h3>HTML and CSS for Beginners - Video Tutorial</h3>

                <video controls>

                    <source src="html-css-video.mp4" type="video/mp4">

                    Your browser does not support the video element.

                </video>

            </div>


            <div class="media-box">

                <h3>Learn Coding - Audio Lesson</h3>

                <audio controls>

                    <source src="coding-audio.mp3" type="audio/mpeg">

                    Your browser does not support the audio element.

                </audio>

            </div>

        </section>



        <aside>

            <h2>Quick Study Tips</h2>

            <ul>

                <li>Make a daily study schedule.</li>

                <li>Take notes during lessons.</li>

                <li>Practice coding regularly.</li>

                <li>Revise your study materials.</li>

                <li>Complete assignments on time.</li>

            </ul>


            <h3>Latest Announcements</h3>

            <p>New learning resources are available!</p>

            <p>Keep checking for course updates.</p>

        </aside>




        <section id="contact">

            <h2>Contact Us</h2>

            <p>Contact EduResource for more information.</p>

            <p>Location: Kathmandu, Nepal</p>

        </section>


    </main>



    <footer>

        <h2>EduResource</h2>

        <p>Your Gateway to Learning and Knowledge</p>

        <p>
            &copy; 2026 EduResource.
            All Rights Reserved.
        </p>

        <p>Designed for Students | Kathmandu, Nepal</p>

    </footer>


</body>

</html>
