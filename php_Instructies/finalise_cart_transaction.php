<?php
	
include_once "database_connection.php";
include_once "objects_classes.php";
session_start();

if(isset($_SESSION["User"]))
{
	if(isset($_POST["submit_final"]))
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST")
		{
			$user_id = $_SESSION["User"]->UserID;
			
			// check if you have too many orders
			Check_Orders_Amount($conn, $user_id);
			
			Finish_Order($conn, $user_id);
		}
	}
}

header("location: ../cart.php?aankoop=error");
exit();

// check if you have too many orders the max is 10
function Check_Orders_Amount($conn, $user_id)
{
	
	try
	{
		$stmt = $conn->prepare("
		SELECT count(*) AS amount_of_orders FROM `order` 
		WHERE Status = 'pending' 
		AND UserNum =?;");

		$stmt->execute(array($user_id));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// check if you have more then 10
	if($row[0]["amount_of_orders"] > 10)
	{
		header("location: ../cart.php?aankoop=to_many_orders");
		exit();
	}
	
}


function Finish_Order($conn, $user_id)
{	
	// check if there is a order
	
	try
	{
		$stmt = $conn->prepare("
		SELECT * FROM `order` 
		WHERE Status = 'Incomplete' 
		AND UserNum =?");

		$stmt->execute(array($user_id));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	$stmt = Null;
	
	if (count($row) == 0)
	{
		header("location: ../cart.php?aankoop=no_order");
		exit();
	}
	
	$ordernr = $row[0]["OrderNum"];
	
	// Check if there are orderdetails
	
	try
	{
		$stmt = $conn->prepare("
		SELECT * FROM orderdetail 
		WHERE OrderNum =? ");

		$stmt->execute(array($ordernr));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	$stmt = Null;
	
	if (count($row) == 0)
	{
		header("location: ../cart.php?aankoop=no_orderdetails");
		exit();
	}
	
	// update the order
	try
	{
		$stmt = $conn->prepare("
		UPDATE `order` 
		SET Status = 'pending', Reg_date = CURRENT_TIMESTAMP
		WHERE UserNum = :user_id
		AND Status = 'Incomplete' ");
		
		//DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
		
		$stmt->bindParam(':user_id', $user_id);
		$stmt->execute();
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	header("location: ../cart.php?aankoop=no_error");
	exit();
}
?>