<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    exit('Invalid course ID.');
}

$stmt = $pdo->prepare('SELECT * FROM courses WHERE coursesID = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$levels = $pdo->query(
    'SELECT LevelID, LevelName FROM course_levels ORDER BY LevelID'
)->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['Name'] ?? '');
    $title = trim($_POST['Title'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $alt = trim($_POST['ALT'] ?? '');
    $levelID = filter_var($_POST['LevelID'] ?? '', FILTER_VALIDATE_INT);
    $length = filter_var($_POST['Lenght'] ?? '', FILTER_VALIDATE_INT);

    $newImage = null;

    try {
        if ($name === '' || strlen($name) > 100) {
            throw new RuntimeException('Enter a valid course name.');
        }

        if ($title === '' || strlen($title) > 150) {
            throw new RuntimeException('Enter a valid course title.');
        }

        if ($description === '') {
            throw new RuntimeException('Description is required.');
        }

        if (strlen($alt) > 255) {
            throw new RuntimeException('ALT text must be 255 characters or fewer.');
        }

        if ($levelID === false) {
            throw new RuntimeException('Please select a valid course level.');
        }

        if ($length === false || $length < 0) {
            throw new RuntimeException('Enter a valid course duration.');
        }

        $levelCheck = $pdo->prepare(
            'SELECT LevelID FROM course_levels WHERE LevelID = :id'
        );
        $levelCheck->execute(['id' => $levelID]);

        if (!$levelCheck->fetch()) {
            throw new RuntimeException('Selected course level does not exist.');
        }

        // Upload a new image only if one was selected
        $newImage = uploadCourseImage($_FILES['file'] ?? null);

        $sql = 'UPDATE courses SET
                    Name = :name,
                    Title = :title,
                    Description = :description,
                    Image = COALESCE(:image, Image),
                    ALT = :alt,
                    LevelID = :levelID,
                    Lenght = :length
                WHERE coursesID = :id';

        $update = $pdo->prepare($sql);

        $update->execute([
            'name' => $name,
            'title' => $title,
            'description' => $description,
            'image' => $newImage,
            'alt' => $alt,
            'levelID' => $levelID,
            'length' => $length,
            'id' => $id
        ]);

        // Delete old uploaded image only after database update succeeds
        if ($newImage !== null) {
            $oldImage = $course['Image'];

            if ($oldImage !== null && basename($oldImage) === $oldImage) {
                $oldPath = __DIR__ . '/Uploads/' . $oldImage;

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
        }

        header('Location: index.php');
        exit;

    } catch (RuntimeException $e) {
        $error = $e->getMessage();

        if ($newImage !== null) {
            $newPath = __DIR__ . '/Uploads/' . $newImage;

            if (is_file($newPath)) {
                unlink($newPath);
            }
        }

    } catch (PDOException $e) {
        error_log($e->getMessage());

        if ($newImage !== null) {
            $newPath = __DIR__ . '/Uploads/' . $newImage;

            if (is_file($newPath)) {
                unlink($newPath);
            }
        }

        $error = 'Something went wrong while updating the course.';
    }
}

// Display the latest saved values
$stmt = $pdo->prepare('SELECT * FROM courses WHERE coursesID = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - Learn with SRC</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="add-course-container">
    <h1>Edit Course</h1>

    <?php if ($error !== ''): ?>
        <p class="form-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form class="add-course-form" method="POST"
          action="edit.php?id=<?= (int)$id ?>" enctype="multipart/form-data">

        <label>Course Name</label>
        <input type="text" name="Name" maxlength="100"
               value="<?= htmlspecialchars($_POST['Name'] ?? $course['Name']) ?>" required>

        <label>Course Title</label>
        <input type="text" name="Title" maxlength="150"
               value="<?= htmlspecialchars($_POST['Title'] ?? $course['Title']) ?>" required>

        <label>Description</label>
        <textarea name="Description" required><?= htmlspecialchars($_POST['Description'] ?? $course['Description']) ?></textarea>

        <label>Current Image</label>

        <?php if (!empty($course['Image'])): ?>
            <?php
            $imageSrc = strpos($course['Image'], '/') !== false
                ? $course['Image']
                : 'Uploads/' . $course['Image'];
            ?>
            <img src="<?= htmlspecialchars($imageSrc) ?>"
                 alt="<?= htmlspecialchars($course['ALT'] ?? '') ?>"
                 style="max-width:200px;">
        <?php else: ?>
            <p>No image uploaded.</p>
        <?php endif; ?>

        <label>Choose New Image (Optional)</label>
        <input type="file" name="file"
               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

        <label>Image ALT Text</label>
        <input type="text" name="ALT" maxlength="255"
               value="<?= htmlspecialchars($_POST['ALT'] ?? $course['ALT'] ?? '') ?>">

        <label>Course Level</label>
        <select name="LevelID" required>
            <?php foreach ($levels as $level): ?>
                <option value="<?= (int)$level['LevelID'] ?>"
                    <?= (string)($_POST['LevelID'] ?? $course['LevelID']) === (string)$level['LevelID'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($level['LevelName']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Course Duration (Hours)</label>
        <input type="number" name="Lenght" min="0"
               value="<?= htmlspecialchars($_POST['Lenght'] ?? $course['Lenght']) ?>" required>

        <button type="submit">Update Course</button>
    </form>

    <a href="index.php" class="back-link">Back to Courses</a>
</div>

</body>
</html>
