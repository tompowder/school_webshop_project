<?php

include_once "database_connection.php";
include_once "objects_classes.php";
session_start();

if(isset($_POST["submit"]))
{
	if ($_SERVER["REQUEST_METHOD"] == "POST")
	{
		// remove sql injection
		$first_name = test_input($_POST["first_name"]);
		$last_name = test_input($_POST["last_name"]);
		$nickname = test_input($_POST["nickname"]);
		$password = test_input($_POST["password"]);
		$email = test_input($_POST["email"]);
		$place = test_input($_POST["place"]);
		$postal_code = test_input($_POST["postal_code"]);
		$adres = test_input($_POST["adres"]);
		
		// check for dubble email
		Duplicate_email($conn, $email);
		
		// check for dubble username
		Duplicate_nickname($conn, $nickname);
		
		// make the user account
		Create_user($conn, $first_name, $last_name, $nickname, $password, $adres, $place, $postal_code, $email);
	}
}
else
{
	header("location: ../loginRegistreren.php?account_error=error");
	exit();
}

// check if the email that has bin used a duplicate is and if it is give an error
function Duplicate_email($conn, $email)
{
	try 
	{
		$stmt = $conn->prepare("
		SELECT * FROM user
		WHERE Email =? ;");
		
		$stmt->execute(array($email));
		$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	if (count($result) != 0)
	{
		header("location: ../loginRegistreren.php?account_error=email_in_gebruik");
		exit();
	}
	
} 

// check if the username that has bin used a duplicate is and if it is give an error
function Duplicate_nickname($conn, $nickname)
{
	try 
	{
		$stmt = $conn->prepare("
		SELECT * FROM user
		WHERE Nickname =? ;");
		
		$stmt->execute(array($nickname));
		$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	if (count($result) != 0)
	{
		header("location: ../loginRegistreren.php?account_error=nickname_in_gebruik");
		exit();
	}
	
}

// add user to the database
function Create_user($conn, $first_name, $last_name, $nickname, $password, $adres, $place, $postal_code, $email)
{
	$admin = 0;
	
	try 
	{
		$stmt = $conn->prepare("
		INSERT INTO user (First_name, Last_name, Nickname, Password, Admin, Address, Residence, PostalCode, Email)
		VALUES (:First_name, :Last_name, :Nickname, :Password, :Admin, :Adres, :Woonplaats, :Postcode, :Email)");
		
		$stmt->bindParam(':First_name', $first_name );
		$stmt->bindParam(':Last_name', $last_name );
		$stmt->bindParam(':Nickname', $nickname );
		$stmt->bindParam(':Password', md5(addslashes($password)));
		$stmt->bindParam(':Admin', $admin);
		$stmt->bindParam(':Adres', $adres );
		$stmt->bindParam(':Woonplaats', $place );
		$stmt->bindParam(':Postcode', $postal_code );
		$stmt->bindParam(':Email', $email );
		
		$stmt->execute();
		
		$stmt = null;
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// login if you pressed remember me
	if ($_POST["remember"])
	{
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
			die("Connection failed: " . $e->getMessage());
		}
		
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
	}
	
	header("location: ../loginRegistreren.php?account_error=no_error");
	exit();
	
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