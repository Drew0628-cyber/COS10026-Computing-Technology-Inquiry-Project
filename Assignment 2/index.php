<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="styles/style.css">
	<?php
		include_once"header.inc"; //it include the head
	?>
<title>Home | Steve IT Company</title>
  
</head>

<body id="indexPage">

<header class="index-nav">
	<a href="index.php"> <img src="images/Monkey2.0.png" alt="index logo" class="logo"></a>
	<h1 id="h1">Steve IT Company</h1>
	
		<?php
			$page = "indexPage";
			include_once"menu.inc";
		?>
</header>
	
	<article class="banner"></article>
		<article class="banner-text">
		<h1> STEVE IT COMPANY</h1>
		<h2> Looking For Job?</h2>
		<button><a href="jobs.php">Know More</a></button>
	</article>
	
	<section class="title">
	<h1> Welcome to </h1>
	<h2> STEVE IT COMPANY </h2>
	</section>
	
	<br>
	 <article class="content-text">
		 <section class="aboutcompany">
			<h3>About Steve IT Company</h3>
			<br>
			<p>
			Welcome to Steve IT Company, your trusted partner for innovative IT solutions based in Bangsar, Kuala Lumpur. 
			Founded in 2020 by Bob Steve, alongside Co-Founders Kuro Cheah and Loopy Chai, we are dedicated to leveraging technology to drive growth and success for businesses in Malaysia and beyond.<p>
			<br>
		</section>
		
		<section class="ourstory">
			<h3>Our Story</h3> 
			<p>Bob, Kuro, and Loopy, our university friends bound by their shared passion for technology, reunited years later with a shared vision. Over coffee and memories, they decided to pool their IT expertise and form Steve IT Company. Their diverse experience in software development, data science, cybersecurity converged to form a comapany dedicated to innovation, collaboration, and client satisfaction.</p>
		</section> 
			
		<section class="pic">
			<img src="images/Monkey2.jpg" alt="Company Logo">
		</section>
		
		<section class="ourmission">
			<h3>Our Mission</h3>
			<p>To provide reliable, efficient, and cost-effective IT services that empower businesses to thrive in today's digital landscape. We are committed to build long-term partnerships with our clients, understanding their needs, and delivering solutions that meet their expectations.</p>
			
		</section>
			<br>
		<section class="column3">
			<img src="images/img2.png" alt="Why choose Us 1">
			<h3>Why Choose Us?</h3>
			<ul>
				<li>Career growth oppurtunities </li>
				<li>Recognition and Rewards for your contributions</li>
				<li>Positive work environments</li>
			</ul>
			<br>
			<section class="getintouch">
			<img src="images/img1.png" alt="Why choose Us 2">
			<h3>Get in Touch</h3>
			<p>Contact us today to discuss how Steve IT Company can help you succeed.
			<br>
			<br>
			contact company: <a href= "mailto:steve.it.company2020@gmail.com">steve.it.company2020@gmail.com</a> </p>
			<p>PIC:
			<a href="mailto:105226584@student.swin.edu.au">Andrew Cheah, </a>
			<a href="mailto:105024843@student.swin.edu.au">Chai Wan Fei, </a>
			<a href="mailto:105025228@student.swin.edu.au">Chai Yen Thung</a></p>
			</section>
			<br>
			<section class="career">
			<img src="images/img3.png" alt="Why choose Us 3">
			<h3>Career </h3>
			<p>Want to join our team and be a part of shaping the future of technology? 
			Explore our current openings and start your rewarding career journey today!</p>
			</section>
			<br>
			<br>
			<br>
			<section class="presentationvideo">
			<p>Group Presentation video: <a href="https://youtu.be/XRRXZiF5HEs">Youtube Link</a></p>
			<p>Group Presentation Assignment Part 2 video: <a href="https://youtu.be/driaOQS-yV4">Youtube Link Assignment Part 2</a></p>
			</section>
		</section>
		
		
	 </article>
	
<?php
	include_once"footer.inc"; //it include the head
?>
	
</body>
</html>	