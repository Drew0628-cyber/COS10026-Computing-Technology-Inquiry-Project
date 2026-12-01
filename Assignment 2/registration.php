
	
<!DOCTYPE html> 
<html lang="en">
<head> 
<meta charset="UTF-8"> 
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title> Registration </title>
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
		$page ="registrationPage";
		include_once"menu.inc";
	?>
</header>


<div class="registration_form"> 
<?php 
	require_once"settings.php";
		$conn=@mysqli_connect($host,$user,$pwd,$sql_db);
		if($conn)
		{ 
			//echo "<p> Connection Successful!</p>";
			
			$query="CREATE TABLE IF NOT EXISTS Users( 
			id int auto_increment primary key,
			name varchar(20), 
			email varchar(50),
			password varchar(20)
			)";
			
			$result = mysqli_query($conn,$query);
			
			//if($result){
			//	echo"<p> create table successful.</p>";}
			//else 
			//	echo"<p> create table unsuccessful.</p>";
			
			mysqli_close($conn);
		}
		else{
			echo" <p> Unable to connect to the db. </p>";
		}
	
	session_start();
	if (isset($_SESSION["user"])) {
	   header("Location: manage.php");
	}

	if (isset($_POST["submit"])){
	$name = $_POST["name"];
	$email = $_POST["email"];
	$password = $_POST["password"];
	$passwordRepeat=$_POST["repeat_password"];
	//$passwordHash = password_hash($password, PASSWORD_DEFAULT);
	
	$errors = array();
	if (empty($name) OR empty($email) OR empty ($password) OR empty ($passwordRepeat)){
		array_push($errors,"All fields are required");
	}
	if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
		array_push($errors,"Email is not valid");
	}
	//if (strlen($password)<8){
	//	array_push($errors, "Password must be at least 8 characters long"); 
	//}
	if (strlen($password)>8){
		array_push($errors, "Password must be between 8 characters long"); 
	}
	if($password!==$passwordRepeat){
		array_push($errors,"Password does not match");
	}
	 require_once "settings.php";
			$conn=@mysqli_connect($host,$user,$pwd,$sql_db);
           $sql = "SELECT * FROM Users WHERE email = '$email'";
           $result = mysqli_query($conn, $sql);
           $rowCount = mysqli_num_rows($result);
           if ($rowCount>0) {
            array_push($errors,"Email already exists!");
           }
	if (count ($errors)>0){
		foreach($errors as $error){
		echo"<div class='error'>$error</div>";
		}
	}else {
		require_once"settings.php";
		$conn=@mysqli_connect($host,$user,$pwd,$sql_db);
		$sql = "INSERT INTO Users(name,email,password) VALUES (?,?,?)";
		$stmt = mysqli_stmt_init($conn);
		$prepareStmt = mysqli_stmt_prepare($stmt,$sql);
		
		if ($prepareStmt){
			mysqli_stmt_bind_param($stmt,"sss",$name,$email, $password);
			mysqli_stmt_execute($stmt);
			echo "<div class='success'>You are registered sucessfully.</div>";
		}else{
			die("Something went wrong");}
	}
	}	
	?>
	<h1> Sign Up </h1><br>
	<form action="registration.php" method="post">
		<div class="form-group"> 
			<input type="text" class="textbox" name="name" placeholder="Name:">
		</div>
		<div class="form-group"> 
			<input type="email" class="textbox" name="email" placeholder="Email:">
		</div>
		<div class="form-group"> 
			<input type="password" class="textbox" name="password" placeholder="Password:(8 characters only)">
		</div>
		<div class="form-group"> 
			<input type="password" class="textbox" name="repeat_password" placeholder="Repeat password:">
		</div>
		<div class="form-group"> 
			<input type="submit" id="form-button" value="Register" name="submit" >
		</div>
	</form>
	<p> Already registered? <a href="login.php">Log In </a></p>
</div>
<?php
		include_once"footer.inc"; //it include the footer
	?>
</body>
</html>