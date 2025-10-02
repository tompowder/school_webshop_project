<?php
include_once "database_connection.php";
include_once "objects_classes.php";
session_start();

// check if the user is logged in
if(isset($_SESSION["User"]))
{
	if(isset($_POST["submit"]))
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST")
		{
			// get the post data
			$user_id = test_input($_SESSION["User"]->UserID);
			$Hoeveelheid = test_input($_POST["Hoeveelheid"]);
			$Productnr = test_input($_POST["Productnr"]);
			$ProductName = test_input($_POST["ProductName"]);
			
			add_order($conn, $user_id);
			add_order_detail($conn, $user_id, $Productnr, $Hoeveelheid, $ProductName);
		}
	}
}
else
{
	$ProductName = test_input($_POST["ProductName"]);
	header("location: ../productsdetails.php?Product=". $ProductName ."&order_error=not_login");
	exit();
}

$ProductName = test_input($_POST["ProductName"]);
header("location: ../productsdetails.php?Product=". $ProductName ."&order_error=error");
exit();

// add an order if ther is none
function add_order($conn, $user_id)
{	
// check if ther is an order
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
	
	if (count($row) == 0)
	{
		// add the order
		
		try
		{
			$stmt = $conn->prepare("
			INSERT INTO `order` (UserNum, Status)
			VALUES (:user_id, 'Incomplete')");
			
			$stmt->bindParam(':user_id', $user_id);
			$stmt->execute();
		}
		catch(PDOException $e) 
		{
			$conn = Null;
			die("Connection failed: " . $e->getMessage());
		}
	}
}


// trun this huge function into smoler ones

function add_order_detail($conn, $user_id, $ProductNum, $Amount, $ProductName)
{
	// check if the product is avaleble
	
	try
	{
		$stmt = $conn->prepare("
		SELECT product.Product_Name FROM product
		INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum
		WHERE Active = 1
		AND productdetail.ProductDetailNum = ?; ");
		
		$stmt->execute(array($ProductNum));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	if(count($row) !=  1)
	{
		header("location: ../productsdetails.php?Product=".$ProductName."&order_error=not_avaleble");
		exit();
		return;
	}
	
	// Get the order number
	
	try
	{
		$stmt = $conn->prepare("
		SELECT * FROM `order`
		WHERE UserNum =?
		AND Status = 'Incomplete' ");
		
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
	
	// put 2 orderdetails of the same type together if possible
	
	// check if the product is already in the order
	try
	{
		$stmt = $conn->prepare("
		SELECT * FROM `orderdetail` 
		WHERE orderdetail.ProductNum = ? 
		AND OrderNum = ?; ");
		
		$stmt->execute(array($ProductNum, $orderNum));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	if(count($row) == 1)
	{
		// put the 2 order together
		$new_Amount = $Amount + $row[0]["Amount"];
		
		// if the order amount goes beyond the maximum
		if($new_Amount > 999)
		{
			$new_Amount = 999;
		}
		
		// update the database
		try
		{
			$stmt = $conn->prepare("
			UPDATE `orderdetail` 
			SET Amount = :amount
			WHERE ProductNum = :productNum 
			AND OrderNum = :orderNum; ");
			
			$stmt->bindParam(':amount', $new_Amount);
			$stmt->bindParam(':productNum', $ProductNum);
			$stmt->bindParam(':orderNum', $orderNum);
			
			$stmt->execute();
			$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
		}
		catch(PDOException $e) 
		{
			$conn = Null;
			die("Connection failed: " . $e->getMessage());
		}
		
		header("location: ../productsdetails.php?Product=".$ProductName."&order_error=no_error");
		exit();
		return;
	}
	
	// check the amount of orderdetails To get the correct orderLineNum
	try
	{
		$stmt = $conn->prepare("
		SELECT * FROM orderdetail
		WHERE OrderNum =? ");
		
		$stmt->execute(array($orderNum));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	$orderLineNum = count($row) + 1;
	$stmt = Null;
	
	// make the orderdetails
	try
	{
		$stmt = $conn->prepare("
		INSERT INTO orderdetail (OrderNum, OrderLineNum, ProductNum, Amount)
		VALUES (:orderNum, :orderLineNum, :productNum, :amount)");
		
		$stmt->bindParam(':orderNum', $orderNum);
		$stmt->bindParam(':orderLineNum', $orderLineNum);
		$stmt->bindParam(':productNum', $ProductNum);
		$stmt->bindParam(':amount', $Amount);
		
		$stmt->execute();
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	header("location: ../productsdetails.php?Product=".$ProductName."&order_error=no_error");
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