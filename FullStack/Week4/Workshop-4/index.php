<?php

require __DIR__ . '/connect.php';

$stmt = $pdo->prepare(
    'SELECT coursesID, Name, Title, Description,
            Image, ALT, LevelID, Lenght
     FROM courses
     ORDER BY coursesID DESC' //newest recods first
);

$stmt->execute();

$rows = $stmt->fetchAll(); //get returned records
echo "Records found: " . count($rows);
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


        <section id="course">

    <h2>Our Learning Courses</h2>

    <p>Explore different courses and improve your technical skills.</p>

    <section class="resource-grid">

        <?php if (!$rows): ?>

            <p>No records found.</p>

        <?php endif; ?>

        <?php foreach ($rows as $row): ?>

            <article class="card">

                <?php if (!empty($row['Image'])): ?>

                    <img
                        src="<?= rawurlencode($row['Image']) ?>"
                        alt="<?= htmlspecialchars($row['ALT'] ?? '') ?>"
                    >

                <?php endif; ?>

                <h3><?= htmlspecialchars($row['Name']) ?></h3>

                <h4><?= htmlspecialchars($row['Title']) ?></h4>

                <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>

            </article>

        <?php endforeach; ?>

    </section>

</section>
       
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



    <footer id="about">

        <h2>Learn with SRC</h2>

        <p>Your journey towards knowledge and skills starts here.</p>

        <p>Contact: learnwithsrc@example.com</p>

        <p>&copy; 2026 Learn with SRC. All Rights Reserved.</p>

    </footer>

</body>
</html>
