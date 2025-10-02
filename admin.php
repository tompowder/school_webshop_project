<!DOCTYPE html>
<html>
	<?php 
		include_once "php_Instructies/objects_classes.php";
		session_start(); 
		include_once "php_Instructies/database_connection.php";
		include_once "php_Instructies/Insert_admin_data.php";
	?>
	<head>
        <meta cahrset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>admin | Milky</title>
		<script src='https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js'></script>
        <link rel="stylesheet" href="styleProductDetail.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
 <!---https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.1/css/fontawesome.min.css-->       
<body onload="Change_Search('<?php echo $_GET["type"] ?>')">	
	<?php include_once "header.php"; ?>
 <!--Text-->
 
    <div class="small-container">
		<div class="row row-2">
			<h2>type</h2>
			
			<select name='type' onchange="Change_Search(this)">
				<option value='<?php echo $_GET["type"] ?>'>
					<?php echo $_GET["type"] ?>
				</option>
				<option value='product'>
					product
				</option>
				<option value='user'>
					user
				</option>
				<option value='orders'>
					orders
				</option>
				<option value='statistics'>
					statistics
				</option>
			</select>
			
			<h2 id='extra_info' ></h2>
			
			<form action='' method='get' id='search_options'>
			</form>
        </div>

        <div class="row">
			<?php 
			if($type == "statistics")
			{
				Get_Display_Statistics_data($conn, $category, $amount, $order);
			}
			else 
			{
				Get_Display_Admin_data($conn, $amount_onpage, $type, $category, $pageNum, $search, $order); 
			}
			?>
		</div>
		
		<?php page_buttons($type, $category, $pageNum, $amount, $search, $order); ?>
		
	</div>
</body>

<script>
	
	function Confirm_Remove(form) 
	{
		var formData = new FormData(form);
		
		return confirm('weet je zeker dat je "'+ formData.get("Name") +'" wilt verwijdren? ' );
	}
	
	function Confirm_Send(form)
	{
		var formData = new FormData(form);
		
		
		if(formData.get("Status") == "send")
		{
			return confirm('als je deze order op "send" zet dan worden de voorraad van deze produten verlaagd')
		}
	}
	
	function Change_Search(index)
	{
		document.getElementById('extra_info').innerHTML = "test";
		
		if (typeof index === 'string') 
		{
			var value = index;
		}
		else 
		{
			var value = index.value;
		}
		
		var search = document.getElementById('search_options');
		var info = document.getElementById('extra_info'); 
		switch(value) 
		{
			case "product":
				search.innerHTML = "\
				<input type='hidden' name='page' value='1'></input> \
				<input type='hidden' name='type' value='product'></input> \
				<select name='order'> \
					<option value='alphabetic'> \
						alphabetic \
					</option> \
					<option value='counter_alphabetic'> \
						tegen alphabetic \
					</option> \
					<option value='price_min'> \
						prijs min \
					</option> \
					<option value='price_max'> \
						prijs max \
					</option> \
					<option value='stock_min'> \
						stock min \
					</option> \
					<option value='stock_max'> \
						stock max \
					</option> \
				</select> \
				<select name='category' placeholder='categorie'> \
					<option value='Null'> \
						categorie \
					</option> \
					<option value='Milk'> \
						melk \
					</option> \
					<option value='Cheese'> \
						kaas \
					</option> \
					<option value='Yoghurt'> \
						Yoghurt \
					</option> \
					<option value='Honey'> \
						honing \
					</option> \
					<option value='Egg'> \
						eiren \
					</option> \
					<option value='Miscellaneous'> \
						rest \
					</option> \
				</select> \
				<input type='text' name='search' value='' placeholder='zoeken'> </input> \
				<button type='submit' class='btn'>ga</button>";
				
				info.innerHTML= "Producten";
				break;
			case "user":
				search.innerHTML= "\
				<input type='hidden' name='page' value='1'></input> \
				<input type='hidden' name='type' value='user'></input> \
				<select name='order'> \
					<option value='alphabetic'> \
						alphabetic \
					</option> \
					<option value='counter_alphabetic'> \
						tegen alphabetic \
					</option> \
					<option value='admin'> \
						admin \
					</option> \
				</select> \
				<input type='text' name='search' value='' placeholder='zoeken'> </input> \
				<button type='submit' class='btn'>ga</button>";
				
				info.innerHTML= "gebruikers";
				break;
			case "orders":
				search.innerHTML= "\
				<input type='hidden' name='page' value='1'></input> \
				<input type='hidden' name='type' value='orders'></input> \
				<select name='category'> \
					<option value='Null'> \
						category \
					</option> \
					<option value='incomplete'> \
						incomplete \
					</option> \
					<option value='pending'> \
						pending \
					</option> \
					<option value='send'> \
						versturen \
					</option> \
					<option value='complete'> \
						compleet \
					</option> \
				</select> \
				<select name='order'> \
					<option value='order_number'> \
						order nummer \
					</option> \
					<option value='counter_order_number'> \
						tegen order nummer \
					</option> \
					<option value='date'> \
						datum \
					</option> \
					<option value='counter_date'> \
						tegen datum \
					</option> \
				</select> \
				<button type='submit' class='btn'>ga</button>";
				
				info.innerHTML= "orders";
				break;
			case "statistics":
				search.innerHTML= "\
				<input type='hidden' name='type' value='statistics'></input>\
				<select name='category'> \
					<option value='product'> \
						Product \
					</option> \
					<option value='user'> \
						user \
					</option> \
				</select> \
				<select name='amount'> \
					<option value='10'> \
						10 \
					</option> \
					<option value='25'> \
						25 \
					</option> \
					<option value='50'> \
						50 \
					</option> \
					<option value='everything'> \
						alles \
					</option> \
				</select> \
				<select name='order'> \
					<option value='high_to_low'> \
						hoog naar laag \
					</option> \
					<option value='low_to_high'> \
						laag naar hoog \
					</option> \
				</select>\
				<button type='submit' class='btn'>ga</button>";
				info.innerHTML= "statistieken";
			break;
			default:
				
		}
	}
</script>

</html>