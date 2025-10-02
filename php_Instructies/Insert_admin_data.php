<?php

// check if you are logdin
if(!isset($_SESSION["User"]))
{
	header("location: index.php");
	exit();
}

// check if the you are an admin
if($_SESSION["admin"] != 1)
{	
	header("location: index.php");
	exit();
}

$Default = "admin.php?page=1&type=product&order=alphabetic";
$amount_onpage = 12;

// check if the link is corect
if(isset($_GET["type"]))
{
	// like product, user, order, statistics
	
	switch ($_GET["type"]) 
	{
		case "product":
			Admin_Product_Data($Default);
			$type = $_GET["type"];
			$amount_onpage = 11;
			break;
		case "user":
			Admin_User_Data($Default);
			$type = $_GET["type"];
			break;
		case "orders":
			Admin_Orders_Data($Default);
			$type = $_GET["type"];
			$amount_onpage = 4;
			break;
		case "statistics":
			$type = $_GET["type"];
			Admin_Statistics_Data($Default);
			$pageNum = null;
			$search = null;
			return;
		default:
			header("location: $Default");
			exit();
			
	}
}
else
{
	header("location: $Default");
	exit();
}

// get the amount of pages that are needet to display everything
$amount = Get_Amount_of_pages($conn, $type, $category, $search, $amount_onpage);

// check if the page in the link is corect
if(isset($_GET["page"]))
{
	$tesingInput = $_GET["page"];
	
	// it gives a null if it is not an int
	$int_value = ctype_digit($tesingInput) ? intval($tesingInput) : null;
	
	if ($int_value === null || $amount < $tesingInput || 0 >= $tesingInput)
	{
		header("location: $Default");
		exit();
	}
	else
	{
		$pageNum = $_GET["page"];
	}
}
else
{
	header("location: $Default");
	exit();
}

// the condisons that are needet to for the product page
function Admin_Product_Data($Default)
{
	
	// cheke if the category is in the link
	if(isset($_GET["category"]))
	{
		if($_GET["category"] == "Null")
		{
			$GLOBALS["category"] = Null;
		}
		else
		{
			$GLOBALS["category"] = $_GET["category"];
		}
	}
	else 
	{
		$GLOBALS["category"] = Null;
	}

	// cheke if the search is in the link
	if(isset($_GET["search"]))
	{
		$GLOBALS["search"] = $_GET["search"];
	}
	else 
	{
		$GLOBALS["search"] = Null;
	}


	// cheke if the order is in the link
	if(isset($_GET["order"]))
	{
		$tesingInput = $_GET["order"];
		
		
		switch ($tesingInput) 
		{
			case "alphabetic":
				$GLOBALS["order"] = $tesingInput;
				break;
			case "counter_alphabetic":
				$GLOBALS["order"] = $tesingInput;
				break;
			case "price_min":
				$GLOBALS["order"] = $tesingInput;
				break;
			case "price_max":
				$GLOBALS["order"] = $tesingInput;
				break;
			case "stock_min":
				$GLOBALS["order"] = $tesingInput;
				break;
			case "stock_max":
				$GLOBALS["order"] = $tesingInput;
				break;
			default:
				header("location: $Default");
				exit();
		}
		
	}
	else
	{
		header("location: $Default");
		exit();
	}
	
	
}

// the condisons that are needet to for the user page
function Admin_User_Data($Default)
{
	// cheke if the search is in the link
	if(isset($_GET["search"]))
	{
		$GLOBALS["search"] = $_GET["search"];
	}
	else 
	{
		$GLOBALS["search"] = Null;
	}
	
	$GLOBALS["category"] = null;

	// cheke if the order is in the link
	if(isset($_GET["order"]))
	{
		$tesingInput = $_GET["order"];
		
		
		switch ($tesingInput) 
		{
			case "alphabetic":
				$GLOBALS["order"] = $tesingInput;
				break;
			case "counter_alphabetic":
				$GLOBALS["order"] = $tesingInput;
				break;
			case "admin":
				$GLOBALS["order"] = $tesingInput;
				break;	
			default:
				header("location: $Default");
				exit();
		}
		
	}
	else
	{
		header("location: $Default");
		exit();
	}
}

