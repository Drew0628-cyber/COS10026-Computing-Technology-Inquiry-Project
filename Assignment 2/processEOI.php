	<!doctype html>
	<html lang="en">
	<head>
	<meta charset="utf-8" />
	<meta name="description" content="Process EOI" />
	<meta name="keywords" content="PHP, MySql" />
	<meta name="author" content="Andrew Cheah, Chai Wan Fei, Chai Yen Thung" />
	<title>Process EOI Table</title>
	</head>
	<body>
	<h1>PROCESS EOI TABLE</h1>
		<?php
			if(!isset($_POST["JobReferenceNumber"])) {
				header("location: apply.php"); //if nothing is key in, redirect to apply.php
			}
			
			require_once ("settings.php");
			$conn = @mysqli_connect($host, $user, $pwd, $sql_db);
			
			if (!$conn){
				echo "<p>Database connection failure</p>";
			} else {
				echo"<p> Connection successful</p>";
				function sanitise_input($data){
					$data = trim($data);				//remove spaces
					$data = stripslashes($data);		//remove backslashes in front of quotes
					$data = htmlspecialchars($data);	//convert HTML special characters to HTML code
					return $data;
				}
			
				$jobref = "";
				$firstName = "";
				$lastName = "";
				$dob = "";
				$gender = "";
				$streetAddress = "";
				$suburbTown = "";
				$state = "";
				$postcode = "";
				$emailAddress = "";
				$phoneNumber = "";
				$skills = [];
				$otherSkills = "";
				$err_msg = "";
				
				//JobReferenceNumber
				if (isset($_POST["JobReferenceNumber"])) {
					$jobref = $_POST["JobReferenceNumber"];
					$jobref = sanitise_input($jobref);
				}
					if ($jobref == "") {
						$err_msg .= "<p>Please enter and match the reference number in <a href =\"apply.php\">form</a></p>";
					}
					else if (!preg_match('/^A[0-9]{4}$/', $jobref)) {
						$err_msg .= "<p>Please follow the format of the Job Reference Number in <a href =\"apply.php\">form</a></p>";  // Check wheter if following the format	
					}else {
						// Validate job reference number exists in job_description table
						$query = "SELECT JobReferenceNumber FROM job_description WHERE JobReferenceNumber = '$jobref'";
						$result = mysqli_query($conn, $query);

						if (mysqli_num_rows($result) == 0) {
							$err_msg .= "<p>Invalid Job Reference Number. Please enter a valid number in <a href='apply.php'>form</a></p>";
						}
						mysqli_free_result($result);
					}
							
				
				//FirstName
				if (isset($_POST["FirstName"])) {
					$firstName = $_POST["FirstName"];
					$firstName = sanitise_input($firstName);
				}
					if ($firstName == "") {
						$err_msg .= "<p>Please enter your First Name in <a href =\"apply.php\">form</a></p>";
					}
					else if (!preg_match('/^[a-zA-Z]{1,20}$/', $firstName)) {
						$err_msg .= "<p>Only letters are allowed in First Name. Enter again in <a href =\"apply.php\">form</a></p>";
					}
				
				
				//LastName
				if (isset($_POST["LastName"])) {
					$lastName = $_POST["LastName"];
					$lastName = sanitise_input($lastName);
				}
					if ($lastName == "") {
						$err_msg .= "<p>Please enter your Last Name in <a href =\"apply.php\">form</a></p>";
					}
					else if (!preg_match('/^[a-zA-Z]{1,20}$/', $lastName)) {
						$err_msg .= "<p>Only letters are allowed in Last Name. Enter again in <a href =\"apply.php\">form</a></p>";
					}
				
				
				//DOB
				if (isset($_POST["DOB"])) {
					$dob = $_POST["DOB"];
					$dob = sanitise_input($dob);
				}
					if ($dob == "") {
						$err_msg .= "<p>Please enter your Date of Birth in <a href =\"apply.php\">form</a></p>";
					}
					else {
						$today= new DateTime();
						$diff = $today ->diff(new DateTime($dob));
						$age = $diff ->y;
						if ($age < 15 || $age >80){
							$err_msg .= "<p> Your age does not match the age requirement</P>";
						}
					}
							
				//Gender
				if (isset($_POST["Gender"])) {
					$gender = $_POST["Gender"];
					$gender = sanitise_input($gender);
				}
				else {
					$gender = "Unknown gender";
				}
				
				//StreetAddress
				if (isset($_POST["StreetAddress"])) {
					$streetAddress = $_POST["StreetAddress"];
					$streetAddress = sanitise_input($streetAddress);
				}
					if ($streetAddress == "") {
						$err_msg .= "<p>Please enter your Street Address in <a href =\"apply.php\">form</a></p>";
					}
					else if (!preg_match("/^[a-zA-Z0-9\s,\/.@\-]{1,40}$/", $streetAddress)) {
						$err_msg .= "<p>Error format for street address. Enter again in <a href =\"apply.php\">form</a></p>";
					}
			
				//SuburbTown
				if (isset($_POST["SuburbTown"])) {
					$suburbTown = $_POST["SuburbTown"];
					$suburbTown = sanitise_input($suburbTown);
				}
					if ($suburbTown == "") {
						$err_msg .= "<p>Please enter your SuburbTown in <a href =\"apply.php\">form</a></p>";
					}
					else if (!preg_match('/^[a-zA-Z\s\-]{1,40}$/', $suburbTown)) {
						$err_msg .= "<p>Only letters and numbers are allowed. Enter again SuburbTown in <a href =\"apply.php\">form</a></p>";
					}
				
				
					//State
					if (isset($_POST["State"])) {
						$state = $_POST["State"];
						$state = sanitise_input($state);
						if ($state == "") {
							$err_msg .= "<p>Please select your State in <a href=\"apply.php\">form</a></p>";
						}
					}

					//Postcode
					if (isset($_POST["Postcode"])) {
						$postcode = $_POST["Postcode"];
						$postcode = sanitise_input($postcode);
						if ($postcode == "") {
							$err_msg .= "<p>Please enter your Postcode in <a href=\"apply.php\">form</a></p>";
						} else if (!preg_match('/^[0-9]{4}$/', $postcode)) {
							$err_msg .= "<p>Only four digit numbers are allowed. Enter again in <a href=\"apply.php\">form</a></p>";
						} else {
							$state_postcode = [
								'NSW' => [1000, 1999],
								'VIC' => [2000, 2999],
								'QLD' => [3000, 3999],
								'SA'  => [4000, 4999],
								'WA'  => [5000, 5999],
								'TAS' => [6000, 6999],
								'ACT' => [7000, 7999],
								'NT'  => [8000, 8999],
							];

							$state_valid = false;

							if (isset($state_postcode[$state])) {
								$range = $state_postcode[$state];
								if ($postcode >= $range[0] && $postcode <= $range[1]) {
									$state_valid = true;
								}
							}

							if (!$state_valid) {
								$err_msg .= "<p>Postcode does not match the selected state. Please correct it in <a href=\"apply.php\">form</a></p>";
							}
						}
					} else {
						$err_msg .= "<p>Postcode is not set. Please enter your Postcode in <a href=\"apply.php\">form</a></p>";
					}
				
				//EmailAddress
				if (isset($_POST["emailaddress"])) {
					$emailAddress = $_POST["emailaddress"];
					$emailAddress = sanitise_input($emailAddress);
				}
					if ($emailAddress == "") {
						$err_msg .= "<p>Please enter your EmailAddress in <a href =\"apply.php\">form</a></p>";
					}
					else if (!filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
						$err_msg .= "<p>Enter again in <a href =\"apply.php\">form</a></p>";
					}
				
				
				//PhoneNumber
				if (isset($_POST["PhoneNumber"])) {
					$phoneNumber = $_POST["PhoneNumber"];
					$phoneNumber = sanitise_input($phoneNumber);
				}
					if ($phoneNumber == "") {
						$err_msg .= "<p>Please enter your PhoneNumber in <a href =\"apply.php\">form</a></p>";
					}
					else if (!preg_match('/^[0-9]{8,12}$/', $phoneNumber)) {
						$err_msg.= "<p>Phone Number are only allowed 8-12 digit number <a href =\"apply.php\">form</a></p>";
					}
				
				//Skills
				if (isset($_POST["skills"])) {
					$skill  = 0;
					$skill2 = 0;
					$skill3 = 0;
					$skill4 = 0;
					
					foreach($_POST["skills"] as $skills) {
						if (trim($skills) == "python") {
							$skill = 1;
						}
						if (trim($skills) == "c++") {
							$skill2 = 1;
						}
						if (trim($skills) == "sql") {
							$skill3 = 1;
						}
						if (trim($skills) == "html") {
							$skill4 = 1;
						}
					}
				} else {
					$err_msg .="<p>No skill are selected. Please select in <a href =\"apply.php\">form</a></p>";
				}
				
				//OtherSkills
				if (isset($_POST["otherSkills"])) {
					$otherSkills = $_POST["otherSkills"];
					$otherSkills = sanitise_input($otherSkills);
				}
			}
				if ($err_msg != "") {
					echo $err_msg ."<p> There are error. Please return to the <a href =\"apply.php\" >ApplicationForm</a></p>"; 
				}
			
				else {
					$sql_table = "eoi";
					$fieldquery =  "EOInumber INT AUTO_INCREMENT PRIMARY KEY,
									JobReferenceNumber VARCHAR(5) NOT NULL,
									FirstName VARCHAR(20) NOT NULL,
									LastName VARCHAR(20) NOT NULL,
									DOB DATE NOT NULL,
									Gender ENUM('Female','Male') NOT NULL,
									StreetAddress VARCHAR(40)NOT NULL,
									SuburbTown VARCHAR(40) NOT NULL,
									State ENUM('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
									Postcode VARCHAR(4) NOT NULL,
									EmailAddress VARCHAR(255) NOT NULL,
									PhoneNumber VARCHAR(12) NOT NULL,
									skill TINYINT NOT NULL DEFAULT 0,
									skill2 TINYINT NOT NULL DEFAULT 0,
									skill3 TINYINT NOT NULL DEFAULT 0,
									skill4 TINYINT NOT NULL DEFAULT 0,
									otherSkills TEXT NOT NULL,
									Status ENUM('New','Current','Final') NOT NULL DEFAULT 'New',
									FOREIGN KEY (JobReferenceNumber) REFERENCES job_description (JobReferenceNumber) ";
					

			
					$sqlString = "show tables like '$sql_table'";
					$result = @mysqli_query($conn, $sqlString); 
					if (mysqli_num_rows($result)==0) {
					
						echo "<p>Failed to create table $sql_table</p>";
						$sqlString = "create table " . $sql_table . "(" . $fieldquery .")";
						$result = @mysqli_query($conn, $sqlString);
						
						if (!$result) {
							echo "<p>Failed to create table: " . mysqli_error($conn) . "</p>";
						}
					}


//Insert record

					$sql_insert = " insert into $sql_table" 
							. "(JobReferenceNumber, FirstName, LastName, DOB, Gender, StreetAddress, SuburbTown, State, Postcode, emailaddress, PhoneNumber, skill, skill2, skill3, skill4, otherSkills, Status)"
						."values" . "('$jobref', '$firstName', '$lastName', '$dob', '$gender', '$streetAddress', '$suburbTown', '$state', '$postcode', '$emailAddress', '$phoneNumber', '$skill', '$skill2','$skill3','$skill4','$otherSkills', 'New')";
					$result = mysqli_query($conn, $sql_insert);
				
					if (!$result) {
						echo "<p>EOI is Fail to create: ".mysqli_error($conn) . "</p>";
					}
					else {
						echo "<p>Successfully created</p>";
						// Update EOInumber in sequence 
						$query = "SET @count = 0; UPDATE $sql_table SET EOInumber = (@count :=@count + 1);";
						$sql_insert = "SELECT MAX(EOInumber) AS EOInumber FROM $sql_table;";
						$result = @mysqli_query($conn, $sql_insert);
						

					}
					//close the connection_aborted
					mysqli_close($conn);
						
				}
?>
 <p>Click THIS TO <a href ="apply.php" >RETURN APPLY PAGE</a></p>
</body>
</html>