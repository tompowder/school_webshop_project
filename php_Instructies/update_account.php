<?php
include_once "database_connection.php";
include_once "objects_classes.php";
session_start();

// if your not logged in
if(!isset($_SESSION["User"]) || !isset($_POST["user"]))
{
	header("location: ../index");
	exit();
}


if(isset($_POST["submit"]))
{
	if ($_SERVER["REQUEST_METHOD"] == "POST")
	{
		// get the post data
		$user = $_POST["user"];
		
		// update an specified part of the user data
		Update_User_data($conn, $user);
	}
}

header("location: ../account.php?account_error=error");
exit();


// update an specified part of the user data
function Update_User_data($conn, $user)
{
	// if the user is an admin and the user is not the same post user
	if($_SESSION["User"]->Admin == 1 && $_SESSION["User"]->UserName != $user)
	{
		try 
		{
			$stmt = $conn->prepare(
			"SELECT * FROM `user`
			WHERE Nickname = ?");
			
			$stmt->execute(array($_POST["user"]));
			$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
		}
		catch(PDOException $e) 
		{
			$conn = Null;
			die("Connection failed: " . $e->getMessage());
		}
		
		$userId = $row[0]["UserNum"];
	}
	else
	{
		$userId = $_SESSION["User"]->UserID;
	}	
	
	// start of the query
	$query = "UPDATE user 
	SET ";
	$array_input_data = array();
	
	// if the user changed his first name
	if(isset($_POST["first_name"]))
	{
		$first_name = test_input($_POST["first_name"]);
		array_push($array_input_data, $first_name);
		$query.= "First_name = ?";
		
		if($_SESSION["User"]->Admin != 1 && $_SESSION["User"]->UserName == $_POST["user"])
		{
			$_SESSION["User"]->FirstName = $first_name;
		}
	}
	
	// if the user changed his last name
	if(isset($_POST["last_name"]))
	{
		$last_name = test_input($_POST["last_name"]);
		array_push($array_input_data, $last_name);
		$query.= "Last_name = ?";
		
		if($_SESSION["User"]->Admin != 1 && $_SESSION["User"]->UserName == $_POST["user"])
		{
			$_SESSION["User"]->LastName = $last_name;
		}
	}
	
	// if the user changed his nickname
	if(isset($_POST["nickname"]))
	{
		$nickname = test_input($_POST["nickname"]);
		array_push($array_input_data, $nickname);
		$query.= "Nickname = ?";
		
		if($_SESSION["User"]->Admin != 1 && $_SESSION["User"]->UserName == $_POST["user"])
		{
			$_SESSION["User"]->UserName = $nickname;
		}
	}
	
	// if the user changed his password
	if(isset($_POST["password1"]))
	{
		if($_POST["password1"] == $_POST["password2"])
		{
			$password = md5(addslashes(test_input($_POST["password1"])));
			array_push($array_input_data, $password);
			$query.= "Password = ?";
		}
		else
		{
			header("location: ../account.php?account_error=password_dont_mach");
			exit();
		}
	}
	
	// if the user changed his email
	if(isset($_POST["email"]))
	{
		$email = test_input($_POST["email"]);
		array_push($array_input_data, $email);
		$query.= "Email = ?";
		
		if($_SESSION["User"]->Admin != 1 && $_SESSION["User"]->UserName == $_POST["user"])
		{
			$_SESSION["User"]->Email = $email;
		}
	}
	
	// if the user changed his living place / residence
	if(isset($_POST["place"]))
	{
		$place = test_input($_POST["place"]);
		array_push($array_input_data, $place);
		$query.= "Residence = ?";
		
		if($_SESSION["User"]->Admin != 1 && $_SESSION["User"]->UserName == $_POST["user"])
		{
			$_SESSION["User"]->Residence = $place;
		}
	}
	
	// if the user changed his postal code
	if(isset($_POST["postal_code"]))
	{
		$postal_code = test_input($_POST["postal_code"]);
		array_push($array_input_data, $postal_code);
		$query.= "PostalCode = ?";
		
		if($_SESSION["User"]->Admin != 1 && $_SESSION["User"]->UserName == $_POST["user"])
		{
			$_SESSION["User"]->PostalCode = $postal_code;
		}
	}
	
	// if the user changed his adres
	if(isset($_POST["adres"]))
	{
		$adres = test_input($_POST["adres"]);
		array_push($array_input_data, $adres);
		$query.= "Address = ?";
		
		if($_SESSION["User"]->Admin != 1 && $_SESSION["User"]->UserName == $_POST["user"])
		{
			$_SESSION["User"]->Address = $adres;
		}
	}
	
	// if an admin changed the permissions of this account
	if(isset($_POST["admin"]) && $_SESSION["User"]->Admin == 1)
	{
		$admin = test_input($_POST["admin"]);
		array_push($array_input_data, $admin);
		$query.= "Admin = ?";
	}
	
	
	array_push($array_input_data, $userId);
	$query.= " WHERE UserNum = ? ;";
	
	// execute the query
	try 
	{
		$stmt = $conn->prepare($query);
		
		$stmt->execute($array_input_data);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	header("location: ../account.php?user=".$_POST["user"]."&account_error=no_error");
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