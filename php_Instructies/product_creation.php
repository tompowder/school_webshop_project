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
		
		$size = $_POST["size"];
		
		// check if it is one of two sizes
		if($size != "small" && $size != "large")
		{
			header("location: ../admin.php?page=1&type=product&order=alphabetic");
			exit();
		}
		
		// check if ther already an test product
		No_Duplicates_test_product($conn);
		
		// make an niew product 
		Make_Product($conn, $size);
	}
}

header("location: ../index.php");
exit();

// if ther is an already an test product and send the user to it
function No_Duplicates_test_product($conn)
{
	try 
	{
		$stmt = $conn->prepare("
		SELECT * FROM product
		WHERE Product_Name = 'test product';");
		
		$stmt->execute();
		
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	if(count($row) > 0)
	{
		header("location: ../productsdetails.php?Product=test%20product&error=error");
		exit();
	}
	
}

// make an niew test product and send the user to it
function Make_Product($conn, $size)
{
	// make the niew product
	try 
	{
		$stmt = $conn->prepare("
		INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
		VALUES ('test product', 'Miscellaneous', 0, 'images/plus-circle-grey.jpg', 'images/plus-circle-grey-background.jpg', 'images/plus-circle-grey-background.jpg', 'images/plus-circle-grey-background.jpg', 
		'test decription');");
		
		$stmt->execute();
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// get the id of the niew product
	try 
	{
		$stmt = $conn->prepare("
		SELECT ProductNum FROM `product`
		WHERE ProductNum = (SELECT MAX(product.ProductNum) FROM `product` );");
		
		$stmt->execute();
		
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// add productsdetails to the niew product
	if($size == "small")
	{
		try 
		{
			$stmt = $conn->prepare("
			INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (? , 0, 0, 'KG', 0);");
			
			$stmt->execute(array($row[0]["ProductNum"]));
		}
		catch(PDOException $e) 
		{
			$conn = Null;
			die("Connection failed: " . $e->getMessage());
		}
		
	}
	else if($size == "large")
	{
		$num = 0;
		
		for($x = 0; $x < 3; $x++)
		{
			try 
			{
				$stmt = $conn->prepare("
				INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
				VALUES (? , 0, ?, 'KG', 0);");
				
				$stmt->execute(array($row[0]["ProductNum"], $num));
			}
			catch(PDOException $e) 
			{
				$conn = Null;
				die("Connection failed: " . $e->getMessage());
			}
			$num++;
		}
	}
	
	header("location: ../productsdetails.php?Product=test%20product");
	exit();
	
}
?>