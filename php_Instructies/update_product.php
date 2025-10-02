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

// get a name to send the user back when update fails
$old_Product_Name = test_input($_POST["Old_Product_Name"]);

if(isset($_POST["submit"]))
{
	if($_SERVER["REQUEST_METHOD"] == "POST" && $_SESSION["User"]->Admin == 1)
	{
		// remove sql injection
		$Product_Name = test_input($_POST["Product_Name"]);
		$Price = test_input($_POST["Price"]);
		$Stock = test_input($_POST["Stock"]);
		$Quantity = test_input($_POST["Quantity"]);
		$Metric = test_input($_POST["Metric"]); // maby chek if is a valid metric?
		$Description = test_input($_POST["Description"]);
		$Category = test_input($_POST["Category"]);
		$Active = test_input($_POST["Active"]); // maby chek if its 1 or 0
		$Productnr = test_input($_POST["Productnr"]);
		
		// check if the niew product name is not same as ander product
		if($Product_Name != $old_Product_Name)
		{
			No_Duplicates_Names($conn, $Product_Name, $old_Product_Name);
		}
		
		// update the data of the product
		Change_product($conn, $Product_Name, $Price, $Stock, $Quantity, $Metric, $Description, $Category, $Active, $Productnr);
	}
	
}

header("location: ../productsdetails.php?Product=". $old_Product_Name  ."&error=error");
exit();

// check if the niew product name is not same as ander product
function No_Duplicates_Names($conn, $Product_Name, $old_Product_Name)
{
	try 
	{
		$stmt = $conn->prepare("
		SELECT * FROM product
		WHERE Product_Name = ?;");
		
		$stmt->execute(array($Product_Name));
		
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	if(count($row) > 0)
	{
		header("location: ../productsdetails.php?Product=". $old_Product_Name ."&error=error");
		exit();
	}
	
}

// update the data of the product
function Change_product($conn, $Product_Name, $Price, $Stock, $Quantity, $Metric, $Description, $Category, $Active, $Productnr)
{
	
	try 
	{
		$stmt = $conn->prepare("UPDATE product
		INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum
		SET product.Product_Name = :product_Name, product.Active = :active,  product.Category = :category, product.Description = :description, 
		productdetail.Stock = :stock, productdetail.Quantity = :quantity, productdetail.Metric = :metric, productdetail.Price = :price
		WHERE productdetail.ProductDetailNum = :productnr");
		
		$stmt->bindParam(':product_Name', $Product_Name);
		$stmt->bindParam(':price', $Price);
		$stmt->bindParam(':stock', $Stock);
		$stmt->bindParam(':quantity', $Quantity);
		$stmt->bindParam(':metric', $Metric);
		$stmt->bindParam(':description', $Description);
		$stmt->bindParam(':category', $Category);
		$stmt->bindParam(':active', $Active);
		$stmt->bindParam(':productnr', $Productnr);
		
		$stmt->execute();
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	header("location: ../productsdetails.php?Product=". $Product_Name ."&error=no_error");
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