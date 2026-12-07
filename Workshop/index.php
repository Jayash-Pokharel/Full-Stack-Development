<?php

require_once "functions.php";

$courses = [
    [
        "title" => "Web Development",
        "description" => "Learn to create websites using HTML, CSS and responsive design.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Web development displayed on a computer screen",
        "category" => "Technology",
        "length" => "6 weeks"
    ],

    [
        "title" => "Programming Fundamentals",
        "description" => "Understand variables, loops, functions and basic programming logic.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Programming code displayed on a computer",
        "category" => "Programming",
        "length" => "4 weeks"
    ],

    [
        "title" => "Database Management",
        "description" => "Learn how to store, organize and manage information using databases.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600",
        "alt" => "Database management illustration",
        "category" => "Technology",
        "length" => "8 weeks"
    ],

    [
        "title" => "Computer Networking",
        "description" => "Explore network basics, internet communication and network security.",
        "image" => "https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600",
        "alt" => "Computer networking illustration",
        "category" => "Networking",
        "length" => "7 weeks"
    ],
    [
    	"title" => "Mathematics Essentials",
    	"description" => "Strengthen your mathematical skills through concepts and practical exercises.",
    	"image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600",
        "alt" => "Mathematics Essentials illustration",
        "category" => "Foundational",
        "length" => "8 weeks"
    ],
    [
    	"title" => "Cybersecurity Basics",
    	"description" => "Discover online safety, common cyber threats, and ways to protect information.",
    	"image" => "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600",
        "alt" => "Cybersecurity Basics illustration",
        "category" => "Security",
        "length" => "12 weeks"
    ]
    ];

	$Techcourses = getCoursesByLevel($courses, "Technology");

	$courseSummaries = getCourseSummaries($courses);

	$totalWeeks = getTotalWeeks($courses);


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
		<nav>
			<a href="#home" class="logo">KnowledgeBase</a>

			<ul>
				<li><a href = "#home">Home</a></li>
				<li><a href = "#courses">Courses</a></li>
				<li><a href = "#tutorial">Tutorials</a></li>
				<li><a href = "#tips">Study Tips</a></li>
			</ul>
		</nav>
	</header>

	<main>
		
		<div class = "Content" id = "home">
			<section class = "Webinfo">

				<div>
					<figure class="featured-image">
					    <img src="images/students.jpg" alt="Students studying together">
					    <figcaption>Students learning and sharing knowledge together.</figcaption>
					</figure>
					<div class = "description">
						<p class = "short">Learn . Explore . Achieve </p>
						<h1> Learn Better. <br>  Grow Further </h1>
						<p>KnowledgeBase is a student learning platform that provides easy access to study materials, courses, tutorials, and useful academic resources to support students in their learning journey.</p>
					</div>
				</div>

			</section>

			<div class = "page-layout">
				<div class="main-content">

					<section class = "courseinfo" id = "courses">
						<h2>Courses</h2>

						<div class ="content">

							<?php foreach ($courses as $Course):?> 
								<article class="box">
									<img src="<?= $Course["image"] ?>" alt="<?= $Course["alt"] ?>">
									<h3><?=$Course["title"]?></h3>
									<p><?= $Course["description"]?></p>
									<span><?= $Course["category"] ?></span>
									<p><?= $Course["length"]?></p>
								</article>

							<?php endforeach; ?>

							<?php foreach($Techcourses as $course) :?>
								<article class = "box">
									<p><?=$course["title"]?></p>
									<img src = "<?=$course["image"]?>" alt = "<?=$course["alt"]?>">
									<span><?=$course["description"]?></span>
								</article>
							<?php endforeach; ?>

						</div>

						<section class="course-summary">
							    <h2>Course at a Glance</h2>

							    <ul>
							        <?php foreach ($courseSummaries as $summary): ?>
							            <li><?= $summary ?></li>
							        <?php endforeach; ?>
							    </ul>
						</section>

						<p>Total study time: <?= $totalWeeks ?> weeks</p>

					</section>

					<section class = "guides" id = "tutorial">
						<h2>Tutorials</h2>

						<div class ="content">

							<article class = "box">
								<video controls width="100%">
							        <source src="learning-video.mp4" type="video/mp4">
							        Your browser does not support the video element.
							    </video>

							    <audio controls>
							        <source src="learning-audio.mp3" type="audio/mpeg">
							        Your browser does not support the audio element.
							    </audio>

								<div class = "box-content">
									<h3>HTML & CSS Basics</h3>
									<p>Learn how to create and style your first webpage using HTML and CSS.</p>
		                			<a href="https://www.youtube.com/watch?v=FQdaUv95mR8" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>
								</div>
							</article>

							<article class = "box">
								<video controls width="100%">
							        <source src="learning-video1.mp4" type="video/mp4">
							        Your browser does not support the video element.
							    </video>

							    <audio controls>
							        <source src="learning-audio.mp3" type="audio/mpeg">
							        Your browser does not support the audio element.
							    </audio>

								<div class = "box-content">
									<h3>Python for Beginners</h3>
									<p>Learn the basics of Python programming, including variables, loops, and functions.</p>
		                			<a href="https://www.youtube.com/watch?v=oDOw5tB3Udw" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>
								</div>
							</article>

							<article class = "box">
								<video controls width="100%">
							        <source src="learning-video2.mp4" type="video/mp4">
							        Your browser does not support the video element.
							    </video>

							    <audio controls>
							        <source src="learning-audio.mp3" type="audio/mpeg">
							        Your browser does not support the audio element.
							    </audio>

								<div class = "box-content">
									<h3>SQL Queries for Beginners</h3>
									<p>Learn how to retrieve, organize, and manage data using SQL queries.</p>
		                			<a href="https://www.youtube.com/watch?v=HXV3zeQKqGY" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>
								</div>
							</article>

							<article class = "box">
								<video controls width="100%">
							        <source src="learning-video3.mp4" type="video/mp4">
							        Your browser does not support the video element.
							    </video>

							    <audio controls>
							        <source src="learning-audio.mp3" type="audio/mpeg">
							        Your browser does not support the audio element.
							    </audio>

								<div class = "box-content">
									<h3>Understanding IP Addresses</h3>
									<p>Discover what IP addresses are and how devices communicate over networks.</p>
		                			<a href="https://www.youtube.com/watch?v=Dta4t8grs7E" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>
								</div>
							</article>

							<article class = "box">
								<video controls width="100%">
							        <source src="learning-video4.mp4" type="video/mp4">
							        Your browser does not support the video element.
							    </video>

							    <audio controls>
							        <source src="learning-audio.mp3" type="audio/mpeg">
							        Your browser does not support the audio element.
							    </audio>

								<div class = "box-content">
									<h3>Basic Algebra Techniques</h3>
									<p>Practice basic algebra and learn how to solve simple mathematical equations.</p>
		                			<a href="https://www.youtube.com/watch?v=MHeirBPOI6w" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>
								</div>
							</article>

							<article class = "box">

								<video controls width="100%">
							        <source src="learning-video5.mp4" type="video/mp4">
							        Your browser does not support the video element.
							    </video>

							    <audio controls>
							        <source src="learning-audio.mp3" type="audio/mpeg">
							        Your browser does not support the audio element.
							    </audio>

								<div class = "box-content">
									<h3>Password Safety & Online Security</h3>
									<p>Learn how to create strong passwords and protect your accounts online.</p>
		                			<a href="https://www.youtube.com/watch?v=B_ENBH2tG6s" target="_blank" rel="noopener noreferrer">Watch Tutorial</a>
								</div>
							</article>
						</div>

					</section>

				</div>

				<aside class="hacks" id="tips">

					<section class = "hacks" id = "tips">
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