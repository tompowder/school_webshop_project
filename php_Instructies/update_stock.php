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
		$Stock = $_POST["Stock"];
		$Productnr = $_POST["Productnr"];
		
		// change the value of the stock
		Update_Stock($conn, $Stock, $Productnr);
	}
}

header("location: ../index.php");
exit();

// update the stock
function Update_Stock($conn, $Stock, $Productnr)
{

	try 
	{
		$stmt = $conn->prepare("
		UPDATE productdetail
		SET Stock = :Stock
		WHERE ProductDetailNum = :Productnr ");
	
		$stmt->bindParam(':Productnr', $Productnr);
		$stmt->bindParam(':Stock', $Stock);
		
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