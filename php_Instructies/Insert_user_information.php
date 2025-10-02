<?php 

// check if the user is logged in
if(!isset($_SESSION["User"]))
{
	header("location: index.php");
	exit();
}

// if the user is not an admin and 
// the username in the session is not the same as the one in the GET
if($_SESSION["User"]->Admin != 1 && $_SESSION["User"]->UserName != $_GET["user"])
{
	header("location: account.php?user=".$_SESSION["User"]->UserName);
	exit();
}

// if the is an admin
if($_SESSION["User"]->Admin == 1)
{
	// get the data from the username in the GET and put it $user
	try
	{
		$stmt = $conn->prepare("SELECT * FROM `user`
		WHERE Nickname = ?;");
		
		$stmt->execute(array($_GET["user"]));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
		
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	$user = new User(
	$row[0]["UserNum"], 
	$row[0]["Nickname"], 
	$row[0]["First_name"], 
	$row[0]["Last_name"], 
	$row[0]["Email"], 
	$row[0]["Admin"]
	);
	
	$user->Address = $row[0]["Address"];
	$user->Residence = $row[0]["Residence"];
	$user->PostalCode = $row[0]["PostalCode"];
	
}
else
{
	$user = $_SESSION["User"];
}


// get the data on old orders that the user has made
function order_information($conn, $user_Id)
{
	
	try
	{
		$stmt = $conn->prepare("
		SELECT `order`.OrderNum, orderdetail.OrderLineNum, product.Product_Name, productdetail.Quantity, productdetail.Metric, 
		productdetail.Price, productdetail.Stock, orderdetail.Amount, `order`.Status, `order`.Reg_date, product.Image_1, product.Active
		FROM product
		RIGHT JOIN productdetail ON product.ProductNum = productdetail.ProductNum
		RIGHT JOIN orderdetail ON productdetail.ProductDetailNum = orderdetail.ProductNum
		RIGHT JOIN `order` ON orderdetail.OrderNum = `order`.OrderNum  
		WHERE `order`.UserNum = ?
        AND (`order`.Status = 'pending'
		OR `order`.Status = 'sending'
		OR `order`.Status = 'send'
		OR `order`.Status = 'complete')
		ORDER BY `order`.OrderNum DESC, orderdetail.OrderLineNum ASC;");
		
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


// write the data of the old orders
function Write_Cart_Products($conn, $user_Id)
{
	// get the data of the old orders
	$row = order_information($conn, $user_Id);
	
	// check if there are any old orders
	$amount = count($row);
	
	if($row == 0)
	{
		return;
	}
	
	if(count($row) == 0)
	{
		return;
	}
	
	$num = $row[0]["OrderNum"];
	$total = 0;
	
	// write the orders
	echo "<table class='order'>
		<tr>
			<th>Producten</th>
			<th>Aantal</th>
			<th>Subtotal</th>
		</tr>
		";
	
	for ($x = 0; $x <= $amount - 1; $x++)
	{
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
			continue;
		}
		
		
		if($num != $row[$x]["OrderNum"])
		{
			Write_Total_price($row[$x - 1], $total);
			
			$total = 0;
			$num = $row[$x]["OrderNum"];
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
				</div>
			</td>
			<td >
				". $row[$x]["Amount"] ."
			</td>
			<td>
				€". $row[$x]["Price"] * $row[$x]["Amount"] ."
			</div>
			</td>
			
		</tr>";
		
		$total += $row[$x]["Price"] * $row[$x]["Amount"];
		
		
	}
	
	echo"
		</table>
		<div class='total-price order'>
		
			<table>
				<tr>
					<td>Totaal</td>
					<td>€$total</td>
					
				</tr>
				
				<tr>
					<td> status: ". $row[count($row) - 1]["Status"] ."  </td>
					<td>  bestel datum: <br> ". $row[count($row) - 1]["Reg_date"]. "  </td>
				</tr>
				
			</table>
		</div>
	";
}


// Write the total price of the old order 
function Write_Total_price($row, $total)
{
	echo"
		</table>
		
		<div class='total-price order'>
		
			<table>
				<tr>
					<td>Totaal</td>
					<td>€$total</td>
				</tr>
				
				<tr>
					<td> status: ".$row["Status"]." </td>
					<td> bestel datum: <br> ".$row["Reg_date"]." </td>
				</tr>
			</table>
			
		</div>
		<table class='order'>
		<tr>
			<th>Producten</th>
			<th>Aantal</th>
			<th>Subtotal</th>
		</tr>
	";
	
}
?>