<?php

if(isset($_GET["Product"]))
{
	// get the product name
	$product = $_GET["Product"];
	
	// is the user an admin
	if(isset($_SESSION["User"]))
	{
		$is_admin = $_SESSION["User"]->Admin == 1;
	}
	else
	{
		$is_admin = false;
	}
	
	// get the data for an product
	$row = User_or_admin_amount($conn, $product, $is_admin);
	
	// check if its at least one result
	if (count($row) >= 1)
	{
		$arrange = "category_random";
		$category = $row[0]["Category"];
		$no_Show = $row[0]["ProductNum"];
		$display_name = $row[0]["Product_Name"];
	}
	else 
	{
		$arrange = "random";
		$category = Null;
		$no_Show = Null;
		$display_name = "no page";
	}
	
	// check if its a large or small product
	if(count($row) == 3)
	{
		$product_size = "large";
	}
	else if(count($row) == 1)
	{
		$product_size = "small";
	}
	else
	{
		$product_size = Null;
	}
	
	
}
else
{
	$arrange = "random";
	$category = Null;
	$no_Show = Null;
	$product_size = Null;
	$row = Null;
	$display_name = "no page";
}

// get the data for an product if the user is an admin show him not available products
function User_or_admin_amount($conn, $product, $admin)
{	
	$query = "
	SELECT * FROM product
	INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum
	WHERE product.Product_Name =? ";
	
	if(!$admin) // check if user is not an admin
	{
		$query .= "AND product.Active = 1";
	}
	
	try 
	{
		$stmt = $conn->prepare($query);
		
		$stmt->execute(array($product));
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
	
	return $row;
}

// Write the info of the producht on the page admin gets its page to change the producht
function Write_Product_info($row , $display_name, $product_size, $admin)
{
	if($display_name == "no page")
	{
		echo "
		<div class='col-2'>
			<h1> No product found </h1>
		</div>";
		
		return;
	}
	
	if($admin)
	{
		if($row[0]["Active"] == 1)
		{
			$active = 1;
			$active_name = "aan";
		}
		else if ($row[0]["Active"] == 0)
		{
			$active = 1;
			$active_name = "uit";
		}
		
		// admin and an producht with one productdetails
		if($product_size == "small")
		{
			
			echo"
				<div class='col-2'>
					<img src='".$row[0]["Image_1"]."' width='100%' id='ProductImg'>
					
					<div class='small-img-row'>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_1"]."' width= '100%' class='small-img' height='75'>
						</div>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_2"]."' width= '100%' class='small-img' height='75'>
						</div>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_3"]."' width= '100%' class='small-img' height='75'>
						</div>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_4"]."' width= '100%' class='small-img' height='75'>
						</div>
					</div>
					
					
					<h4>
						<form action='php_Instructies/upload_images.php' method='post' enctype='multipart/form-data'> 
						plaatje 1 <input type='file' name='Image1' class='Image-input' style='width: 170px; height: 35px;'><br>
						plaatje 2 <input type='file' name='Image2' class='Image-input' style='width: 170px; height: 35px;'><br>
						plaatje 3 <input type='file' name='Image3' class='Image-input' style='width: 170px; height: 35px;'><br>
						plaatje 4 <input type='file' name='Image4' class='Image-input' style='width: 170px; height: 35px;'><br>
						<input type='hidden' name='Productnr' value='".$row[0]["ProductDetailNum"]."' />
						<input type='hidden' name='Product_Name' value='".$row[0]["Product_Name"]."' />
						<button type='submit' name='submit' class='btn'>plaatje verandren</button>
						</form>
					</h4>
					
				</div>
				
					<div class='col-2'>
					<form action='php_Instructies/update_product.php' method='post'> 
					<h4>naam <input type='text' name='Product_Name' id='Product_Name' value='".$row[0]["Product_Name"]."' onkeypress='Change_input_size(this)' required></h4>
					<input type='hidden' name='Old_Product_Name' value='".$row[0]["Product_Name"]."' />
					<h4>Categorie  
						<select name='Category' style='width: 130px;'>
							<option value='" . $row[0]["Category"]. "'>" . $row[0]["Category"]. "</option>
							<option value='Milk'>Milk</option>
							<option value='Cheese'>Cheese</option>
							<option value='Yoghurt'>Yoghurt</option>
							<option value='Honey'>Honey</option>
							<option value='Egg'>Egg</option>
							<option value='Miscellaneous'>Miscellaneous</option>
						</select>
					</h4>
					<h4>prijs € <input type='number' name='Price' value='".$row[0]["Price"]."' step='any' required> </h4>
					<h4>Voorraad <input type='number' name='Stock' value='". $row[0]["Stock"]."'  min='0' required> </h4>
					<h4>hoeveelhijd <input type='number' name='Quantity' value='".$row[0]["Quantity"] . "'  min='1' required> <br> Metriek
						<select name='Metric'> 
							<option value='" . $row[0]["Metric"]. "'> " . $row[0]["Metric"]." </option> 
							<option value='Liter'> Liter </option> 
							<option value='KG'> KG </option> 
							<option value='GR'> GR </option> 
							<option value='ST'> ST </option> 
						</select>
					</h4>
					<h4> product activiteit
						<select name='Active'> 
							<option value='". $active ."'>". $active_name ." </option> 
							<option value='1'> aan </option> 
							<option value='0'> uit </option>
						</select>
					</h4>
					
					<button type='submit' name='submit' class='btn'>Product bijwerken</button>
					<input type='hidden' name='Productnr' value='".$row[0]["ProductDetailNum"]."' />
					
					<p id='message' class='message' ></p>
					<h3> Product Details <i class='fa fa-indent'></i></h3>
					<br>
					<textarea name='Description'rows='10' cols='50'>".$row[0]["Description"]."</textarea>
					
					</form>
				</div>
			</div>
			
			<script>
				
				var IDName = document.getElementById('Product_Name');
				
				IDName.style.width = ((IDName.value.length + 2) * 10) + 'px';
				
				function Change_input_size(index)
				{
					index.style.width = ((index.value.length + 2) * 10) + 'px';
				}
			</script>
			";
		}
		// admin and an producht with three productdetails
		else if ($product_size = "large")
		{
			
			echo"
				<div class='col-2'>
					<img src='".$row[0]["Image_1"]."' width='100%' id='ProductImg'>
					
					<div class='small-img-row'>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_1"]."' width= '100%' class='small-img' height='75'>
						</div>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_2"]."' width= '100%' class='small-img' height='75'>
						</div>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_3"]."' width= '100%' class='small-img' height='75'>
						</div>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_4"]."' width= '100%' class='small-img' height='75'>
						</div>
					</div>
					
					
					<h4>
						<form action='php_Instructies/upload_images.php' method='post' enctype='multipart/form-data'> 
						plaatje 1 <input type='file' name='Image1' class='Image-input' style='width: 170px; height: 35px;'><br>
						plaatje 2 <input type='file' name='Image2' class='Image-input' style='width: 170px; height: 35px;'><br>
						plaatje 3 <input type='file' name='Image3' class='Image-input' style='width: 170px; height: 35px;'><br>
						plaatje 4 <input type='file' name='Image4' class='Image-input' style='width: 170px; height: 35px;'><br>
						<input type='hidden' name='Productnr' value='".$row[0]["ProductDetailNum"]."' />
						<input type='hidden' name='Product_Name' value='".$row[0]["Product_Name"]."' />
						<button type='submit' name='submit' class='btn'>plaatje verandren</button>
						</form>
					</h4>
					
				</div>
				
					<div class='col-2'>
					<form action='php_Instructies/update_product.php' method='post'> 
					<h4>naam <input type='text' name='Product_Name' id='Product_Name' value='".$row[0]["Product_Name"]."' onkeypress='Change_input_size(this)' required></h4>
					<input type='hidden' name='Old_Product_Name' value='".$row[0]["Product_Name"]."' />
					<h4>Categorie  
						<select name='Category' style='width: 130px;'>
							<option value='" . $row[0]["Category"]. "'>" . $row[0]["Category"]. "</option>
							<option value='Milk'>Milk</option>
							<option value='Cheese'>Cheese</option>
							<option value='Yoghurt'>Yoghurt</option>
							<option value='Honey'>Honey</option>
							<option value='Egg'>Egg</option>
							<option value='Miscellaneous'>Miscellaneous</option>
						</select>
					</h4>
					<h4>Opties
						<select name='Productnr' onchange='Change_values(this)'>
							<option value='".$row[0]["ProductDetailNum"]."'> 1 </option>
							<option value='".$row[1]["ProductDetailNum"]."'> 2 </option>
							<option value='".$row[2]["ProductDetailNum"]."'> 3 </option>
						</select>
					</h4>
					<h4>prijs € <input type='number' id='Price' name='Price' value='".$row[0]["Price"]."' step='any' required></h4>
					<h4>Voorraad <input type='number' id='Stock' name='Stock' value='". $row[0]["Stock"]."'  min='0' required> </h4>
					<h4>hoeveelhijd <input type='number' id='Quantity' name='Quantity' value='".$row[0]["Quantity"] . "'  min='1' required> <br> Metriek
						<select name='Metric'> 
							<option value='" . $row[0]["Metric"]. "'> " . $row[0]["Metric"]." </option> 
							<option value='Liter'> Liter </option> 
							<option value='KG'> KG </option> 
							<option value='GR'> GR </option> 
							<option value='ST'> ST </option> 
						</select>
					</h4>
					<h4> product activiteit
						<select name='Active'> 
							<option value='". $active ."'>". $active_name ." </option> 
							<option value='1'> aan </option> 
							<option value='0'> uit </option>
						</select>
					</h4>
					
					<button type='submit' name='submit' class='btn'>Product bijwerken</button>
					
					<p id='message' class='message' ></p>
					<h3> Product Details <i class='fa fa-indent'></i></h3>
					<br>
					<textarea name='Description'rows='10' cols='50'>".$row[0]["Description"]."</textarea>
					
					</form>
				</div>
			</div>
			
			<script>
				
				
			</script>
			";
		}
	}
	else
	{
		// an producht with one productdetails
		if($product_size == "small")
		{
			echo " 
			<div class='col-2'>
					<img src='".$row[0]["Image_1"]."' width='100%' id='ProductImg'>
					
					<div class='small-img-row'>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_1"]."' width= '100%' class='small-img' height='75'>
						</div>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_2"]."' width= '100%' class='small-img' height='75'>
						</div>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_3"]."' width= '100%' class='small-img' height='75'>
						</div>
						<div class='small-img-col'>
							<img src='".$row[0]["Image_4"]."' width= '100%' class='small-img' height='75'>
						</div>
					</div>
				</div>
				<div class='col-2'>
				
					<h1> ".$row[0]["Product_Name"]." </h1>
					<h4>€ ".$row[0]["Price"]."</h4>
					<h4> Voorraad ". $row[0]["Stock"]." </h4>
					<h4> ".$row[0]["Quantity"] . " " . $row[0]["Metric"]." </h4>
					
					<form action='php_Instructies/registering_order.php' method='post'>
					<input onchange='more_then_max(this)' id='order_amount' type='number' name='Hoeveelheid' value='1' min='1' max='99'></input>
					<button type='submit' name='submit' class='btn'>Toevoegen aan winkelmand</button>
					<input type='hidden' name='Productnr' value='".$row[0]["ProductDetailNum"]."' />
					<input type='hidden' name='ProductName' value='".$row[0]["Product_Name"]."' />
					</form>
					<p id='message' class='message' ></p>
					<h3> Product Details <i class='fa fa-indent'></i></h3>
					<br>
					<p>".$row[0]["Description"]."
					</p>
				</div>
			</div>
			";
		}
		// an producht with three productdetails
		else if ($product_size = "large")
		{ 
			echo"
			<div class='col-2'>
				<img src='".$row[0]["Image_1"]."' width='100%' id='ProductImg'>
				
				<div class='small-img-row'>
					<div class='small-img-col'>
						<img src='".$row[0]["Image_1"]."' width= '100%' class='small-img' height='75'>
					</div>
					<div class='small-img-col'>
						<img src='".$row[0]["Image_2"]."' width= '100%' class='small-img' height='75'>
					</div>
					<div class='small-img-col'>
						<img src='".$row[0]["Image_3"]."' width= '100%' class='small-img' height='75'>
					</div>
					<div class='small-img-col'>
						<img src='".$row[0]["Image_4"]."' width= '100%' class='small-img' height='75'>
					</div>
				</div>
			</div>
			<div class='col-2'>
				<h1 onclick='Change_price(2)'> ".$row[0]["Product_Name"]." </h1>
				<h4 id='price'> €".$row[0]["Price"]." </h4>
				<h4 id='stock'> Voorraad ". $row[0]["Stock"]." </h4> 
				<form action='php_Instructies/registering_order.php' method='post'>
				
				<select name='Productnr' onchange='Change_values(this)'>
					<option value='".$row[0]["ProductDetailNum"]."'>
						".$row[0]["Quantity"]." ". $row[0]["Metric"]. "
					</option>
					<option value='".$row[1]["ProductDetailNum"]."'>
						".$row[1]["Quantity"]." ". $row[1]["Metric"]. "
					</option>
					<option value='".$row[2]["ProductDetailNum"]."'>
						".$row[2]["Quantity"]." ". $row[2]["Metric"]. "
					</option>
				</select> <br>
				<input onchange='more_then_max()' id='order_amount' type='number' name='Hoeveelheid' value='1' min='1' max='99'></input>
				<button type='submit' name='submit' class='btn'>Toevoegen aan winkelmand</button>
				<input type='hidden' name='ProductName' value='".$row[0]["Product_Name"]."'></input>
				</form>
				<p id='message' class='message'></p>
				<h3> Product Details <i class='fa fa-indent'></i></h3>
				<br>
				<p>".$row[0]["Description"]."</p>
			  </form> 
			</div>
		</div>
		";
		}
	}
	
}

// add script to the appropriate situation 
function Add_Script($product_size, $row, $is_admin)
{
	// get the error
	if(isset($_GET["order_error"]))
	{
		$error = $_GET["order_error"];
	}
	else
	{
		$error = "";
	}
	
	if($product_size == "small")
	{
		// admin and an producht with one productdetails
		if($is_admin)
		{
			$java_code = "
			<script>
			
				var IDName = document.getElementById('Product_Name');
				
				IDName.style.width = ((IDName.value.length + 2) * 10) + 'px';
				
				function Change_input_size(index)
				{
					index.style.width = ((index.value.length + 2) * 10) + 'px';
				}
				
			</script>";
			
		}
		// an producht with one productdetails
		else
		{
			$java_code = "
			<script>
			
				// kida onload
				if(".$row[0]["Stock"]." == 0)
				{
					document.getElementById('message').innerHTML= 'dit product is niet op vooraat hierdoor kan het langer duren om dit product te krijgen als je het besteld';;
				}
				
				function error_check()
				{
					var error = '". $error ."';
				
					if(error == 'no_error')
					{
						alert('".$row[0]["Product_Name"]." is toegevoecht aan je winkelwagen');
					}
				}
				
				
				// give a message if ther more ordert that ther is stock
				function more_then_max(index)
				{
					var value = index.value;
					document.getElementById('order_amount').innerHTML=value;
					
					if(0 >= ".$row[0]["Stock"].")
					{
						document.getElementById('message').innerHTML= 'dit product is niet in op vooraat hierdoor kan het langer duren om dit product te krijgen als je het besteld';
					}
					else if(value > ".$row[0]["Stock"].")
					{
						document.getElementById('message').innerHTML= 'de hoeveelhijdt dat je probeert te betellen is meer dan onze vooraat, hierdoor kan het langer duren om produchten te krijgen';
					}
					else
					{
						document.getElementById('message').innerHTML= '';
					}
					
					document.getElementById('order_amount').value
				}
				
				
			</script>";
		}
		
		echo $java_code;
	}
	else if ($product_size == "large")
	{
		// admin and an producht with three productdetails
		if($is_admin)
		{
			$java_code = "
			<script>
				
				// change values dependen on the select product
				function Change_values(index)
				{
					var value = index.value;
					
					if(value == ".$row[0]["ProductDetailNum"].")
					{ 
						document.getElementById('Price').value='".$row[0]["Price"]."';
						document.getElementById('Stock').value='".$row[0]["Stock"]."';
						document.getElementById('Quantity').value='".$row[0]["Quantity"]."';
						
					}
					else if(value == ".$row[1]["ProductDetailNum"].")
					{
						document.getElementById('Price').value='".$row[1]["Price"]."';
						document.getElementById('Stock').value='".$row[1]["Stock"]."';
						document.getElementById('Quantity').value='".$row[1]["Quantity"]."';
					}
					else if(value == ".$row[2]["ProductDetailNum"].")
					{
						document.getElementById('Price').value='".$row[2]["Price"]."';
						document.getElementById('Stock').value='".$row[2]["Stock"]."';
						document.getElementById('Quantity').value='".$row[2]["Quantity"]."';
					}
					
				}
				
				var IDName = document.getElementById('Product_Name');
			
				IDName.style.width = ((IDName.value.length + 2) * 10) + 'px';
				
				function Change_input_size(index)
				{
					index.style.width = ((index.value.length + 2) * 10) + 'px';
				}
			
			</script>";
		}
		// an producht with three productdetails
		else
		{
			$java_code = "
			<script>
				
				function error_check()
				{
					var error = '". $error ."';
				
					if(error == 'no_error')
					{
						alert('".$row[0]["Product_Name"]." is toegevoecht aan je winkelwagen');
					}
				}
				
				var cur_product = ".$row[0]["ProductDetailNum"].";
				
				// kida onload
				if(".$row[0]["Stock"]." == 0)
				{
					document.getElementById('message').innerHTML= 'dit product is niet op vooraat hierdoor kan het langer duren om dit product te krijgen als je het besteld';;
				}
				
				// change values dependen on the select product
				function Change_values(index)
				{
					var value = index.value;
					document.getElementById('price').innerHTML=value;
					
					if(value == ".$row[0]["ProductDetailNum"].")
					{ 
						document.getElementById('price').innerHTML='€".$row[0]["Price"]."';
						document.getElementById('stock').innerHTML='Voorraad ".$row[0]["Stock"]."';
						cur_product = ".$row[0]["ProductDetailNum"].";
					}
					else if(value == ".$row[1]["ProductDetailNum"].")
					{
						document.getElementById('price').innerHTML='€".$row[1]["Price"]."';
						document.getElementById('stock').innerHTML='Voorraad ".$row[1]["Stock"]."';
						cur_product = ".$row[1]["ProductDetailNum"].";
					}
					else if(value == ".$row[2]["ProductDetailNum"].")
					{
						document.getElementById('price').innerHTML='€".$row[2]["Price"]."';
						document.getElementById('stock').innerHTML='Voorraad ".$row[2]["Stock"]."';
						cur_product = ".$row[2]["ProductDetailNum"].";
					}
					
					more_then_max();
				}
				
				// give a message if ther more ordert that ther is stock
				function more_then_max()
				{
					var value = document.getElementById('order_amount').value;
					
					var max_order = 0;
					
					if(cur_product == ".$row[0]["ProductDetailNum"].")
					{ 
						max_order = ".$row[0]["Stock"].";
					}
					else if(cur_product == ".$row[1]["ProductDetailNum"].")
					{
						max_order = ".$row[1]["Stock"].";
					}
					else if(cur_product == ".$row[2]["ProductDetailNum"].")
					{
						max_order = ".$row[2]["Stock"].";
					}
					
					if(0 >= max_order)
					{
						document.getElementById('message').innerHTML= 'dit product is niet op vooraat hierdoor kan het langer duren om dit product te krijgen als je het besteld';
					}
					else if(value > max_order)
					{
						document.getElementById('message').innerHTML= 'de hoeveelhijdt dat je probeert te betellen is meer dan onze vooraat, hierdoor kan het langer duren om produchten te krijgen';
					}
					else
					{
						document.getElementById('message').innerHTML= '';
					}
					
					document.getElementById('order_amount').value
				}
				
			</script>";
		}
		
		
		echo $java_code;
	}
}

?>