// the condisons that are needet to for the orders page
function Admin_Orders_Data($Default)
{
	// cheke if the category is in the link
	if(!isset($_GET["category"]))
	{
		$GLOBALS["category"] = Null;
	}
	else
	{
		$tesingInput = $_GET["category"];
	
		switch ($tesingInput) 
		{
			case "Null":
				$GLOBALS["category"] = Null;
				break;
			case "":
				$GLOBALS["category"] = "";
				break;
			case "incomplete":
				$GLOBALS["category"] = $tesingInput;
				break;
			case "pending":
				$GLOBALS["category"] = $tesingInput;
				break;	
			case "send":
				$GLOBALS["category"] = $tesingInput;
				break;
			case "complete":
				$GLOBALS["category"] = $tesingInput;
				break;
			default:
				header("location: $Default");
				exit();
		}
	}
	
	// cheke if the order is in the link
	if(isset($_GET["order"]))
	{
		$tesingInput = $_GET["order"];
	
		switch ($tesingInput) 
		{
			case "order_number":
				$GLOBALS["order"] = $tesingInput;
				break;
			case "counter_order_number":
				$GLOBALS["order"] = $tesingInput;
				break;
			case "date":
				$GLOBALS["order"] = $tesingInput;
				break;	
			case "counter_date":
				$GLOBALS["order"] = $tesingInput;
				break;
			default:
				header("location: $Default");
				exit();
		}
	}
	else
	{
		header("location: $Default");
		exit();
	}
	
	$GLOBALS["search"] = Null;
	
}

// the condisons that are needet to for the statistics page
function Admin_Statistics_Data($Default)
{
	// cheke if the category is in the link
	if(!isset($_GET["category"]))
	{
		header("location: $Default");
		exit();
	}
	
	$tesingInput = $_GET["category"];
	
	switch ($tesingInput) 
	{
		case "user":
			$GLOBALS["category"] = $tesingInput;
			break;
		case "product":
			$GLOBALS["category"] = $tesingInput;
			break;
		default:
			header("location: $Default");
			exit();
	} 
	
	// cheke if the amount is in the link
	if(!isset($_GET["amount"]))
	{
		header("location: $Default");
		exit();
	}
	
	$tesingInput = $_GET["amount"];
	
	switch ($tesingInput) 
	{
		case "10":
			$GLOBALS["amount"] = $tesingInput;
			break;
		case "25":
			$GLOBALS["amount"] = $tesingInput;
			break;
		case "50":
			$GLOBALS["amount"] = $tesingInput;
			break;
		case "everything":
			$GLOBALS["amount"] = $tesingInput;
			break;
		default:
			header("location: $Default");
			exit();
	} 
	
	// cheke if the order is in the link
	if(!isset($_GET["order"]))
	{
		header("location: $Default");
		exit();
	}
	
	$tesingInput = $_GET["order"];
	
	switch ($tesingInput) 
	{
		case "high_to_low":
			$GLOBALS["order"] = $tesingInput;
			break;
		case "low_to_high":
			$GLOBALS["order"] = $tesingInput;
			break;
		default:
			header("location: $Default");
			exit();
	} 
}

