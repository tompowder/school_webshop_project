<?php
	
include_once "database_connection.php";
include_once "objects_classes.php";
session_start();

if(isset($_SESSION["User"]))
{
	if(isset($_POST["submit_remove"]))
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST")
		{
			// get the post data
			$user_id = $_SESSION["User"]->UserID;
			$Bestelregelnr = $_POST["Bestelregelnr"];
			
			remove_orderdetail($conn, $user_id, $Bestelregelnr);
		}
	}
}

header("location: ../cart.php?verwijder=error");
exit();

// remove the specified orderdetail
function remove_orderdetail($conn, $user_id, $orderLineNum)
{
	// get the order number
	try 
	{
		$stmt = $conn->prepare("
		SELECT * FROM `order`
		WHERE Status = 'Incomplete' 
		AND UserNum =? ");
		
		$stmt->execute(array($user_id));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	$orderNum = $row[0]["OrderNum"];
	$stmt = Null;
	
	// check how many orderdetails there are checken hoeveel
	try 
	{
		$stmt = $conn->prepare("
		SELECT * FROM orderdetail 
		WHERE OrderNum = ?");

		$stmt->execute(array($orderNum));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	$hoeveel_bestellingendetails = count($row);
	$stmt = Null;
	
	// remove the orderdetail
	try 
	{
		$stmt = $conn->prepare("
		DELETE FROM orderdetail
		WHERE OrderNum = :orderNum 
		AND OrderLineNum = :orderLineNum");
	
		$stmt->bindParam(':orderNum', $orderNum);
		$stmt->bindParam(':orderLineNum', $orderLineNum);
		
		$stmt->execute();
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	$stmt = Null;
	
	if($hoeveel_bestellingendetails == 1 || $hoeveel_bestellingendetails == $orderLineNum)
	{
		header("location: ../cart.php?verwijder=no_error2");
		exit();
	}
	
	// make it so ther are no gaps in the orderLineNum
	// may not be needed
	$loops = $hoeveel_bestellingendetails - $orderLineNum;
	
	try 
	{
	
		$stmt = $conn->prepare("
		UPDATE orderdetail SET OrderLineNum = :orderLineNum1 
		WHERE OrderNum = :orderNum 
		AND OrderLineNum = :orderLineNum2 ");
		
		for ($x = $orderLineNum; $x < $loops + $orderLineNum + 1; $x++)
		{	
			$y = $x - 1;
			$stmt->bindParam(':orderLineNum1', $y);
			$stmt->bindParam(':orderNum', $orderNum);
			$stmt->bindParam(':orderLineNum2', $x);
			
			$stmt->execute();
		}
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	$stmt = Null;
	header("location: ../cart.php?verwijder=no_error1");
	exit();
}
?>