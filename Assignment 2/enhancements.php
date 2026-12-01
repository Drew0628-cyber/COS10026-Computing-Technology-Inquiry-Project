<!DOCTYPE html>
<html lang = "en">
<head>
	<?php
		include_once"header.inc"; //it include the head
	?>
	<title>Enhancement | Steve IT Company</title>
	
</head>
<body id = "enhancementPage">	
	<header class="index-nav">
		<a href="index.php"> <img src="images/Monkey2.0.png" alt="index logo" class="logo"></a>
		<h1 id="h1">Steve IT Company</h1>
	
			<?php
				$page = "enhancementsPage";
				include_once"menu.inc";
			?>
	</header>
	
<section class= "enhance"><h1> Website Enhancements </h1>

<fieldset id="enh-fieldset">
<legend id="enh-legend"> Box shadow </legend>
<p class="enhancetext"> On the apply page, the form box it will have a shadow at the right and the bottom of the box. Basically, to have a shadow box on the right and the botttom.
	In the code, we have add a "border:none" so it will show no border line. 
	The "width:90%" will be showing the length of the grid in the form takes up 90% of the length of the box. 
	The "padding:10px 15px", 10px is for the top and bottom and 15px is for left right.
	For the "margin-bottom:10px" is the gap between the next line, basically it to make it more tidy and neat.
	Last is the "box-shadow:5px 5px rgba(0,0,0,0.4)", is to set a box shadow with an offset of 5px to the right and down, and with a color of black( rgba(0,0,0,0.4) ).
	<br>
	The purpose of applying the shadow is to make to box to look more three-dimensional.
	<br>
	<br>
	This enhancement is used on the apply page (apply.html). You can see it by clicking on the link <a href="apply.php"> Apply</a>.
	<br>
	<br>
	<span>Reference: <a href ="https://www.w3schools.com/css/css3_shadows_box.asp">Box shadow</a></span>
</p>
</fieldset>

<br>

<fieldset id="enh-fieldset">
<legend id="enh-legend"> Text shadow </legend>
<p class="enhancetext"> On the home page, we have added a text shadow on the word "OUR STORY" and "OUR MISSION". 
	So the "text-shadow3px 3px 3px" basically it's showing the shadow effect behind text. First 3px is the horizontal offset, second 3px is the vertical offset, last 3px is the blur radius.
	We add this is just to make the page more nice and colorful.
	<br>
	<br>
	This enhancement is used on the home page (hompage.html). You can click on the link to see it  <a href="index.php">Home</a>
	<br>
	<br>
	<span>Reference: <a href ="https://www.w3schools.com/cssref/css3_pr_text-shadow.php">Text shadow</a></span>
</p>
</fieldset>

<br>

<fieldset id="enh-fieldset">
<legend id="enh-legend"> Text animation </legend>
<p class="enhancetext"> On the home page, we also added a text sliding animation on the screen. While entering the page, it will slide in the word "Welcome to". 
	The animation will last for 5 seconds, where the code shows animation:backcolor 5s and it will runs once("1"),
	First, for the position:absolute, teh element will be positioned relative to its nearest position ancestor. 
	Second, top:50%; left:50%; this is the combination with position:absolute;, center the element horizontally and vertically within its containing element.
	Third, "transform:translate(-50%,-50%)", -50% is to move the element horizontally and vertically by -50% of its own width and height.
	Fourth, is we set the font size to be 50px, so it will have a bigger text to let us see much clear.
	Fifth, "color:transparent" will result the text to be tranparent, and we added "background-image: linear-gradient(#fff,#fff)" and "background-repeat:no-repeat" and "background-clip: text", 
	so this three it will create a solid color background without repeating the background image and it will clips the background image to the shape of text.
	Last but no least, "background-position: -700px 0" it move the background image horizontally at -700px to the left and vertically 0.
	<br>
	<br>
	This enhancement is apply in the home page (homepage.html). You can click on the link to see the effect.  <a href="index.php">Home</a>
	<br>
	<br>
	<span>Reference: <a href="https://www.youtube.com/watch?v=3rjHkTjCyBA">Text animation</a></span>
</p>
</fieldset>

<br>

<fieldset id="enh-fieldset">
<legend id="enh-legend"> Responsive layout </legend>
<p class="enhancetext"> We have added the responsive layout on every pages in our web. So when we are using our tablet or phone, it will resize based on the devices screen that we are using.
	Basically, we uses media screen and (max-width) to adjust the layout. For tablet the (max width) is set to 768px and for the phone will be 360px. 
	Not only this, there's some of the code for each pages will need to be modify so it will fit well on the screen.
	<br>
	The purpose of applying the responsive layout is to make it more tidy not only in the laptop or desktop but also on the tablet and smartphone.
	<br>
	<br>
	This enhanment is apply to every web pages.
	<br>
	<br>
	<span>Reference:<a href="https://www.w3schools.com/css/css_rwd_viewport.asp">Responsive layout</a></span>
</p>
</fieldset>
	
	<?php
		include_once"footer.inc"; //it include the footer
	?>
</body>
</html>