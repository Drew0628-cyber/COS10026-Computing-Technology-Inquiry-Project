<!doctype html>
<html lang="en">
<head>
	<?php
		include_once"header.inc"; //it include the head
	?>
	<title>Jobs Application Form | Steve IT Company</title>
	 
</head>

<body id="applyPage">
	<header class="index-nav">
		<a href="index.php"> <img src="images/Monkey2.0.png" alt="index logo" class="logo"></a>
		<h1 id="h1">Steve IT Company</h1>
		
		<?php
			$page = "applyPage";
			include_once"menu.inc";
		?>
</header>

<form class="form" method="post" action="processEOI.php" novalidate="novalidate"> 
	<h1 id="form-title"><strong>Jobs Apply Form</strong></h1>

		<p>
			<label for = "refnum">Job reference number:</label>
			<input type="text" name="JobReferenceNumber" id="refnum" pattern="^(?=.*\d)(?=.*[a-zA-Z]\w{5}$"  
					title="Enter job's reference number. " required>
		</p>

	<h2>Personal Details</h2>
		<p>
			<label for = "fname">First Name:</label><br>
			<input type="text" name="FirstName" id="fname" pattern="^[a-zA-Z]+$" maxlength="20" 
					title="Enter your's first name." required><br>
			<label for = "lname">Last Name:</label>
			<input type="text" name="LastName" id="lname" pattern="^[a-zA-Z]+$" maxlength="20" 
					title="Enter your's last name." required><br>
		</p>
		
		<p><label for="dob">Date of Birth</label>
			<input type="date" name="DOB" id="dob" placeholder="dd/mm/yyyy" min="1965-01-01" max="2006-12-31" required><br>
			
		</p>

	<fieldset>
		<legend>Gender</legend>
		<p>	<label for="female">Female</label> 
				<input type="radio" name="Gender" id="female" value="Female" required="required"> 
			<label for="male">Male</label>
				<input type="radio" name="Gender" id="male" value="Male"> 
		</p>
	</fieldset>

	<p>
		<label for = "streetaddress">Street Address:</label>
		<input type="text" name="StreetAddress" id="streetaddress" maxlength="40" 
				title="Enter your's street address" required><br>

		<label for = "suburb/town">Suburb/Town:</label>
		<input type="text" name="SuburbTown" id="suburb/town" maxlength="40" 
				title="Enter your's suburb/town" required><br>
	</p>
	
	<P><label for="state">State:</label><br>
		<select name="State" id="state" required>
			<option value="">Please Select</option>
			<option value="VIC">VIC</option>
			<option value="NSW">NSW</option>
			<option value="QLD">QLD</option>
			<option value="NT">NT</option>
			<option value="WA">WA</option>
			<option value="SA">SA</option>
			<option value="TAS">TAS</option>
			<option value="ACT">ACT</option>
		</select><br>

		<label for = "postcode">Postcode:</label>
		<input type="text" name="Postcode" id="postcode" pattern="[0-9]{4}" 
				title="Enter your's postcode" required><br>
	</p>

	<p><label for="emailaddress">Email Address:</label>
		<input type="email" name="emailaddress" id="emailaddress" placeholder="name@domain.com" required>
	<label for="phonenum">Phone Number:</label>
		<input type="text" name="PhoneNumber" id="phonenum" pattern="[0-9\s]{8,12}" required>
	</p>

	<fieldset>
	<legend>Skill Lists:</legend>
	<label for="python">Python</label>
		<input type="checkbox" name="skills[]" id="python" value="python" checked="checked"/>
	<label for="c++">C++</label>
		<input type="checkbox" name="skills[]" id="c++" value="c++"/>
	<label for="sql">SQL</label>
		<input type="checkbox" name="skills[]" id="sql" value="sql"/>
	<label for="html">HTML</label>
		<input type="checkbox" name="skills[]" id="html" value="html"/>
	<br>
	<label for="otherskills">Other Skills:</label>
	<textarea name="otherSkills" id="otherSkills" rows="4" cols="50" placeholder="Kindly list down your other skills. . ." ></textarea>
	</fieldset>
	<p>
		<input id="form-button" type="submit" value="Apply" />
		<input id="form-button" type="reset" value="Reset Form" />
	</p>

</form>
	
	<?php
		include_once "footer.inc"; //It include the footer
	?>

</body>
</html>