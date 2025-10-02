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
		$orderNum = $_POST["OrderNum"];
		$status = $_POST["Status"];
		
		if($status == "Null")
		{
			header("location: ../admin.php?page=1&type=product&order=alphabetic");
			exit();
		}
		
		// update the status of the order
		Update_Status($conn, $orderNum, $status);
	}
}

header("location: ../index.php");
exit();

// update the status of the order
function Update_Status($conn, $orderNum, $status)
{
	// if the status that it is changede to is send remove 
	// the stock of the products in the order
	if($status == "send")
	{
		Remove_Stock($conn, $orderNum);
	}
	
	// update the order
	try 
	{
		$stmt = $conn->prepare("
		UPDATE `order`
		SET Status = :Status
		WHERE OrderNum = :orderNum ");
	
		$stmt->bindParam(':Status', $status);
		$stmt->bindParam(':orderNum', $orderNum);
		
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

// remove stoke of the products that are in the order  
function Remove_Stock($conn, $orderNum)
{
	// get the productdetail number of the products in the order
	try 
	{
		$stmt = $conn->prepare("
		SELECT orderdetail.OrderLineNum, productdetail.ProductDetailNum , productdetail.Stock - orderdetail.Amount as Leftover FROM `order`
		INNER JOIN orderdetail ON `order`.OrderNum = orderdetail.OrderNum
		INNER JOIN productdetail ON orderdetail.ProductNum = productdetail.ProductDetailNum
		WHERE `order`.OrderNum = ? 
		ORDER BY orderdetail.OrderLineNum ASC; ");
	
		
		$stmt->execute(array($orderNum));
		
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// cheke if the stock goes below Zero
	for($x = 0; $x < count($row); $x++) 
	{
		if($row[$x]["Leftover"] < 0)
		{
			header("location: ../".$_POST["link"]);
			exit();
			// give an error later
		}
	}
	
	// update the stock
	for($x = 0; $x < count($row); $x++) 
	{
		try 
		{
			$stmt = $conn->prepare("
			UPDATE productdetail
			SET Stock = :Stock
			WHERE ProductDetailNum = :Productnr ");
			
			$stmt->bindParam(':Stock', $row[$x]["Leftover"]);
			$stmt->bindParam(':Productnr', $row[$x]["ProductDetailNum"]);
			
			$stmt->execute();
		}
		catch(PDOException $e) 
		{
			$conn = Null;
			die("Connection failed: " . $e->getMessage());
		}
	}
	
}
?>