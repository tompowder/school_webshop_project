<?php

include_once "database_connection.php";
include_once "objects_classes.php";
session_start();

// logout if your logged in  
if(isset($_SESSION["User"]))
{
	session_unset();
	session_destroy();
	
	header("location: ../loginRegistreren.php?logout=true");
	exit();
}

// remove sql injection
if(isset($_POST["submit"]))
{
	if ($_SERVER["REQUEST_METHOD"] == "POST")
	{
		$email = test_input($_POST["email"]);
		$password = test_input($_POST["password"]);
		
		check_input($conn, $email, $password);
	}
}
	
header("location: ../loginRegistreren.php?login_error=error");
exit();


function check_input($conn, $email, $password)
{
	// get the password from account
	try 
	{
		$stmt = $conn->prepare("
		SELECT * FROM user
		WHERE Email =?;");
		
		$stmt->execute(array($email));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// check if ther is an match
	if (count($row) == 0)
	{
		header("location: ../loginRegistreren.php?login_error=no_match");
		exit();
	}
	else if (count($row) == 1)
	{
		// check if the password is correct
		if (md5(addslashes($password)) === $row[0]['Password'])
		{
			// put the users info in a session
			
			$user = new User(
			$row[0]["UserNum"], 
			$row[0]["Nickname"], 
			$row[0]["First_name"], 
			$row[0]["Last_name"], 
			$row[0]["Email"], 
			$row[0]["Admin"]
			);
			
			$user->Address = $row[0]["Address"];
			$user->Residence = $row[0]["Residence"];
			$user->PostalCode = $row[0]["PostalCode"];
			
			$_SESSION["User"] = $user;
			
			if($row[0]["Admin"] == 1)
			{
				$_SESSION["admin"] = $row[0]["Admin"];
			}
			
			header("location: ../loginRegistreren.php?login_error=no_error");
			exit();
		}
		else 
		{
			header("location: ../loginRegistreren.php?login_error=no_match");
			exit();
		}
	}
	
} 

// remove special chars
function test_input($data) 
{
	trim($data);
	stripslashes($data);
	htmlspecialchars($data, ENT_QUOTES);
	return $data;
}
?>