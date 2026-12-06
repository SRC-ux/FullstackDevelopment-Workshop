
<?php

require_once 'functions.php';

// Course information
$featuredCourses = [

    [
        "name" => "Machine Learning",
        "title" => "Machine Learning Course",
        "description" => "Machine Learning is an important field of computer science that allows computers to learn from data and make predictions without being explicitly programmed.",
        "image" => "Assest/Machine-learning.jpg",
        "alt" => "Machine learning and artificial intelligence illustration",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "topics" => [
            "Introduction to Machine Learning",
            "Supervised Learning",
            "Unsupervised Learning",
            "Machine Learning Applications"
        ],
        "link" => "https://www.w3schools.com/python/python_ml_getting_started.asp"
    ],

    [
        "name" => "Object Oriented Programming",
        "title" => "Object Oriented Programming",
        "description" => "Object Oriented Programming (OOP) is a programming approach based on objects and classes. It helps developers create organized and reusable code.",
        "image" => "Assest/OOP.jpg",
        "alt" => "Object oriented programming code illustration",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ],
        "topics" => [
            "Classes and Objects",
            "Inheritance",
            "Polymorphism",
            "Encapsulation and Abstraction"
        ],
        "link" => "https://www.w3schools.com/java/java_oop.asp"
    ],

    [
        "name" => "Artificial Intelligence",
        "title" => "Concept of Artificial Intelligence",
        "description" => "Artificial Intelligence (AI) is the technology that enables machines to perform tasks that normally require human intelligence, such as learning, problem-solving and decision-making.",
        "image" => "Assest/AI.jpg",
        "alt" => "Artificial intelligence technology illustration",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ],
        "topics" => [
            "Introduction to AI",
            "Types of Artificial Intelligence",
            "AI in Daily Life",
            "Future of AI"
        ],
        "link" => "https://www.ibm.com/think/topics/artificial-intelligence"
    ],

    [
        "name" => "UI/UX Design",
        "title" => "UI/UX Design Course",
        "description" => "UI/UX Design focuses on creating attractive and user-friendly digital experiences. UI deals with visual appearance, while UX focuses on user experience.",
        "image" => "Assest/UIUX.jpg",
        "alt" => "UI and UX design interface on a computer screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ],
        "topics" => [
            "Introduction to UI and UX",
            "Wireframing and Prototyping",
            "Figma Basics",
            "User Research"
        ],
        "link" => "https://www.figma.com/resource-library/"
    ]

];

// Get beginner courses
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Get course summaries
$courseSummaries = getCourseSummaries($featuredCourses);

// Calculate total study time
$totalWeeks = getTotalWeeks($featuredCourses);

// Loading the functions file again using require_once
require_once 'functions.php';

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" type="text/css" href="style.css">

    <title>Learn with SRC</title>
</head>

