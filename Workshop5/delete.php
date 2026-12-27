<?php

require 'auth_check.php';
require 'session_config.php';
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
}

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT Course_ID, Title, Image FROM Courses WHERE Course_ID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $stmt = $pdo->prepare(
            'DELETE FROM Courses WHERE Course_ID = :id'
        );

        $stmt->execute(['id' => $id]);

        if (!empty($course['Image'])) {

            $path = __DIR__ . '/uploads/'
                . basename($course['Image']);

            if (is_file($path)) {
                unlink($path);
            }

        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());
        $error = 'This course could not be deleted.';

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Delete Course</title>
</head>

<body>

    <a href="logout.php">Logout</a>

    <h1>Delete Course</h1>

    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>
        Are you sure you want to delete
        <strong><?= htmlspecialchars($course['Title']) ?></strong>?
    </p>

    <form method="post">
        <input type="hidden" name="id" value="<?= (int) $course['Course_ID'] ?>">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
    </form>

</body>
</html>
