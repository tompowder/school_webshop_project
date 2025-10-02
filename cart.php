<!DOCTYPE html>
<html>
	<?php
		// connectie maken met dataBase/session/informatie zoekende functies
		include_once "php_Instructies/objects_classes.php";
		session_start();
		include_once "php_Instructies/database_connection.php";
		include_once "php_Instructies/Insert_cart_information.php";
	?>
    <head>
        <meta cahrset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>All Products in cart | Milky</title>
        <link rel="stylesheet" href="styleProductDetail.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
 <!---https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.1/css/fontawesome.min.css-->   
<body>
    <?php include_once "header.php"; ?>
  <!----------- cart items details ------------>  
 
 <div class="small-container cart-page">
 
		<table>
			<tr>
				<th>Producten</th>
				<th>Aantal</th>
				<th>Subtotal</th>
			</tr>
			<?php Write_Cart_Products($conn) ?>
		</table>

		<div class="total-price">

			<table>
				<tr>
					<td>Totaal</td>
					<td>€<?php Total_price($conn); ?></td>
				</tr>
  <!----------- koopknop ------------>  
				<td>&nbsp;</td>
				<td> 
					<?php Complete_Order_Button($Order_Valid); ?>
					
				</td>
				<tr>
			</table>
		</div>

 </div>


  <!----------- footer ------------>  
   
	<?php include_once "footer.php"; ?>
	<script>
	function Button_Error() 
	{
		return alert("Je kunt niet beschikbaar product niet bestellen");
	}
	</script>
</html>