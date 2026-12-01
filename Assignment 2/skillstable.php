<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="description" content="Assignment 2" />
<meta name="keywords" content="PHP, MySql" />
<meta name="author" content="Chai Wan Fei" />
<title>Create Table</title>

</head>
<body>
	<?php 
	require_once 'settings.php';
	$conn = @mysqli_connect($host, $user, $pwd, $sql_db);
	$sql_create_tables = "CREATE TABLE IF NOT EXISTS skills (
		Number INT AUTO_INCREMENT PRIMARY KEY,
		SkillName VARCHAR(225) NOT NULL
	)";
		    if (mysqli_query($conn, $sql_create_tables)) {
        echo "<p>Table skills created successfully</p>";
    } else {
        echo "<p>Error creating table: " . mysqli_error($conn) . "</p>";
    }
			function insertSkills ($conn, $SkillName){
			$SkillName = mysqli_real_escape_string($conn, $SkillName);
			$queryskill = "INSERT IGNORE INTO skills (SkillName) VALUES ('$SkillName')";
				
				if (mysqli_query($conn, $queryskill)) {
				echo "<p>Insert skills successfully</p>";
			} else {
				echo "<p>Error: " . mysqli_error($conn) . "</p>";
			}
			insertSkills($conn, "Python");
			insertSkills($conn, "C++");
			insertSkills($conn, "SQL");
			insertSkills($conn, "HTML");
				
			
	}
			mysqli_close($conn);
		
		
?>

</body>
</html>
