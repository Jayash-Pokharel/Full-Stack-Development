<?php

require 'connect.php';
require 'session_config.php';
require_once "functions.php";

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$page = max(1, (int) ($_GET['page'] ?? 1));

$perPage = 3;


$categoryStmt = $pdo->query(
    'SELECT Category_ID, Category_Name FROM Category'
);

$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);


// Build search and filter conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.Category_ID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

$fromSql = ' FROM Courses m';

$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

$totalPages = max(
    1,
    (int) ceil($totalRecords / $perPage)
);

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

$sql = 'SELECT
            m.Course_ID,
            m.Category_ID,
            m.Title,
            m.Description,
            m.Length,
            m.Image,
            m.Alt'
    . $fromSql . $whereSql
    . ' ORDER BY m.Course_ID DESC
        LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KnowledgeBase</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

    <header>

        <a href="logout.php">Logout</a>

        <nav>
            <a href="#home" class="logo">KnowledgeBase</a>
            <a href="add.php">Add Course</a>

            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#tutorial">Tutorials</a></li>
                <li><a href="#tips">Study Tips</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <div class="Content" id="home">

            <section class="Webinfo">

                <div>

                    <figure class="featured-image">
                        <img src="images/students.jpg" alt="Students studying together">
                        <figcaption>Students learning and sharing knowledge together.</figcaption>
                    </figure>

                    <div class="description">

                        <p class="short">Learn . Explore . Achieve</p>

                        <h1>Learn Better. <br>Grow Further</h1>

                        <p>
                            KnowledgeBase is a student learning platform that provides easy access to study materials, courses, tutorials, and useful academic resources to support students in their learning journey.
                        </p>

                    </div>

                </div>

            </section>


            <div class="page-layout">

                <div class="main-content">

                    <section class="courseinfo" id="courses">

                        <h2>Courses</h2>


                        <!-- SEARCH AND FILTER FORM -->

                        <form method="get" action="index.php">

                            <input
                                type="search"
                                name="q"
                                placeholder="Search courses..."
                                value="<?= htmlspecialchars($search) ?>"
                            >

                            <select name="filter">

                                <option value="">All Categories</option>

                                <?php foreach ($categories as $category): ?>

                                    <option
                                        value="<?= (int) $category['Category_ID'] ?>"
                                        <?= (string) $filter === (string) $category['Category_ID'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($category['Category_Name']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <button type="submit">Search</button>

                            <a href="index.php">Reset</a>

                        </form>

                        <div class="content">

                            <?php if (!$courses): ?>

                                <p>No records found.</p>

                            <?php endif; ?>


                            <?php foreach ($courses as $course): ?>

                                <article class="box">

                                    <?php if (!empty($course['Image'])): ?>

                                        <?php
                                        $imagePath = str_starts_with($course['Image'], 'images/')
                                            ? $course['Image']
                                            : 'uploads/' . basename($course['Image']);
                                        ?>

                                        <img
                                            src="<?= htmlspecialchars($imagePath) ?>"
                                            alt="<?= htmlspecialchars($course['Alt'] ?? '') ?>"
                                        >

                                    <?php endif; ?>


                                    <h3>
                                        <?= htmlspecialchars($course['Title'] ?? '') ?>
                                    </h3>

                                    <p>
                                        <?= htmlspecialchars($course['Description'] ?? '') ?>
                                    </p>

                                    <p>
                                        <?= htmlspecialchars($course['Length'] ?? '') ?>
                                    </p>

                                    <a href="edit.php?id=<?= (int) $course['Course_ID'] ?>">
                                        Edit
                                    </a>

                                    <a href="delete.php?id=<?= (int) $course['Course_ID'] ?>">
                                        Delete
                                    </a>

                                </article>

                            <?php endforeach; ?>

                        </div>


                        <?php if ($totalPages > 1): ?>

                            <div class="pagination">

                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                                    <?php
                                    $query = http_build_query([
                                        'q' => $search,
                                        'filter' => $filter,
                                        'page' => $i
                                    ]);
                                    ?>

                                    <a
                                        href="index.php?<?= htmlspecialchars($query) ?>"
                                        <?= $page === $i ? 'aria-current="page"' : '' ?>
                                    >
                                        <?= $i ?>
                                    </a>

                                <?php endfor; ?>

                            </div>

                        <?php endif; ?>


                    </section>

                    <section class="guides" id="tutorial">

                        <h2>Tutorials</h2>

                        <div class="content">

                            <article class="box">

                                <video controls width="100%">
                                    <source src="learning-video.mp4" type="video/mp4">
                                    Your browser does not support the video element.
                                </video>

                                <audio controls>
                                    <source src="learning-audio.mp3" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>

                                <div class="box-content">

                                    <h3>HTML & CSS Basics</h3>

                                    <p>Learn how to create and style your first webpage using HTML and CSS.</p>

                                    <a href="https://www.youtube.com/watch?v=FQdaUv95mR8" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>

                                </div>

                            </article>


                            <article class="box">

                                <video controls width="100%">
                                    <source src="learning-video1.mp4" type="video/mp4">
                                    Your browser does not support the video element.
                                </video>

                                <audio controls>
                                    <source src="learning-audio.mp3" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>

                                <div class="box-content">

                                    <h3>Python for Beginners</h3>

                                    <p>Learn the basics of Python programming, including variables, loops, and functions.</p>

                                    <a href="https://www.youtube.com/watch?v=oDOw5tB3Udw" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>

                                </div>

                            </article>


                            <article class="box">

                                <video controls width="100%">
                                    <source src="learning-video2.mp4" type="video/mp4">
                                    Your browser does not support the video element.
                                </video>

                                <audio controls>
                                    <source src="learning-audio.mp3" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>

                                <div class="box-content">

                                    <h3>SQL Queries for Beginners</h3>

                                    <p>Learn how to retrieve, organize, and manage data using SQL queries.</p>

                                    <a href="https://www.youtube.com/watch?v=HXV3zeQKqGY" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>

                                </div>

                            </article>


                            <article class="box">

                                <video controls width="100%">
                                    <source src="learning-video3.mp4" type="video/mp4">
                                    Your browser does not support the video element.
                                </video>

                                <audio controls>
                                    <source src="learning-audio.mp3" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>

                                <div class="box-content">

                                    <h3>Understanding IP Addresses</h3>

                                    <p>Discover what IP addresses are and how devices communicate over networks.</p>

                                    <a href="https://www.youtube.com/watch?v=Dta4t8grs7E" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>

                                </div>

                            </article>


                            <article class="box">

                                <video controls width="100%">
                                    <source src="learning-video4.mp4" type="video/mp4">
                                    Your browser does not support the video element.
                                </video>

                                <audio controls>
                                    <source src="learning-audio.mp3" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>

                                <div class="box-content">

                                    <h3>Basic Algebra Techniques</h3>

                                    <p>Practice basic algebra and learn how to solve simple mathematical equations.</p>

                                    <a href="https://www.youtube.com/watch?v=MHeirBPOI6w" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>

                                </div>

                            </article>


                            <article class="box">

                                <video controls width="100%">
                                    <source src="learning-video5.mp4" type="video/mp4">
                                    Your browser does not support the video element.
                                </video>

                                <audio controls>
                                    <source src="learning-audio.mp3" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>

                                <div class="box-content">

                                    <h3>Password Safety & Online Security</h3>

                                    <p>Learn how to create strong passwords and protect your accounts online.</p>

                                    <a href="https://www.youtube.com/watch?v=B_ENBH2tG6s" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>

                                </div>

                            </article>

                        </div>

                    </section>

                </div>

                <aside class="hacks" id="tips">

                    <section>

                        <h2>Study Tips</h2>

                        <article>
                            <h3>Plan Your Study Time</h3>
                            <p>Create a simple schedule to organize your learning.</p>
                        </article>

                        <article>
                            <h3>Take Regular Breaks</h3>
                            <p>Short breaks can help you stay focused and refreshed.</p>
                        </article>

                        <article>
                            <h3>Practice Regularly</h3>
                            <p>Review what you learn and practice your skills often.</p>
                        </article>

                    </section>

                </aside>

            </div>

        </div>

    </main>

    <footer id="contact">

        <p>KnowledgeBase</p>

        <p class="footer">Email : knowlegdebase@gmail.com</p>

    </footer>

</body>

</html>