<body>

    <header>
        <nav>
            <h1 id="main-title">Learn with SRC</h1>

            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#course">Courses</a></li>
                <li><a href="#beginner">Beginner Courses</a></li>
                <li><a href="#media">Learning Media</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>
    </header>

    <main id="home">

        <section id="welcome">

            <h2>Welcome to Learn with SRC</h2>

            <p>
                Explore new skills, improve your knowledge and learn
                about modern technology through our student learning
                resource platform.
            </p>

            <a href="#course">Explore Courses</a>

        </section>


        <!-- All Featured Courses -->

        <section id="course">

            <h2>Our Learning Courses</h2>

            <p>Explore different courses and improve your technical skills.</p>

            <?php foreach ($featuredCourses as $course) { ?>

                <article class="card">

                    <figure>

                        <img src="<?php echo $course['image']; ?>"
                             alt="<?php echo $course['alt']; ?>">

                        <figcaption>
                            <?php echo $course['name']; ?>
                        </figcaption>

                    </figure>

                    <h3>
                        <?php echo $course['title']; ?>
                    </h3>

                    <p>
                        <?php echo $course['description']; ?>
                    </p>

                    <p>
                        Level: <?php echo $course['category']['Level']; ?>
                    </p>

                    <p>
                        Duration:
                        <?php
                        echo formatDuration(
                            (int) $course['category']['Length']
                        );
                        ?>
                    </p>

                    <h4>Topics Covered:</h4>

                    <ul>

                        <?php foreach ($course['topics'] as $topic) { ?>

                            <li>
                                <?php echo $topic; ?>
                            </li>

                        <?php } ?>

                    </ul>

                    <a href="<?php echo $course['link']; ?>"
                       target="_blank"
                       rel="noopener noreferrer">

                        Learn More

                    </a>

                </article>

            <?php } ?>

        </section>


        <!-- Task 3.1: Beginner Courses using array_filter -->

        <section id="beginner">

            <h2>Beginner Courses</h2>

            <p>These courses are suitable for beginners.</p>

            <?php foreach ($beginnerCourses as $course) { ?>

                <article class="card">

                    <figure>

                        <img src="<?php echo $course['image']; ?>"
                             alt="<?php echo $course['alt']; ?>">

                        <figcaption>
                            <?php echo $course['name']; ?>
                        </figcaption>

                    </figure>

                    <h3>
                        <?php echo $course['title']; ?>
                    </h3>

                    <p>
                        <?php echo $course['description']; ?>
                    </p>

                    <p>
                        Level: <?php echo $course['category']['Level']; ?>
                    </p>

                    <p>
                        Duration: <?php echo $course['category']['Length']; ?>
                    </p>

                    <a href="<?php echo $course['link']; ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        Learn More
                    </a>

                </article>

            <?php } ?>

        </section>


        <!-- Task 3.2: Course summaries using array_map -->

        <section id="course-summary">

            <h2>Course at a Glance</h2>

            <ul>

                <?php foreach ($courseSummaries as $summary) { ?>

                    <li>
                        <?php echo $summary; ?>
                    </li>

                <?php } ?>

            </ul>

        </section>


        <!-- Task 3.3: Total weeks using array_reduce -->

        <section id="total-study">

            <h2>Total Study Time</h2>

            <p>
                Total study time:
                <?php echo $totalWeeks; ?> weeks
            </p>

        </section>


        <!-- Learning Media -->

        <section id="media">

            <h2>Learning Through Multimedia</h2>

            <p>
                Improve your understanding through educational videos
                and audio lessons.
            </p>

            <article>

                <h3>Educational Video Lesson</h3>

                <figure>

                    <video controls width="100%">

                        <source src="Assest/learning-video.mp4"
                                type="video/mp4">

                        Your browser does not support video.

                    </video>

                    <figcaption>
                        Watch an educational lesson to improve your knowledge.
                    </figcaption>

                </figure>

            </article>


            <article>

                <h3>Audio Learning Session</h3>

                <p>Listen to an educational audio lesson.</p>

                <audio controls>

                    <source src="Assest/learning-audio.mp3"
                            type="audio/mpeg">

                    Your browser does not support audio.

                </audio>

            </article>

        </section>


        <!-- Resources -->

        <section id="resources">

            <h2>Useful Learning Resources</h2>

            <article>

                <h3>Recommended Websites</h3>

                <ul>

                    <li>
                        <a href="https://www.w3schools.com/"
                           target="_blank">W3Schools</a>
                    </li>

                    <li>
                        <a href="https://www.geeksforgeeks.org/"
                           target="_blank">GeeksforGeeks</a>
                    </li>

                    <li>
                        <a href="https://www.coursera.org/"
                           target="_blank">Coursera</a>
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org/"
                           target="_blank">Khan Academy</a>
                    </li>

                </ul>

            </article>

        </section>


        <!-- Sidebar -->

        <aside id="sidebar">

            <h2>Learning Tips</h2>

            <ul>

                <li>Set daily learning goals.</li>
                <li>Practice coding regularly.</li>
                <li>Take notes while studying.</li>
                <li>Learn through practical projects.</li>
                <li>Revise topics regularly.</li>

            </ul>

            <h3>Announcements</h3>

            <p>
                New learning resources are available.
                Explore our courses and continue learning!
            </p>

        </aside>

    </main>


    <!-- Footer -->

    <footer id="about">

        <h2>Learn with SRC</h2>

        <p>Your journey towards knowledge and skills starts here.</p>

        <p>Contact: learnwithsrc@example.com</p>

        <p>&copy; 2026 Learn with SRC. All Rights Reserved.</p>

    </footer>

</body>
</html>
