<!DOCTYPE html>
<html lang = "en">
<head>
	<?php
		include_once"header.inc"; //it include the head
	?>
	<title>PHP Enhancement | Steve IT Company</title>
	
</head>
<body id="phpenhancementsPage">	
<header class="index-nav">
	<img src="images/Monkey2.0.png" a href="index.php" alt="Company Logo" class="logo"></a>
	 <h1 id="h1">Steve IT Company</h1>
	 
	<?php
		$page = "phpenhancementsPage";
		include_once"menu.inc";
	?>

	</header>
	
<section class= "enhance"><h1> PHP Enhancements </h1>

<fieldset id="enh-fieldset">
<legend id="enh-legend"> Log In Page </legend>
<p class="enhancetext">Before users can access manage.php, they are required to go through a login page.
 On this page, users must enter the username and password they registered on the sign-up page. 
 Additionally, if there are three invalid login attempts, the user will be temporarily disabled for a duration of 30 seconds.
 Users can only access to this page by clicking on the manage.php.
	<br>
	<br>
	This enhancement is used on the login page (login.php). You can see it by clicking on the link <a href="login.php"> Login</a>.
	<br>
	<br>
	
</p>
</fieldset>

<br>

<fieldset id="enh-fieldset">
<legend id="enh-legend"> Registration Page </legend>
<p class="enhancetext"> If users have not registered before, they will not be able to login to the manage page. 
Therefore, it is necessary for users to register first. During the registration process, users are required to provide their name, email, and password. 
Additionally, there is a repeat password field to ensure the accuracy of the user's password.
 The password must consist of at least 8 characters.
 Users must fill in all the fields and provide a valid email address in order to successfully register an account.
 Once the registration is completed successfully, a banner will pop-up to inform the user.
	<br>
	<br>
	This enhancement is used on the registration page (registration.php). You can click on the link to see it  <a href="registration.php">Registration</a>
	<br>
	<br>

</p>
</fieldset>

<br>
<fieldset id="enh-fieldset">
<legend id="enh-legend"> Log Out </legend>
<p class="enhancetext">At the bottom of the manage page, there is a button labeled "Log Out". 
By pressing this button, users can successfully log out of their account. 
Once logged out, users will be required to log in again in order to access the manage page.
</p>
</fieldset>
<br>
<fieldset id="enh-fieldset">
<legend id="enh-legend"> Job Description Table Implementation</legend>
<p class="enhancetext"> To enhance the functionality of the PHP application, a job description table was implemented using PHP scripting.
 This table stores all job description contents, allowing PHP to dynamically generate HTML content for the job description page based on the data retrieved from the database.

	<br>
	<br>
	
	
</p>
</fieldset>

<br>

<fieldset id="enh-fieldset">
<legend id="enh-legend"> Normalization of Database Structure</legend>
<p class="enhancetext"> A primary key link was created between the Expression of Interest (EOI) table and the job description table. 
This linkage mandates that each EOI record references a valid job description through the job reference number. 
By enforcing referential integrity, this enhancement improves data consistency and prevents discrepancies within the application.

	<br>
	<br>
	
</p>
</fieldset>
<br>
<fieldset id="enh-fieldset">
<legend id="enh-legend"> Enhanced Sorting Functionality </legend>
<p class="enhancetext"> Management interface to allow sorting of EOI records based on various criteria. 
Managers now have the ability to sort records alphabetically by first name and last name, in both ascending (A to Z) and descending (Z to A) orders.
 This feature enhances user experience by providing flexibility in managing and prioritizing EOI records according to specific preferences and operational needs.
<br>
	<br>
	This enhancement is used on the manage page (manage.php). You can see it by clicking on the link <a href="manage.php"> Manage</a>.
	<br>
	
</p>
</fieldset>
<br>

	<br>
	
</p>
</fieldset>
	<br>
	<?php
		include_once"footer.inc"; //it include the footer
	?>
</body>
</html>