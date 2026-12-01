<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="description" content="Assignment 2" />
<meta name="keywords" content="PHP, MySql" />
<link rel="stylesheet" href="css/bootstrap.min.css">
<title>HR Manager Queries</title>
	
	<?php 
		include_once"header.inc"; //it include the head
	?>
</head>

<body id="managePage">
	<header class="index-nav">
		<a href="index.php"> <img src="images/Monkey2.0.png" alt="index logo" class="logo"></a>
		<h1 id="h1">Steve IT Company</h1>
		
		<?php
		$page="managePage";
		include_once"menu.inc";
		?>
	</header>
	
	<section class="list">
		<h2>HR Manager Queries</h2>
			<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
				<button name ="operation" id ="managelistall" value="list">List All EOI Records</button>
			</form>
			
			<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
				<label for="search-key-ref">Enter Job Reference Number to Search:</label>
				<input type="text" id="search-key-ref" name="search-key-ref" required>
				<button name ="operation"  id ="manage" value="searchref">Search EOI Records</button>
			</form>
			
			<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
				<label for="search-key-name">Enter Name to Search:</label>
				<input type="text" id="search-key-name" name="search-key-name" required>
				<button name ="operation"  id ="manage" value="searchname">Search EOI Records</button>
			</form>
			
			<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
				<label for="delete-record">Enter Job Reference Number to Delete Record:</label>
				<input type="text" id="delete-record" name="delete-record" required>
				<button name ="operation"  id ="manage" value="delete">Delete Records</button>
			</form>
		
			<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
				<label for="sortby">Sort by:</label>
				<select id="sortby" name="sortby">
					<option value="FirstName ASC">First name A to Z</option>
					<option value="FirstName DESC">First name Z to A</option>
					<option value="LastName ASC">Last name A to Z</option>
					<option value="LastName ASC">Last name A to Z</option>
				</select>
				<button name="operation" id="manage" value="sort">Sort</button>
			</form>
        <?php
        require_once "settings.php";
        $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
        if (!$conn) {
            echo "<p>Database connection failure: " . mysqli_connect_error() . "</p>";
            exit;
        }
		session_start();
		if (!isset($_SESSION["user"])) {
		   header("Location: login.php");
		}
         function display_records($result) {
                if ($result) {
				echo "<table>";
				echo "<tr>";
				echo "<td> EOI Number </td>";
				echo "<td> Job Reference Number </td>";
				echo "<td> First Name </td>";
				echo "<td> Last Name </td>";
				echo "<td> Date of Birth </td>";
				echo "<td> Gender </td>";
				echo "<td> Street Address </td>";
				echo "<td> Suburb/Town </td>";
				echo "<td> State </td>";
				echo "<td> Postcode </td>	";
				echo "<td> Email Address</td>";
				echo "<td> Phone Number </td>";
				echo "<td> Python </td>";
				echo "<td> C++ </td>";
				echo "<td> SQL </td>";
				echo "<td> HTML </td>";
				echo "<td> Other Skills </td>";
				echo "<td> Status </td>";
				echo "</tr>";
			
						while($row= mysqli_fetch_assoc($result)) {
							echo "<tr>";
							echo "<td>".$row['EOInumber']."</td>";
							echo "<td>".$row['JobReferenceNumber']."</td>";
							echo "<td>".$row['FirstName']."</td>";
							echo "<td>".$row['LastName']."</td>";
							echo "<td>".$row['DOB']."</td>";
							echo "<td>".$row['Gender']."</td>";
							echo "<td>".$row['StreetAddress']."</td>";
							echo "<td>".$row['SuburbTown']."</td>";
							echo "<td>".$row['State']."</td>";
							echo "<td>".$row['Postcode']."</td>";
							echo "<td>".$row['EmailAddress']."</td>";
							echo "<td>".$row['PhoneNumber']."</td>";
							echo "<td>".($row['skill'] ? '✓' : '✗') . "</td>";
							echo "<td>".($row['skill2'] ? '✓' : '✗') . "</td>";
							echo "<td>".($row['skill3'] ? '✓' : '✗') . "</td>";
							echo "<td>".($row['skill4'] ? '✓' : '✗') . "</td>";
							echo "<td>".$row['otherSkills']."</td>";
							echo "<td>";
								echo "<form method='post' action='".$_SERVER['PHP_SELF']."'>";
								echo $row['Status'] . "<br>";
								echo "<input type='hidden' name='EOInumber' value='".$row['EOInumber']."'>";
								echo "<select name='Status' required id = 'status' >";
								echo "<option value='New'" . ($row['Status'] == 'New' ? ' selected' : '') . ">New</option>";
								echo "<option value='Current'" . ($row['Status'] == 'Current' ? ' selected' : '') . ">Current</option>";
								echo "<option value='Final'" . ($row['Status'] == 'Final' ? ' selected' : '') . ">Final</option>";
								echo "</select>";
								echo "<button class='btn btn-status' name='operation' value='change'>Change</button>";
								echo "</form>";
								
							echo "</td>";
							echo "</tr>";
						}
						echo "</table>";
					}else{
						echo "<p>Error Retrieving EOIs</p>";
					}
			} 
			
			function reorderEOIs($conn) {
					$query = "SET @count = 0; UPDATE eoi SET EOInumber = (@count :=@count + 1);";
					$result = mysqli_query($conn, $query);
					
					 if (!mysqli_multi_query($conn, $query)) {
						echo "<p>Error reordering EOI numbers: " . mysqli_error($conn) . "</p>";
					}
				}
			if (isset($_POST['operation']) && $_POST['operation'] == 'reorder') {
				reorderEOIs($conn);
			}
			if (isset($_POST['operation'])) {
            $operation = $_POST['operation'];
            if ($operation == 'list') {
                $query = "SELECT * FROM eoi";
                $result = mysqli_query($conn, $query);
                display_records($result);
				
            } elseif ($operation == 'searchref') {
                $search_key_ref = mysqli_real_escape_string($conn, $_POST['search-key-ref']);
                $query = "SELECT * FROM eoi WHERE JobReferenceNumber LIKE '%$search_key_ref%'";
                $result = mysqli_query($conn, $query);
                display_records($result);
				
            } elseif ($operation == 'searchname') {
                $search_key_name = mysqli_real_escape_string($conn, $_POST['search-key-name']);
                $query = "SELECT * FROM eoi WHERE FirstName LIKE '%$search_key_name%' OR LastName LIKE '%$search_key_name%'";
                $result = mysqli_query($conn, $query);
                display_records($result);
				
            } elseif ($operation == 'delete') {
                $delete_record = mysqli_real_escape_string($conn, $_POST['delete-record']);
                $query_delete = "DELETE FROM eoi WHERE JobReferenceNumber ='$delete_record'";
                
				if (mysqli_multi_query($conn, $query_delete)) {
                    echo "<p>Records deleted successfully.</p>";
					
					reorderEOIs ($conn);
				
                } else {
                    echo "<p>Error deleting record: " . mysqli_error($conn) . "</p>";
                }
            } elseif ($operation == 'change') {
                $EOInumber = mysqli_real_escape_string($conn, $_POST['EOInumber']);
                $Status = mysqli_real_escape_string($conn, $_POST['Status']);
                $query = "UPDATE eoi SET Status='$Status' WHERE EOInumber='$EOInumber'";
                if (mysqli_query($conn, $query)) {
                    echo "<p>Status updated successfully.</p>";
                    $query = "SELECT * FROM eoi";
                    $result = mysqli_query($conn, $query);
                    display_records($result);
                } else {
                    echo "<p>Error updating status: " . mysqli_error($conn) . "</p>";
                }
            }elseif ($operation == 'sort') {
				$sortby = mysqli_real_escape_string($conn, $_POST['sortby']);
				$query = "SELECT * FROM eoi ORDER BY $sortby";
				$result = mysqli_query($conn, $query);
				display_records($result);
			}
        }

		
		mysqli_close($conn);
		?>
	</section>
	<a href="logout.php" class="logout">Log Out</a>
	<?php
		include_once"footer.inc"; //it include the footer
	?>
	
</body>
</html>



