<?php
require __DIR__ . '/connect.php';

// Get available course levels
$levelStmt = $pdo->query(
    'SELECT LevelID, LevelName FROM course_levels ORDER BY LevelID'
);
$levels = $levelStmt->fetchAll();

$errors = [];

$name = '';
$title = '';
$description = '';
$image = '';
$alt = '';
$levelID = '';
$length = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form values
    $name = trim($_POST['Name'] ?? '');
    $title = trim($_POST['Title'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $image = trim($_POST['Image'] ?? '');
    $alt = trim($_POST['ALT'] ?? '');
    $levelID = trim($_POST['LevelID'] ?? '');
    $length = trim($_POST['Lenght'] ?? '');

    // Validate course name
    if ($name === '') {
        $errors[] = 'Course name is required.';
    } elseif (mb_strlen($name) > 100) {
        $errors[] = 'Course name cannot exceed 100 characters.';
    }

    // Validate title
    if ($title === '') {
        $errors[] = 'Course title is required.';
    } elseif (mb_strlen($title) > 150) {
        $errors[] = 'Course title cannot exceed 150 characters.';
    }

    // Validate description
    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    // Validate image path
    if (mb_strlen($image) > 255) {
        $errors[] = 'Image path cannot exceed 255 characters.';
    }

    // Validate ALT text
    if (mb_strlen($alt) > 255) {
        $errors[] = 'ALT text cannot exceed 255 characters.';
    }

    // Validate LevelID
    $validLevelID = filter_var($levelID, FILTER_VALIDATE_INT);

    if ($validLevelID === false || $validLevelID < 1) {
        $errors[] = 'Please select a valid course level.';
    } else {
        // Check whether the selected level exists
        $checkLevel = $pdo->prepare(
            'SELECT LevelID FROM course_levels WHERE LevelID = :levelID'
        );
        $checkLevel->execute(['levelID' => $validLevelID]);

        if (!$checkLevel->fetch()) {
            $errors[] = 'The selected course level does not exist.';
        }
    }

    // Validate course length
    $validLength = filter_var($length, FILTER_VALIDATE_INT);

    if ($validLength === false || $validLength < 1) {
        $errors[] = 'Please enter a valid course length.';
    }

    // Insert course if there are no errors
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses
                (Name, Title, Description, Image, ALT, LevelID, Lenght)
                VALUES
                (:name, :title, :description, :image, :alt, :levelID, :length)'
            );

            $stmt->execute([
                'name' => $name,
                'title' => $title,
                'description' => $description,
                'image' => $image !== '' ? $image : null,
                'alt' => $alt !== '' ? $alt : null,
                'levelID' => $validLevelID,
                'length' => $validLength
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Unable to add the course. Please check your information and try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course | Learn with SRC</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Learn with SRC</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="add.php">Add Course</a>
    </nav>
</header>

<main style="display: block;">

    <div class="add-course-container">

        <h1>Add New Course</h1>

        <?php if (!empty($errors)): ?>
            <div class="form-error">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="add.php" class="add-course-form">

            <label for="Name">Course Name:</label>
            <input
                type="text"
                id="Name"
                name="Name"
                maxlength="100"
                value="<?= htmlspecialchars($name) ?>"
                required
            >

            <label for="Title">Course Title:</label>
            <input
                type="text"
                id="Title"
                name="Title"
                maxlength="150"
                value="<?= htmlspecialchars($title) ?>"
                required
            >

            <label for="Description">Description:</label>
            <textarea
                id="Description"
                name="Description"
                required
            ><?= htmlspecialchars($description) ?></textarea>

            <label for="Image">Image Path:</label>
            <input
                type="text"
                id="Image"
                name="Image"
                maxlength="255"
                value="<?= htmlspecialchars($image) ?>"
                placeholder="Assest/example.jpg"
            >

            <label for="ALT">Image ALT Text:</label>
            <input
                type="text"
                id="ALT"
                name="ALT"
                maxlength="255"
                value="<?= htmlspecialchars($alt) ?>"
            >

            <label for="LevelID">Course Level:</label>
            <select name="LevelID" id="LevelID" required>

                <option value="">Select a level</option>

                <?php foreach ($levels as $level): ?>
                    <option
                        value="<?= htmlspecialchars((string)$level['LevelID']) ?>"
                        <?= (string)$levelID === (string)$level['LevelID'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($level['LevelName']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label for="Lenght">Course Length (weeks):</label>
            <input
                type="number"
                id="Lenght"
                name="Lenght"
                min="1"
                value="<?= htmlspecialchars($length) ?>"
                required
            >

            <button type="submit">Add Course</button>

        </form>

        <a href="index.php" class="back-link">← Back to Home</a>

    </div>

</main>

<footer>
    <p>&copy; 2026 Learn with SRC. All rights reserved.</p>
</footer>

</body>
</html>
