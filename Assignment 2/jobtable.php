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
	
	if ($conn) {
	$sql_create_table = " CREATE TABLE IF NOT EXISTS job_description (
		Id INT AUTO_INCREMENT PRIMARY KEY,
		JobReferenceNumber VARCHAR(5) UNIQUE NOT NULL,
		JobTitle VARCHAR(255) NOT NULL,
		PositionTitle VARCHAR(255) NOT NULL,
		PositionType VARCHAR(255) NOT NULL,
		SalaryRange VARCHAR(255) NOT NULL,
		Responsibilities TEXT NOT NULL,
		Requirements VARCHAR(255) NOT NULL,
		Essential TEXT NOT NULL,
		Preferable TEXT NOT NULL,
		Description TEXT NOT NULL
		)";
		
	    if (mysqli_query($conn, $sql_create_table)) {
        echo "<p>Table job_description created successfully</p>";
    } else {
        echo "<p>Error creating table: " . mysqli_error($conn) . "</p>";
    }


	function insertJob($conn, $JobTitle, $JobReferenceNumber, $PositionTitle, $PositionType,$SalaryRange, $Responsibilities, $Requirements, $Essential, $Preferable, $Description) {
			$JobTitle = mysqli_real_escape_string($conn, $JobTitle);
			$JobReferenceNumber = mysqli_real_escape_string($conn, $JobReferenceNumber);
			$PositionTitle = mysqli_real_escape_string($conn, $PositionTitle);
			$PositionType = mysqli_real_escape_string($conn, $PositionType);
			$SalaryRange = mysqli_real_escape_string($conn, $SalaryRange);
			$Responsibilities = mysqli_real_escape_string($conn, $Responsibilities);
			$Requirements = mysqli_real_escape_string($conn, $Requirements);
			$Essential = mysqli_real_escape_string($conn, $Essential);
			$Preferable = mysqli_real_escape_string($conn, $Preferable);
			$Description = mysqli_real_escape_string($conn, $Description);

			
			
			$query = "INSERT IGNORE INTO job_description (JobTitle, JobReferenceNumber, 
					PositionTitle, PositionType, SalaryRange,
					Responsibilities, Requirements,  Essential, Preferable, Description)
					VALUES ('$JobTitle', '$JobReferenceNumber', '$PositionTitle', '$PositionType',
					'$SalaryRange', '$Responsibilities', '$Requirements', '$Essential', '$Preferable', '$Description')";
				
				if (mysqli_query($conn, $query)) {
				echo "<p>Insert job record created successfully</p>";
			} else {
				echo "<p>Error: " . mysqli_error($conn) . "</p>";
			}
		}
		
			insertJob($conn, "IT Technician",
			"A1111", 
			"IT Support Specialist", 
			"Full-time", 
			"MYR2,800 - MYR6,000 per month", 
			"Provide technical assistance and support to users\nPerform routine and enforce security protocols to protect systems and data\nPerform routine maintenance tasks\nTroubleshooting technical issues\nDesigning and implementing IT systems and infrastructure", 
			"",
			"A degree in a relevant field such as computer science, information technology, or software engineering.\nKnowledge of various IT domains, including data management, cloud computing, cybersecurity, and networking.\nExcellent communication skills, problem-solving abilities, and time management skills.\nExcellent written and verbal communication skills.",
			"Relevant certifications such as CompTIA A+, or Network+ can be advantageous.\nPrevious experience in IT technician or a related field is preferred.\nFamiliarity with those technician skills such as VMware, AWS, or Azure.\nMinimum 2 years experience in the related field", 
			"Providing assistance and support to users experiencing hardware, software, or network issues. This includes diagnosing and resolving technical problems, managing help desk tickets, installing and configuring computer hardware and software.");

			insertJob($conn, "System Analyst", 
			"A2222", 
			"Senior System Analyst", 
			"Full-time", 
			"MYR9,000 - MYR13,000 per month", 
			"Database Automation, Scripting and Scheduling\nSFTP data integration\nSQL Server Agent Job Management\nUser Access Management", 
			"",
			"Bachelor's degree in Computer Science, Information Systems, or related field.\nMinimum 8 years of experience in system analysis.\nStrong understanding of database management systems (e.g., SQL, Oracle, MySQL).\nFamiliarity with software development methodologies (e.g., Agile, Waterfall).",
			"Master's degree in Computer Science or related field.\nExperience with enterprise-level systems and integration.\nCertification in system analysis or related field (e.g., Tableau).\nExperience with version control systems (e.g., Git, SVN)", 
			"As a System Analyst, you will be responsible for analyzing, designing, implementing, and maintaining information systems to meet the needs of the organization.");

			insertJob($conn, "Network Engineer", 
			"A3333", 
			"Network Engineer 2", 
			"Full-time", 
			"MYR5,000 - MYR8,000 per month", 
			"Configure and install various network devices and services\nPerform network maintenance and system upgrades\nMonitor performance and ensure system availability and reliability\nProvide Level-2/3 support and troubleshooting to resolve issues", 
			"",
			"Bachelor's degree in Computer Science, Information Systems, or related field.\nMinimum 3 years of experience in network engineering or related roles.\nStrong understanding of networking protocols and technologies (e.g., TCP/IP, VLANs, VPN, OSPF, BGP).\nKnowledge of network security principles and best practices.\nAbility to work independently in a fast-paced environment.",
			"Cisco Certified Network Associate (CCNA) or higher certification.\nExperience with software-defined networking (SDN) technologies.\nFamiliarity with cloud networking platforms (e.g., AWS, Azure, Google Cloud).\nUnderstanding of wireless technologies (e.g., Wi-Fi6, Cisco Meraki)", 
			"As a Network Engineer, you will design, implement, monitor, and manage the local and wide area networks of an organization to ensure maximum uptime for users.");

	} else {
		echo "<p>Error connecting to database: " . mysqli_connect_error() . "</p>";
	}

			mysqli_close($conn);
		
		
?>

</body>
</html>



