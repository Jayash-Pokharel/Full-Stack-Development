<?php

require 'auth_check.php';
require 'session_config.php';
require 'connect.php';

$errors = [];

$title = '';
$categoryId = '';

$stmt = $pdo->prepare(
    'SELECT Category_ID, Category_Name FROM Category'
);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {

            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {

                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;

            }

        }

    }

    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {

            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;

        }

    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Courses (Category_ID, Title, Image)
                 VALUES (:category_id, :title, :image)'
            );

            $stmt->execute([
                'category_id' => $categoryId,
                'title' => $title,
                'image' => $imageFile
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The record could not be saved. Please try again.';

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Course</title>
</head>

<body>

    <a href="logout.php">Logout</a>

    <h1>Add Course</h1>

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

        <br><br>

        <button type="submit">Add</button>

    </form>

</body>
</html>