// get the data that will be displayed on the page
function Get_Display_Admin_data($conn, $amount, $type, $category, $page, $search, $order)
{
	$query = "";
	
	$array_input_data = array();
	
	// get the start of the query that 
	switch ($type) 
	{
		case "product":
			$query = "
			SELECT product.Product_Name, product.Image_1, productdetail.Stock, productdetail.ProductDetailNum , productdetail.ProductNum
			FROM product
			INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum  ";
			break;
		case "user":
			$query = "
			SELECT * FROM user
			WHERE UserNum > 0 ";
			break;
		case "orders":
			$query = "
			SELECT `order`.OrderNum, `order`.Reg_date, `order`.`Status`, orderdetail.Amount, productdetail.ProductDetailNum, 
			productdetail.ProductNum, productdetail.Quantity, productdetail.Metric, productdetail.Stock, product.Product_Name
			FROM `order`
			INNER JOIN orderdetail ON `order`.OrderNum = orderdetail.OrderNum
			INNER JOIN productdetail ON orderdetail.ProductNum = productdetail.ProductDetailNum
			INNER JOIN product ON productdetail.ProductNum = product.ProductNum  ";
			break;
	}
	
	// add the category to the query
	if($category != null)
	{
		if($type == "product")
		{
			$query .= "AND product.Category =? ";
			array_push($array_input_data, $category);
		}
		else if($type == "orders")
		{
			$query .= "AND `order`.Status =? ";
			array_push($array_input_data, $category);
		}
		
	}
	
	// add the search to the query
	if($search != null)
	{
		$search = "%".$search."%";
		
		switch ($type) 
		{
			case "product":
				$query .= "AND product.Product_Name LIKE ? ";
				break;
			case "user":
				$query .= "AND (Nickname LIKE ? OR First_name LIKE ? OR Last_name LIKE ?) ";
				array_push($array_input_data, $search);
				array_push($array_input_data, $search);
				break;
		}
		
		
		array_push($array_input_data, $search);
	}
	
	// add the order to the query
	if($type == "product")
	{
		
		switch ($order) 
		{
			case "alphabetic":
				$query .= "ORDER BY product.Product_Name ASC;";
				break;
			case "counter_alphabetic":
				$query .= "ORDER BY product.Product_Name DESC;";
				break;
			case "price_min":
				$query .= "ORDER BY productdetail.Price ASC;";
				break;	
			case "price_max":
				$query .= "ORDER BY productdetail.Price DESC;";
				break;
			case "stock_min":
				$query .= "ORDER BY productdetail.Stock ASC;";
				break;	
			case "stock_max":
				$query .= "ORDER BY productdetail.Stock DESC;";
				break;
			default:
				$query .= "ORDER BY product.Product_Name ASC;";
		}
	}
	else if($type == "user")
	{
		switch ($order) 
		{
			case "alphabetic":
				$query .= "ORDER BY Nickname ASC;";
				break;
			case "counter_alphabetic":
				$query .= "ORDER BY Nickname DESC;";
				break;
			case "admin":
				$query .= "ORDER BY `user`.Admin DESC;";
				break;	
			default:
				$query .= "ORDER BY Nickname ASC;";
		}
	}
	else if($type == "orders")
	{
		switch ($order) 
		{
			case "order_number":
				$query .= "ORDER BY `order`.OrderNum ASC, ";
				break;
			case "counter_order_number":
				$query .= "ORDER BY `order`.OrderNum DESC, ";
				break;
			case "counter_date":
				$query .= "ORDER BY `order`.Reg_date ASC, ";
				break;
			case "date":
				$query .= "ORDER BY `order`.Reg_date DESC, ";
				break;
			default:
				$query .= "ORDER BY `order`.OrderNum ASC, ";
		}
		
		$query .= "orderdetail.OrderLineNum ASC;";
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
	
	// put the data in object if its an order
	if($type == "orders")
	{
		$temp_data = array();
		$num = $row[0]["OrderNum"];
		$order = new Order($row[0]["OrderNum"], $row[0]["Reg_date"], $row[0]["Status"]);
		
		for ($x = 0; $x < count($row); $x++)
		{
			if($num != $row[$x]["OrderNum"])
			{
				array_push($temp_data, $order);
				$order = new Order($row[$x]["OrderNum"], $row[$x]["Reg_date"], $row[$x]["Status"]);
				$num = $row[$x]["OrderNum"];
			}
			$order->add_product($row[$x]);
		}
		
		array_push($temp_data, $order);
		
		$row = $temp_data;
	}
	
	// get the corect data for the page
	$Amount_Of_Data = count($row) - 1;
	
	if($amount > $Amount_Of_Data + 1)
	{
		$amount = $Amount_Of_Data + 1;
		
		$numbers = range(0, $Amount_Of_Data); 
	}
	else
	{
		$numbers = range(($page - 1) * $amount, $Amount_Of_Data); 
		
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
	
	// put data on the screen
	Write_Display($row, $amount, $numbers, $type);
}

// get the data for statistics
function Get_Display_Statistics_data($conn, $category, $amount, $order)
{
	// get the start of the query
	switch ($category) 
	{
		case "product":
			$query = "
			SELECT product.Product_Name AS Name, count(DISTINCT `user`.UserNum) AS Divrent_types, COUNT(`order`.OrderNum) AS Per_Order ,
			SUM(orderdetail.Amount) AS Total_Amount, SUM(productdetail.Price * orderdetail.Amount) AS profit
			FROM product
			LEFT JOIN productdetail ON productdetail.ProductNum = product.ProductNum
			LEFT JOIN orderdetail ON orderdetail.ProductNum = productdetail.ProductDetailNum
			LEFT JOIN `order` ON `order`.OrderNum = orderdetail.OrderNum
			LEFT JOIN `user` ON `user`.UserNum = `order`.UserNum 
			WHERE NOT `order`.Status = 'Incomplete'
			OR `order`.Status IS Null
			GROUP BY product.ProductNum ";
			break;
		case "user":
			$query = "
			SELECT `user`.`Nickname` AS Name, COUNT(DISTINCT `order`.OrderNum) AS Per_Order, COUNT(orderdetail.OrderNum) AS Divrent_types, 
			SUM(orderdetail.Amount) AS Total_Amount, SUM(orderdetail.Amount * productdetail.Price) AS profit
			FROM product
			RIGHT JOIN productdetail ON productdetail.ProductNum = product.ProductNum
			RIGHT JOIN orderdetail ON orderdetail.ProductNum = productdetail.ProductDetailNum
			RIGHT JOIN `order` ON `order`.OrderNum = orderdetail.OrderNum
			RIGHT JOIN `user` ON `user`.UserNum = `order`.UserNum 
			WHERE NOT `order`.Status =  'Incomplete'
            OR `order`.Status IS Null
			GROUP BY `user`.UserNum ";
			break;
	}
	
	// add the order to the query
	if($order != null)
	{
		if($order == "high_to_low")
		{
			$query .= "ORDER BY profit DESC";
		}
		else if($order == "low_to_high")
		{
			$query .= "ORDER BY profit ASC";
		}
		
	}
	
	// add the amount to the query
	if($amount != null)
	{
		switch ($amount)
		{	case "10":
				$query .= " LIMIT 10 ";
				break;
			case "25":
				$query .= " LIMIT 25 ";
				break;	
			case "50":
				$query .= " LIMIT 50 ";
				break;
		}
	}
	
	// execute the query
	try 
	{
		$stmt = $conn->prepare($query);
		
		$stmt->execute();
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	// put the statistic data on the screen
	Write_Statistics_Display($row);
}

// get the amount of pages that are needt
function Get_Amount_of_pages($conn, $type, $category, $search, $amount)
{
	
	$query = "";
	
	$array_input_data = array();
	
	// get the start of the query
	switch ($type) 
	{
		case "product":
			$query = "
			SELECT product.Product_Name FROM product 
			INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum ";
			break;
		case "user":
			$query = "
			SELECT UserNum FROM user
			WHERE UserNum > 0 ";
			break;
		case "orders":
			$query = "
			SELECT `order`.OrderNum, count(`order`.OrderNum) AS amount
			FROM `order`
			INNER JOIN orderdetail ON `order`.OrderNum = orderdetail.OrderNum
			INNER JOIN productdetail ON orderdetail.ProductNum = productdetail.ProductDetailNum
			INNER JOIN product ON productdetail.ProductNum = product.ProductNum ";
			break;	
	}

	// add the category to the query
	if($category != null)
	{
		if($type == "product")
		{
			$query .= "AND product.Category =? ";
			array_push($array_input_data, $category);
		}
		else if($type == "orders")
		{
			$query .= "AND `order`.Status =? ";
			array_push($array_input_data, $category);
		}
	}
	
	// add the search to the query
	if($search != null)
	{
		$search = "%".$search."%";
		
		switch ($type) 
		{
			case "product":
				$query .= "AND product.Product_Name LIKE ? ";
				break;
			case "user":
				$query .= "AND (Nickname LIKE ? OR First_name LIKE ? OR Last_name LIKE ?) ";
				array_push($array_input_data, $search);
				array_push($array_input_data, $search);
				break;
		}
		
		
		array_push($array_input_data, $search);
	}
	
	// add the group by to the query
	if($type == "orders")
	{
		$query .= " GROUP BY `order`.OrderNum ";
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
	
	
	// calculate the amount of pages that are necessary 
	$result = ceil((count($row) - 1) / $amount);
	
	if($result == 0)
	{
		$result = 1;
	}
	
	return $result;
}


// put the data on the page
function Write_Display($row, $amount, $numbers, $type) 
{
	if((count($row) <= 0))
	{
		echo "
		<div class='col-2'>
		<h1> Niks gevonden </h1>
		</div>";
		return;
	}
	
	switch ($type) 
	{
		// put product data on the page
		case "product":
			
			$link = "admin.php?page=".@$_GET["page"]."&type=product&order=".@$_GET["order"]."&category=".@$_GET["category"]."&search=".@$_GET["search"];
			
			echo "
			<div class='col-4'>	
			<img src='images/plus-circle-grey.jpg'>
			<h4>maak een niew product </h4>
			<form action='php_Instructies/product_creation.php' method='post'>
			groote 
			<select name='size' style='width: 90px;'> 
				<option value='small'> 
					klein
				</option> 
				<option value='large'> 
					groot 
				</option> 
			</select> 
			<button type='submit' name='submit' class='btn'>niew product toevoegen</button>
			</form>
			
			</div>";
		
			for ($x = 0; $x <= $amount - 1; $x++) 
			{
				echo "<div class='col-4'>
				
				<form action='php_Instructies/remove_product.php' method='post' onsubmit='return Confirm_Remove(this)' style='text-align: right;'>
				<button type='submit' name='submit' class='btn delete_button'>X</button>
				<input type='hidden' name='Productnr' value='".$row[$numbers[$x]]["ProductNum"]."' />
				<input type='hidden' name='Name' value='".$row[$numbers[$x]]["Product_Name"]."' />
				<input type='hidden' name='link' value='".$link."'>
				</form>
				
				<a href='productsdetails.php?Product=".$row[$numbers[$x]]["Product_Name"]."'>
				<img src='".$row[$numbers[$x]]["Image_1"]."'>
				</a>
				<h4>".$row[$numbers[$x]]["Product_Name"]."  <br>
				id: ".$row[$numbers[$x]]["ProductNum"]." <br>
				detail id:  ".$row[$numbers[$x]]["ProductDetailNum"]."</h4>
				<form action='php_Instructies/update_stock.php' method='post'>
				stock <input type='number' name='Stock' value='".$row[$numbers[$x]]["Stock"]."' min='0' required>
				<input type='hidden' name='Productnr' value='".$row[$numbers[$x]]["ProductDetailNum"]."' />
				<input type='hidden' name='link' value='".$link."'>
				<button type='submit' name='submit' class='btn'>Voorraad bijwerken</button>
				</form>
				
				</div>";
			}
			break;
		// put product user on the page
		case "user":
			
			$link = "admin.php?page=".@$_GET["page"]."&type=user&order=".@$_GET["order"]."&search=".@$_GET["search"];
		
			for ($x = 0; $x <= $amount - 1; $x++) 
			{
				if($row[$numbers[$x]]["Admin"] == 1)
				{ 
					$output = "is admin" ;
				} 
				else 
				{ 
					$output = "is not admin" ;
				}
				
				echo "<div class='col-4'>
				
				<form action='php_Instructies/remove_user.php' method='post' onsubmit='return Confirm_Remove(this)' style='text-align: right;'>
				<button type='submit' name='submit' class='btn delete_button'>X</button>
				<input type='hidden' name='UserNum' value='".$row[$numbers[$x]]["UserNum"]."' />
				<input type='hidden' name='Name' value='".$row[$numbers[$x]]["First_name"]." ".$row[$numbers[$x]]["Last_name"]."' />
				</form>
				
				<a href='account.php?user=".$row[$numbers[$x]]["Nickname"]."'>
				user: ".$row[$numbers[$x]]["Nickname"]."
				<h4>
				naam: ".$row[$numbers[$x]]["First_name"]." ".$row[$numbers[$x]]["Last_name"]."<br>
				e-mail: ".$row[$numbers[$x]]["Email"]." <br>
				".$row[$numbers[$x]]["Address"]." <br>
				".$row[$numbers[$x]]["Residence"]."<br>
				".$row[$numbers[$x]]["PostalCode"]." <br>
				" .$output."
				</a>
				</h4>
				</div>";
			}
			break;
		// put orders user on the page
		case "orders":
			
			$link = "admin.php?page=".@$_GET["page"]."&type=orders&category=".@$_GET["category"]."&order=".@$_GET["order"];
			
			for ($x = 0; $x <= $amount - 1; $x++)
			{
				$row[$numbers[$x]]->Write_Order($link);
			}
			break;	
	}

}

// put Statistic user on the page
function Write_Statistics_Display($row)
{
	// values for the grath
	$xValues = ""; 
	$yValues1 = "";  
	$yValues2 = "";  
	$yValues3 = "";  
	$yValues4 = ""; 
	
	// add data to the values
	for($x = 0; $x < 10; $x++)
	{
		if(!isset($row[$x]["Divrent_types"]))
		{
			break;
		}
		
		$xValues .= "'". $row[$x]["Name"] . "',";
		$yValues1 .= $row[$x]["Divrent_types"] . ",";
		$yValues2 .= $row[$x]["Per_Order"] . ",";
		$yValues3 .= $row[$x]["Total_Amount"] . ",";
		$yValues4 .= $row[$x]["profit"] . ",";
		
	}
	
	$xValues = substr($xValues ,0, strlen($xValues) - 1);
	$yValues1 = substr($yValues1 ,0, strlen($yValues1) - 1);
	$yValues2 = substr($yValues2 ,0, strlen($yValues2) - 1);
	$yValues3 = substr($yValues3 ,0, strlen($yValues3) - 1);
	$yValues4 = substr($yValues4 ,0, strlen($yValues4) - 1);
	
	// put the grath on the page
	echo "
	</div>
	<div class='small-container cart-page'>
		<table>
			
			<tr style=' border: 1px solid black;'>
				<td colspan='2'><canvas id='myChart' style='width:100%;'></canvas></td>
			</tr>
			
			<tr>
				<td><button onclick='Change_graph()' class='btn'>go</button></td>
				<td></td>
			</tr>
		</table>
		<table class='order'>
			<tr>
				<th>naam</th>
				<th>verschilde type</th>
				<th>orders</th>
				<th>hoeveelhijt</th>
				<th>profit</th>
			</tr>
			
	";
	
	// put the data on the page
	for($x = 0; $x < count($row); $x++)
	{
		if($row[$x]["Total_Amount"] == Null)
		{
			$num1 = "0";
			$num2 = "0";
		}
		else
		{
			$num1 = $row[$x]["Total_Amount"];
			$num2 = $row[$x]["profit"];
		}
		
		
		echo "
		<tr>
			<td>".$row[$x]["Name"]."</td>
			<td>".$row[$x]["Divrent_types"]."</td>
			<td>".$row[$x]["Per_Order"]."</td>
			<td>".$num1."</td>
			<td>".$num2."</td>
		</tr>
		";
		
	}
	
	// put the javascript on the page
	echo "
	</table>
	</div>
	<script>
	var xValues = [". $xValues ."];
	var yValues1 = [". $yValues1 ."];
	var yValues2 = [". $yValues2 ."];
	var yValues3 = [". $yValues3 ."];
	var yValues4 = [". $yValues4 ."];
	
	var barColors = 'red';
	
	var mode = 1;
	
	var grath = new Chart('myChart', 
	{
		type: 'bar',

		data: 
		{
			labels: xValues,
			datasets: [{ backgroundColor: barColors, data: yValues4}]
		},

		options: 
		{
			legend: {display: false},
			scales: {yAxes: [{ticks: { beginAtZero: true } }] },
			title: { display: true, text: 'Total profit' }
		 }
	});



	function Change_graph()
	{

		if(mode == 1)
		{

			grath.data.datasets = [{ backgroundColor: barColors, data: yValues1}];
			grath.options.title.text = 'Sold to different people' ;
			
			mode = 2;
		}
		else if(mode == 2)
		{

			grath.data.datasets = [{ backgroundColor: barColors, data: yValues2}];
			grath.options.title.text = 'In different orders' ;

			mode = 3;
		}
		else if(mode == 3)
		{

			grath.data.datasets = [{ backgroundColor: barColors, data: yValues3}];
			grath.options.title.text =  'Total sold'  ;
			
			mode = 4;
		}
		else if(mode == 4)
		{

			grath.data.datasets = [{ backgroundColor: barColors, data: yValues4}];
			grath.options.title.text =  'Total profit'  ;	

			mode = 1;
		}


		grath.update();
	}


	</script>";
}

// make the nexst page buttons functional
function page_buttons($type, $category, $pageNum, $amount, $search, $order)
{
	
	if($type == "statistics")
	{
		return;
	}
	
	echo "<div class='page-btn'>";
	
	if($pageNum <= $amount && $pageNum != 1)
	{
		$url = "admin.php?page=". ($pageNum - 1) ."&type=". $type ."&order=". $order;
		
		if($search != Null)
		{
			$url .= "&search=".$search;
		}
		
		if($category != Null)
		{
			$url .= "&category=".$category;
		}
		
		echo "<a href='".$url."'><span> &#8592; </span></a>";
	} 
	
	for ($x = 1; $x <= $amount; $x++)
	{
		if($pageNum == $x)
		{
			echo "<span class='curpage-btn'>$x</span>";
		}
		else
		{
			$url = "admin.php?page=$x&type=". $type ."&order=". $order;
		
			if($search != Null)
			{
				$url .= "&search=".$search;
			}
			
			if($category != Null)
			{
				$url .= "&category=".$category;
			}
		
			echo "<a href='".$url."'><span>$x</span></a>";
		}
		
	}
	
	if($pageNum  != $amount)
	{
		$url = "admin.php?page=". ($pageNum + 1) ."&type=". $type ."&order=". $order;
		
		if($search != Null)
		{
			$url .= "&search=".$search;
		}
		
		if($category != Null)
		{
			$url .= "&category=".$category;
		}
		
		echo "<a href='".$url."'><span> &#8594; </span></a>";
	} 
	echo"</div>";
	
}

?>