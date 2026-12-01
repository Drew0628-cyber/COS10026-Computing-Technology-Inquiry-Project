<?php
session_start();
if (isset($_SESSION["user"])) {
   header("Location: manage.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form | Steve IT Company</title>
    <link rel="stylesheet" href="styles/style.css">
	
	<?php
		include_once"header.inc"; //it include the head
	?>
	
</head>
<body class="r_body">
<header class="index-nav">
		<a href="index.php"> <img src="images/Monkey2.0.png" alt="index logo" class="logo"></a>
		<h1 id="h1">Steve IT Company</h1>
	<?php
		$page = "loginPage";
		include_once"menu.inc";
	?>
</header>

    <div class="registration_form">
        <?php
		
					function getClientIp() {
			$ip = $_SERVER['REMOTE_ADDR'];
			if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
				$ip = $_SERVER['HTTP_CLIENT_IP'];
			} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
				$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
			}
			return $ip;
		}

		if (isset($_SESSION["user"])) {
			header("Location: manage.php");
			exit();
		}

		if (isset($_POST["login"])) {
			$name = $_POST["name"];
			$password = $_POST["password"];

			require_once "settings.php";
			$conn = @mysqli_connect($host, $user, $pwd, $sql_db);

			// Check if connection to database was successful
			if (!$conn) {
				die("Connection failed: " . mysqli_connect_error());
			}

			// Get user details from database
			$sql = "SELECT * FROM Users WHERE name = '$name'";
			$result = mysqli_query($conn, $sql);
			$user = mysqli_fetch_assoc($result);

			if ($user) {
				// Verify password
				if ($password == $user["password"]) {
					$_SESSION["user"] = "yes";
					header("Location: manage.php");
					exit();
				} else {
					// Password does not match
					if (!isset($_SESSION['login_attempts'][$name])) {
						$_SESSION['login_attempts'][$name] = 1;
					} else {
						$_SESSION['login_attempts'][$name]++;
					}

					$max_attempts = 3; // Maximum number of attempts allowed
					$wait_time = 30; // Wait time in seconds for lockout

					if ($_SESSION['login_attempts'][$name] >= $max_attempts) {
						// Too many attempts, lockout user for a period
						echo "<div class='error'>Too many login attempts. Please try again in $wait_time seconds.</div>";
						sleep($wait_time); // Introduce a delay before allowing further attempts
					} else {
						echo "<div class='error'>Password does not match. Attempt ".$_SESSION['login_attempts'][$name]." of $max_attempts.</div>";
					}
				}
			} else {
				// User not found
				echo "<div class='error'>User not found.</div>";
			}
				}
        ?>
		<h1> Login </h1>
      <form action="login.php" method="post">
	   <div class="form-group">
            <input type="text" class="textbox" placeholder="Enter Name:" name="name" >
        </div>
		<!--
        <div class="form-group">
            <input type="email" class="textbox" placeholder="Enter Email:" name="email" >
        </div>-->
        <div class="form-group">
            <input type="password" class="textbox" placeholder="Enter Password:" name="password" >
        </div>
        <div class="form-group">
            <input type="submit" id="form-button" value="Login" name="login">
        </div>
      </form>
     <div><p>Not registered yet? <a href="registration.php">Register Here</a></p></div>
    </div>
	<?php
		include_once"footer.inc"; //it include the footer
	?>
</body>
</html>