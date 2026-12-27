<?php

require 'auth_check.php';
require 'session_config.php';
require 'connect.php';

$errors = [];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid course ID.');
}

$stmt = $pdo->prepare(
    'SELECT Category_ID, Category_Name FROM Category'
);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get existing course
$stmt = $pdo->prepare(
    'SELECT Course_ID, Category_ID, Title FROM Courses WHERE Course_ID = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    exit('Course not found.');
}

$title = $course['Title'];
$categoryId = $course['Category_ID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $categoryId = $_POST['category_id'] ?? '';

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    $validCategoryIds = array_column($categories, 'Category_ID');

    if (!in_array($categoryId, $validCategoryIds)) {
        $errors[] = 'Please select a valid category.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            'UPDATE Courses
             SET Category_ID = :category_id, Title = :title
             WHERE Course_ID = :id'
        );

        $stmt->execute([
            'category_id' => $categoryId,
            'title' => $title,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course</title>
</head>
<body>

    <a href="logout.php">Logout</a>

    <h1>Edit Course</h1>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label for="title">Title</label>
        <input
            type="text"
            id="title"
            name="title"
            value="<?= htmlspecialchars($title) ?>"
        >

        <br><br>

        <label for="category_id">Category</label>

        <select id="category_id" name="category_id">
            <option value="">Select Category</option>

            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= htmlspecialchars($category['Category_ID']) ?>"
                    <?= $categoryId == $category['Category_ID'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($category['Category_Name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>
        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>

        <input
            type="file"
            id="file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
        >

        <button type="submit">Update Course</button>

    </form>

    <p><a href="index.php">Back to Courses</a></p>

</body>
</html>
