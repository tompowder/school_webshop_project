<?php

include_once "database_connection.php";
include_once "objects_classes.php";
session_start();

// cheke if the user is logged in
if(!isset($_SESSION["User"]))
{
	header("location: ../index.php");
	exit();
}

if(isset($_POST["submit"]))
{
	
	if ($_SERVER["REQUEST_METHOD"] == "POST" && $_SESSION["User"]->Admin == 1)
	{
		// get the post data
		$UserNum= $_POST["UserNum"];
		
		// remove the user account 
		remove_User($conn, $UserNum);
	}
}

header("location: ../index.php");
exit();

function remove_User($conn, $UserNum)
{

	try 
	{
		$stmt = $conn->prepare("
		DELETE FROM user
		WHERE UserNum = :UserNum ");
	
		$stmt->bindParam(':UserNum', $UserNum);
		
		$stmt->execute();
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	header("location: ../".$_POST["link"]);
	exit();
}
?>