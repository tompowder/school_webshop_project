<?php

include_once "database_connection.php";
include_once "php_Instructies/objects_classes.php";
session_start();

// check if the user is logged in
if(!isset($_SESSION["User"]))
{
	header("location: index.php");
	exit();
}

if(isset($_POST["submit"]))
{
	
	if ($_SERVER["REQUEST_METHOD"] == "POST" && $_SESSION["User"]->Admin == 1)
	{
		// get the post data
		$productNum = $_POST["Productnr"];
		
		// remove the product from the database
		Remove_Product($conn, $productNum);
	}
}

header("location: ../index.php");
exit();

// remove the product from the database
function Remove_Product($conn, $productNum)
{
	
	// remove the product
	try 
	{
		$stmt = $conn->prepare("
		DELETE FROM product
		WHERE ProductNum = :productNum ");
	
		$stmt->bindParam(':productNum', $productNum);
		
		$stmt->execute();
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// remove the productdetails
	try 
	{
		$stmt = $conn->prepare("
		DELETE FROM productdetail
		WHERE ProductNum = :productNum ");
	
		$stmt->bindParam(':productNum', $productNum);
		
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