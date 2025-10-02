<?php
// multiplier for the algorithm

// turn this into json thing
// the amount of users have purchased this product
$user_var = 10;

// the amount of orders contain this product
$order_var = 5;

// the amount this product is solde
$product_var = 2;

// the amount of mony this product made
$profit_var = 0.5;

// get random products displays that are of active products
function Get_Display_random_Data($conn, $amount) 
{
	// get alle of the product data 
	try 
	{
		$stmt = $conn->prepare("
		SELECT product.Product_Name, product.Image_1, productdetail.Price FROM product
		INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum
		WHERE product.Active = 1
		GROUP by product.Product_Name;");
		
		$stmt->execute();
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// get an random range of numbers that symbolise the index nuber in row
	$Amount_Of_Products = count($row) - 1;
	$numbers = Random_Number_Range(0, $Amount_Of_Products, $amount);
	
	// write the product display
	Write_Display($row, $amount, $numbers);
}

// get the moste populair products that are active
function Get_Display_Popular_data($conn, $amount)
{
	try 
	{
		$stmt = $conn->prepare("
		SELECT product.Product_Name, product.Image_1, productdetail.Price,
		ROUND((count(DISTINCT `user`.UserNum) * ?) + (COUNT(`order`.OrderNum) * ?) +  
              (SUM(orderdetail.Amount) * ?) + (SUM(productdetail.Price * orderdetail.Amount) * ?), 0) AS score
		FROM product
		LEFT JOIN productdetail ON productdetail.ProductNum = product.ProductNum
		LEFT JOIN orderdetail ON orderdetail.ProductNum = productdetail.ProductDetailNum
		LEFT JOIN `order` ON `order`.OrderNum = orderdetail.OrderNum
		LEFT JOIN `user` ON `user`.UserNum = `order`.UserNum 
		WHERE NOT `order`.Status = 'Incomplete'
		AND product.Active = 1
		GROUP BY product.ProductNum  
		ORDER BY score DESC;");
		
		$stmt->execute(array($GLOBALS["user_var"], $GLOBALS["order_var"], 
		$GLOBALS["product_var"], $GLOBALS["profit_var"]));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// make an array with 1 to $amount
	$numbers = array();
	
	for ($x = 0; $x < $amount; $x++) 
	{
		array_push($numbers, $x);
	}
	
	// write the product display
	Write_Display($row, $amount, $numbers);
}

// get product data of an specified category and without an specified product
function Get_Display_category_random_Data($conn, $amount, $category, $no_Show) 
{
	try 
	{
		$stmt = $conn->prepare("
		SELECT product.Product_Name, product.Image_1, productdetail.Price FROM product
		INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum
		WHERE product.Active = 1
		AND product.Category =?
		AND NOT product.ProductNum =?
		GROUP BY product.Product_Name;");
		
		$stmt->execute(array($category, $no_Show));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// when ther are the specified amount or more are founds
	if(count($row) >= $amount)
	{
		// get an random range of numbers that symbolise the index nuber in row
		$Amount_Of_Products = count($row) - 1;
		$numbers = Random_Number_Range(0, $Amount_Of_Products, $amount);
		
		// write the product displays
		Write_Display($row, $amount, $numbers);
	}
	// when ther is an page error
	else if ($no_Show == null)
	{
		// put random product displays on the screen
		Get_Display_random_Data($conn, $amount);
	}
	// when is nothing found
	else if (count($row) == 0)
	{
		// put the random product displays without an specified product
		Random_Display_Data_NRD($conn, $amount, $no_Show);
	}
	// when less is fond than the specified amount
	else
	{
		// get an random range of numbers that symbolise the index nuber in row
		$Amount_Of_Found_Products = count($row);
		$numbers = Random_Number_Range(0, $Amount_Of_Found_Products - 1, $amount);
		
		// write the product displays of the found products
		Write_Display($row, $Amount_Of_Found_Products, $numbers);
		
		// get the leftover amount
		$amount = $amount - $Amount_Of_Found_Products;
		
		// put the random product displays as the leftover amount without an specified category
		Random_Display_Data_NRC($conn, $amount, $category);
	}
	
}

// put the random product displays without an specified product
// NRD means No Repeating data
function Random_Display_Data_NRD($conn, $amount, $no_Show)
{
	
	try 
	{
		$stmt = $conn->prepare("
		SELECT product.Product_Name, product.Image_1, productdetail.Price FROM product
		INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum
		WHERE product.Active = 1
		AND NOT product.ProductNum =?
        GROUP BY product.Product_Name;");
		
		$stmt->execute(array($no_Show));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// get an random range of numbers that symbolise the index nuber in row
	$Amount_Of_Products = count($row) - 1;
	$numbers = Random_Number_Range(0, $Amount_Of_Products, $amount);
	
	// write the product displays
	Write_Display($row, $amount, $numbers);
}

// put the random product displays without an specified category
// NRC means No Repeating category
function Random_Display_Data_NRC($conn, $amount, $category)
{
	
	try 
	{
		$stmt = $conn->prepare("
		SELECT product.Product_Name, product.Image_1, productdetail.Price FROM product
		INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum
		WHERE product.Active = 1
		AND NOT product.Category =?
        GROUP BY product.Product_Name;");
		
		$stmt->execute(array($category));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// get an random range of numbers that symbolise the index nuber in row
	$Amount_Of_Products = count($row) - 1;
	$numbers = Random_Number_Range(0, $Amount_Of_Products, $amount);
	
	// write the product displays
	Write_Display($row, $amount, $numbers);
}

// give an random range of numbers 
function Random_Number_Range($min, $max, $amount)
{
	$numbers = range($min, $max);
	shuffle($numbers);
	return array_slice($numbers, 0, $amount);
}

// get data for product page
function Get_Display_Orderly_Data($conn, $amount, $category, $page, $search, $order)
{
	
	$array_input_data = array();
	
	// get the start of the query
	if($order == "populair")
	{
		// start of the populair query
		$query = "
		SELECT product.Product_Name, product.Image_1, productdetail.Price,
		ROUND((count(DISTINCT `user`.UserNum) * ?) + (COUNT(`order`.OrderNum) * ?) +  
              (SUM(orderdetail.Amount) * ?) + (SUM(productdetail.Price * orderdetail.Amount) * ?), 0) AS score
		FROM product
		LEFT JOIN productdetail ON productdetail.ProductNum = product.ProductNum
		LEFT JOIN orderdetail ON orderdetail.ProductNum = productdetail.ProductDetailNum
		LEFT JOIN `order` ON `order`.OrderNum = orderdetail.OrderNum
		LEFT JOIN `user` ON `user`.UserNum = `order`.UserNum 
		WHERE (NOT `order`.Status = 'Incomplete'
		OR `order`.Status IS Null)		
		AND product.Active = 1 ";
		
		
		array_push($array_input_data, $GLOBALS["user_var"]);
		array_push($array_input_data, $GLOBALS["order_var"]);
		array_push($array_input_data, $GLOBALS["product_var"]);
		array_push($array_input_data, $GLOBALS["profit_var"]);
	}
	else
	{
		$query = "
		SELECT product.Product_Name, product.Image_1, productdetail.Price FROM product
		INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum 
		WHERE product.Active = 1 ";
	}
	
	// if an category is selected 
	if($category != null)
	{
		$query .= "AND product.Category =? ";
		array_push($array_input_data, $category);
	}
	
	// if an search is used
	if($search != null)
	{
		$search = "%".$search."%";
		
		$query .= "AND product.Product_Name LIKE ? ";
		array_push($array_input_data, $search);
	}
	
	$query .= "GROUP BY product.Product_Name ";
	
	// put an order to the query
	if($order == "alphabetic")
	{
		$query .= "ORDER BY product.Product_Name ASC;";
	}
	else if($order == "counter_alphabetic")
	{
		$query .= "ORDER BY product.Product_Name DESC;";
	}
	else if ($order == "price_min")
	{
		$query .= "ORDER BY productdetail.Price ASC;";
	}
	else if ($order == "price_max")
	{
		$query .= "ORDER BY productdetail.Price DESC;";
	}
	else if ($order == "populair")
	{
		$query .= " ORDER BY score DESC;";
	}
	else
	{
		$query .= "ORDER BY product.Product_Name ASC;";
	}
	
	// execute the query
	try 
	{
		$stmt = $conn->prepare($query);
		
		$stmt->execute($array_input_data);
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// calculate wat products need to be shown on the page
	$Amount_Of_Products = count($row) - 1;
	
	if($amount > $Amount_Of_Products + 1)
	{
		$amount = $Amount_Of_Products + 1;
		
		$numbers = range(0, $Amount_Of_Products); 
	}
	else
	{
		$numbers = range(($page - 1) * $amount, $Amount_Of_Products); 
		
		if ($amount < count($numbers))
		{
			$amount = $amount;
		}
		else
		{
			$amount = count($numbers);
		}
	}
	
	$numbers = array_slice($numbers, 0, $amount);
	
	// write the product displays
	Write_Display($row, $amount, $numbers);
}

// get the amount of pages that are necessary to put alle of the data on
function Get_Amount_of_pages($conn, $category, $search, $amount)
{
	// the start of the query
	$query = "
	SELECT productdetail.ProductNum FROM product 
	INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum 
	WHERE product.Active = 1 ";
	
	$array_input_data = array();
	
	// if an category is selected 
	if($category != null)
	{
		$query .= "AND product.Category =? ";
		array_push($array_input_data, $category);
	}
	
	// if an search is used
	if($search .= null)
	{
		$search = "%".$search."%";
		
		$query .= "AND product.Product_Name LIKE ? ";
		array_push($array_input_data, $search);
		
	}
	
	$query .= "GROUP BY product.Product_Name;";
	
	// execute the query
	try 
	{
		$stmt = $conn->prepare($query);
		
		$stmt->execute($array_input_data);
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// calculate the amount of pages that are necessary 
	$result = ceil((count($row) - 1) / $amount);
	
	if($result == 0)
	{
		$result = 1;
	}
	
	return $result;
}

// write the displays or if nothing is found tell the user no product found
function Write_Display($row, $amount, $numbers) 
{
	// when no products are found
	if(count($row) < $amount)
	{
		echo "
		<div class='col-2'>
		<h1> No product found </h1>
		</div>";
		return;
	}
	
	// write the display
	for ($x = 0; $x <= $amount - 1; $x++) 
	{
		echo "<div class='col-4'>
		<a href='productsdetails.php?Product=".$row[$numbers[$x]]["Product_Name"]."'>
		<img src='".$row[$numbers[$x]]["Image_1"]."'>
		</a>
		<h4>".$row[$numbers[$x]]["Product_Name"]." </h4>
		<div class='rating'>
		<i class='fa fa-star'></i>
		<i class='fa fa-star'></i>
		<i class='fa fa-star'></i>
		<i class='fa fa-star'></i>
		<i class='fa fa-star-o'></i>
		</div>
		<p>€".$row[$numbers[$x]]["Price"]."</p>
		</div>";
	}
}

?>