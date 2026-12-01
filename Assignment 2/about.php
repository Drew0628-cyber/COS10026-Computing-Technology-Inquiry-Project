<!doctype html>
<html lang = "en">
<head>
	<?php
		include_once"header.inc"; //it include the head
	?>
	<title>About Us | Steve IT Company</title>
	
</head>
<body id="aboutPage">	
	<header class="index-nav">
		<a href="index.php"> <img src="images/Monkey2.0.png" alt="company logo" class="logo"></a>
		<h1 id="h1">Steve IT Company</h1>
		
			<?php
				$page = "aboutPage";
				include_once"menu.inc";
			?>
	</header>
	
	<ul class="about-nav">
		<li><a href="#member">Group Member</a></li>
		<li><a href="#ID">Group ID</a></li>
		<li><a href="#tutor">Tutor Name</a></li>
		<li><a href="#course">Course</a></li>		
		<li><a href="#photo">Photo</a></li>
		<li><a href="#timetable">Timetable</a></li>		
		<li><a href="#email">Student Email</a></li>		
		<li><a href="#profile">Group Profile</a></li>
	</ul>
	<section class="aboutuspic">
		<h2>ABOUT US</h2>
	</section>
	<article class="main">
		<figure class="figure" id="photo">
			<img src="images/group.jpg" alt="Group photo" >
			<figcaption>Photo of our group</figcaption>
		</figure>
		
		<section class="dl">
			<dl>
			<dt>Group Name</dt>
			<dd> Be IT Steve</dd>
			</dl>
			
			<dl>
			<dt id="member">Group Member</dt>
				<dd> Andrew Cheah Kim Teik (s105226584),&nbsp; Chai Wan Fei (s105024843),&nbsp; Chai Yen Thung (s105025228)</dd>
			</dl>
			
			<dl>
			<dt id="ID">Group ID</dt>
				<dd> G2</dd>
			</dl>
			
			<dl>
			<dt id="tutor">Tutor's Name</dt>
				<dd> Ms Pawani T.Rasaratnam</dd>
			</dl>
			
			<dl>
			<dt id="course"> Course that we are doing</dt>
				<dd> Computing Technology Inquiry Project - COS 10026</dd>
			</dl>
			
			<dl>
			<dt id="email">Email</dt>
			<dd><a href="mailto:steve.it.company2020@gmail.com">Steve IT Company</a></dd>
			</dl>
		</section>

	<table class="table" id="timetable">
	<caption>Timetable</caption>
	<thead>
		<tr>
			<th>D/T</th>
			<th>0800</th>
			<th>0900</th>
			<th>1000</th>
			<th>1100</th>
			<th>1200</th>
			<th>1300</th>
			<th>1400</th>
			<th>1500</th>
			<th>1600</th>
			<th>1700</th>
			<th>1800</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>MON</td>
			<td colspan="2">MAT2208 C1 [G-R3.1] [LECTURE]</td>
			<td></td>
			<td></td>
			<td colspan="2">COS10009 C1 [F-CUBE4&#38;5][LECTURE]</td>
			<td colspan="2">COS10026 C1 [G-R3.2][LECTURE]</td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		
		<tr>
			<td>TUE</td>
			<td></td>
			<td></td>
			<td colspan="2">COS10004 C1[G-R3.4][LECTURE]</td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td colspan="2">TNE10006 C1[G-CISCO LAB][LECTURE]</td>
		</tr>
		
		<tr>
			<td>WED</td>
			<td colspan="11" style="text-align:center;" >Rest day</td>
		</tr>
		
		<tr>
			<td>THU</td>
			<td colspan="2">COS10009 C1[C-L2-MAC2][LECTURE&#38;PRACTICAL]</td>
			<td></td>
			<td colspan="3">TNE10006 C1[G-CISCO LAB][PRACTICAL]</td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		
		<tr>
			<td>FRI</td>
			<td colspan="2">COS10026 C1[A-L4-CSC2][PRACTICAL]</td>
			<td></td>
			<td colspan="2">MAT2208 C1[A-L4-R104][LECTURE&#38;TUTORIAL]</td>
			<td></td>
			<td></td>
			<td colspan="2">COS10004 C1[A-L4-CSC2][LECTURE&#38;PRACTICAL]</td>
			<td></td>
		<tr>
		
		<tr>
			<td>SAT</td>
			<td id="restday" colspan="11">Rest day</td>
		</tr>
		
		<tr>
			<td>SUN</td>
			<td id="restday" colspan="11">Rest day</td>
		</tr>
		</tbody>
	</table>

	<br>
		
		<article class="grpprofile">
		<h2 id="profile">GROUP PROFILE</h2>
		<p id="grpprofile-p">Three of us are from Fountation in IT in INTI Subang. We have learning some basing C++ in our foundation. </p>
		<section class="wanfei">
			<image class="img" src="images/wanfei.jpg" alt="group member image 1">
			<h3>Chai Wan Fei</h3>
			
				My name is Chai Wan Fei, and I am group member of the Be Steve IT Team. 
				I have a strong interest in technology and software development. 
				Currently pursuing a Bachelor of Computer Science with a major in Software Development.
				My hometown is Bahau, Negeri Sembilan, is a serene town nestled in the heart of Malaysia.
				Surrounded by lush greenery and tranquil landscapes.
				Outside of my studies, I love watching Korean movies, with "The Last Princess" being a standout favourite, 
				and I love to listen to the vibrant melodies of J-pop music, particularly "Fireworks" by DAOKO x Kenshi Yonezu.
			
		</section>
		
		<section class="Andrew">
			<img class="img" src="images/Andrew.jpg" alt="group member image 2">
			<h3>Andrew Cheah Kim Teik</h3>
			<p> 
				My name is Andrew Cheah Kim Teik.I'm 20 years old this year. I am also the group leader of Be Steve IT team.
				This is my first semester at Swinburne. Currently studying Bachelor of Computer Science major in cyber security,
				and it's also my first encounter with Web Developemnt.
				My hometown, Ipoh is a popular tourist attraction especially when it's the holiday season.
				Other than that, I love listening to songs and music.
				One of my favorite singers is One Direction which is a pop band from the UK.
				And, most of my favorite music comes from a Korean pianist named Yiruma, and one of my favorite pieces of his is "River Flows in You". </p>
			</p>
		</section>
		
		<section class="yenthung">
			<img class="img" src="images/chaiyenthung.jpg" alt="group member image 3">
			<h3>Chai Yen Thung</h3>
			<p> 
				My name is Chai Yen Thung, and I'm 20 years old. I am the "Steve" in our group.
				This is my first semester at Swinburne and my major is Software Development which same with Wan Fei.
				My hometown is Nilai, Nilai is a city located in Negeri Sembilan,Malaysia. Due to its proximity to the Kuala Lumpur International Airport, it is a rapidly growing city.
				Besides that, my favorite music is K-pop music, especially SEVENTEEN's song since my favorite artist is SEVENTEEN.
			</p>
		</section>
		</article>
	</article class="main">
	
	<?php
		include_once"footer.inc"; //it include the footer
	?>

</body>	
</html>
	
		
	
	