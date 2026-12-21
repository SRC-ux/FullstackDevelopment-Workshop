<?php

require __DIR__ . '/connect.php';

// Search value
$search = trim($_GET['q'] ?? '');

// Filter value
$filter = trim($_GET['filter'] ?? '');

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

// Build search and filter conditions
$where = [];
$params = [];

if ($search !== '') {

    $where[] = '(
        Name LIKE :searchName
        OR Title LIKE :searchTitle
        OR Description LIKE :searchDescription
    )';

    $searchValue = '%' . $search . '%';

    $params['searchName'] = $searchValue;
    $params['searchTitle'] = $searchValue;
    $params['searchDescription'] = $searchValue;
}

if ($filter !== '') {

    $filterID = filter_var($filter, FILTER_VALIDATE_INT);

    if ($filterID !== false && $filterID > 0) {

        $where[] = 'LevelID = :filter';
        $params['filter'] = $filterID;

    } else {

        $filter = '';

    }
}

$whereSQL = '';

if (!empty($where)) {
    $whereSQL = ' WHERE ' . implode(' AND ', $where);
}


// Count matching courses
$countSQL = 'SELECT COUNT(*) FROM courses' . $whereSQL;

$countStmt = $pdo->prepare($countSQL);
$countStmt->execute($params);

$totalRecords = (int)$countStmt->fetchColumn();

$totalPages = max(1, (int)ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;


// Fetch courses with search, filter and pagination
$sql = 'SELECT coursesID, Name, Title, Description,
               Image, ALT, LevelID, Lenght
        FROM courses'
        . $whereSQL .
        ' ORDER BY coursesID DESC
          LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {

    $type = ($key === 'filter')
        ? PDO::PARAM_INT
        : PDO::PARAM_STR;

    $stmt->bindValue(':' . $key, $value, $type);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$rows = $stmt->fetchAll();


// Fetch course level names
$levelStmt = $pdo->query(
    'SELECT LevelID, LevelName FROM course_levels'
);

$levels = $levelStmt->fetchAll();

$levelNames = [];

foreach ($levels as $level) {
    $levelNames[$level['LevelID']] = $level['LevelName'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" type="text/css" href="style.css">

    <title>Learn with SRC</title>
</head>

<body>

    <!-- Header Section -->
    <header>
        <nav>

            <h1 id="main-title">Learn with SRC</h1>

            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#course">Courses</a></li>
                <li><a href="#media">Learning Media</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="add.php">Add Course</a></li>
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

            <p>
                Explore different courses and improve your technical skills.
            </p>


            <!-- Search and Filter -->
            <form method="GET" action="index.php" class="search-form">

                <input
                    type="search"
                    name="q"
                    placeholder="Search courses..."
                    value="<?= htmlspecialchars($search) ?>"
                >

                <select name="filter">

                    <option value="">All Levels</option>

                    <?php foreach ($levels as $level): ?>

                        <option
                            value="<?= (int)$level['LevelID'] ?>"
                            <?= (string)$filter === (string)$level['LevelID'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($level['LevelName']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit">Search</button>

                <a href="index.php">Reset</a>

            </form>


            <!-- Total Course Count -->
            <p>
                Found <?= $totalRecords ?> course(s).
            </p>


            <section class="resource-grid">

                <?php if (!$rows): ?>

                    <p>No records found.</p>

                <?php endif; ?>


                <?php foreach ($rows as $row): ?>

                    <article class="card">

                        <?php if (!empty($row['Image'])): ?>

                            <?php

                            // Display old Assest images and new Uploads images
                            $imageSrc = strpos($row['Image'], '/') !== false
                                ? $row['Image']
                                : 'Uploads/' . $row['Image'];

                            ?>

                            <img
                                src="<?= htmlspecialchars($imageSrc) ?>"
                                alt="<?= htmlspecialchars($row['ALT'] ?? '') ?>"
                            >

                        <?php endif; ?>


                        <h3>
                            <?= htmlspecialchars($row['Name']) ?>
                        </h3>

                        <h4>
                            <?= htmlspecialchars($row['Title']) ?>
                        </h4>

                        <p>
                            <?= htmlspecialchars($row['Description'] ?? '') ?>
                        </p>

                        <p>
                            <strong>Level:</strong>

                            <?= htmlspecialchars(
                                $levelNames[$row['LevelID']] ?? 'Unknown'
                            ) ?>
                        </p>


                        <!-- Course Duration -->
                        <p>
                            <strong>Duration:</strong>
                            <?= (int)$row['Lenght'] ?> weeks
                        </p>


                        <!-- Edit and Delete Buttons -->
                        <div class="course-actions">

                            <a href="edit.php?id=<?= (int)$row['coursesID'] ?>">
                                Edit
                            </a>

                            <a
                                href="delete.php?id=<?= (int)$row['coursesID'] ?>"
                                onclick="return confirm('Are you sure you want to delete this course?');"
                            >
                                Delete
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </section>


            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>

                <div class="pagination">

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                        <?php

                        $linkParams = ['page' => $i];

                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }

                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }

                        $url = 'index.php?' . http_build_query($linkParams);

                        ?>

                        <a
                            href="<?= htmlspecialchars($url) ?>"
                            class="<?= $i === $page ? 'active' : '' ?>"
                        >
                            <?= $i ?>
                        </a>

                    <?php endfor; ?>

                </div>

            <?php endif; ?>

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

                        <source
                            src="Assest/learning-video.mp4"
                            type="video/mp4"
                        >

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

                    <source
                        src="Assest/learning-audio.mp3"
                        type="audio/mpeg"
                    >

                    Your browser does not support audio.

                </audio>

            </article>

        </section>


        <!-- Resources Section -->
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


        <!-- Sidebar Section -->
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
