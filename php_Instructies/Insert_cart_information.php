<?php

$Order_Valid = true; 

// get the info of the order with incomplete status from the user
function product_information($conn)
{
	
	$user_Id = $_SESSION["User"]->UserID;
	
	try
	{
		$stmt = $conn->prepare("
		SELECT orderdetail.OrderLineNum, product.Product_Name, productdetail.Quantity, productdetail.Metric, 
		productdetail.Price, productdetail.Stock, orderdetail.Amount, `order`.OrderNum, product.Image_1, product.Active
		FROM product
		RIGHT JOIN productdetail ON product.ProductNum = productdetail.ProductNum
		RIGHT JOIN orderdetail ON productdetail.ProductDetailNum = orderdetail.ProductNum
		RIGHT JOIN `order` ON orderdetail.OrderNum = `order`.OrderNum  
		WHERE `order`.Status = 'Incomplete'
		AND `order`.UserNum = ?
		ORDER BY orderdetail.OrderLineNum DESC;");
		
		$stmt->execute(array($user_Id));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	$stmt = Null;
	
	
	return $row;
}

// get the total price of all the products in the incomplete order
function Total_price($conn)
{	
	if(isset($_SESSION["User"]))
	{
		$user_Id = $_SESSION["User"]->UserID;
		
		try
		{
			$stmt = $conn->prepare("
			SELECT SUM(productdetail.Price * orderdetail.Amount) as Total_price
			FROM `order`
			INNER JOIN orderdetail ON `order`.OrderNum = orderdetail.OrderNum
			INNER JOIN productdetail ON productdetail.ProductDetailNum = orderdetail.ProductNum
			WHERE `order`.Status = 'Incomplete'
			AND `order`.UserNum =? ;");
			
			$stmt->execute(array($user_Id));
			$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
		}
		catch(PDOException $e) 
		{
			$conn = Null;
			die("Connection failed: " . $e->getMessage());
		}
		
		echo $row[0]["Total_price"];
	}
}

// write all the products in the incomplete order
function Write_Cart_Products($conn)
{
	if(!isset($_SESSION["User"]))
	{
		return;
	}
	
	$row = product_information($conn);
	
	$amount = count($row);
	
	
	if(count($row) == 0)
	{
		return;
	}
	
	for ($x = 0; $x < $amount; $x++)
	{
		$message = "";
		
		if(!isset($row[$x]["Product_Name"]) || $row[$x]["Active"] == 0 ) // triger this if actif is 0 
		{
			echo"
			<tr>
				<td>
				<div class='cart-info'>
				<img src='images/plus-circle-grey-background.jpg' >
					<div>
						<p>
							dit product niet meer beschikbaar
						</p>
						<form action='php_Instructies/remove_order.php' method='post'>
						<button class='Remove_button' type='submit' name='submit_remove'>Remove</input> 
						<input type='hidden' name='Bestelregelnr' value=" . $row[$x]["OrderLineNum"] . ">
						</form> 
						<br> 
					</div>
				</td>
				<td >
					". $row[$x]["Amount"] ."
				</td>
				<td>
					
				</div>
				</td>
				
			</tr>";
			
			$GLOBALS["Order_Valid"] = false;
			continue;
		}
		
		
		if($row[$x]["Amount"] > $row[$x]["Stock"])
		{
			$message = "er kan vertraging oplopen<br> door product/hoeveelheid";
		}
		
		echo"
		<tr>
			<td>
			<div class='cart-info'>
			<a href='productsdetails.php?Product=".$row[$x]["Product_Name"]."'>
				<img src='". $row[$x]["Image_1"] ."' >
			</a>
				<div>
					<p>
						". $row[$x]["Product_Name"] ."
					</p>
					<small>Price: $". $row[$x]["Price"] ." | ". $row[$x]["Quantity"] ." ". $row[$x]["Metric"] ."</small>
					<br> 
					<p class='message'>$message</p>
					<form action='php_Instructies/remove_order.php' method='post'>
						<button class='Remove_button' type='submit' name='submit_remove'>Remove</input> 
						<input type='hidden' name='Bestelregelnr' value=" . $row[$x]["OrderLineNum"] . ">
					</form> 
				</div>
			</td>
			<td>
				". $row[$x]["Amount"] ."
			</td>
			<td>
				€". $row[$x]["Price"] * $row[$x]["Amount"] ."
			</div>
			</td>
			
		</tr>";
	}
}

// if the order contains an remove product you cant you get an error
function Complete_Order_Button($Order_Valid)
{
	if($Order_Valid)
	{
		echo"
			<form action='php_Instructies/finalise_cart_transaction.php' method='post'>
				<button type='submit' name='submit_final' class='btn'>kopen</button>
			</form>";
	}
	else if (!$Order_Valid)
	{
		echo"<button onclick='return Button_Error()' class='btn'>kopen</button>";
	}
}

?>