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

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Delete the course from the database
        $delete = $pdo->prepare(
            'DELETE FROM courses WHERE coursesID = :id'
        );

        $delete->execute(['id' => $id]);

        // Delete image only if it is a filename in Uploads
        $image = $course['Image'];

        if ($image !== null && basename($image) === $image) {
            $imagePath = __DIR__ . '/Uploads/' . $image;

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'Unable to delete this course.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="add-course-container">
    <h1>Delete Course</h1>

    <?php if ($error !== ''): ?>
        <p class="form-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>
        Are you sure you want to delete
        <strong><?= htmlspecialchars($course['Name']) ?></strong>?
    </p>

    <form method="POST" action="delete.php?id=<?= (int)$id ?>">
        <button type="submit">Yes, Delete Course</button>
    </form>

    <a href="index.php" class="back-link">Cancel</a>
</div>

</body>
</html>
