<!DOCTYPE html>
<html>
	<?php 
		include_once "php_Instructies/objects_classes.php";
		session_start(); 
		include_once "php_Instructies/database_connection.php";
		include_once "php_Instructies/Insert_product_display.php";
		include_once "php_Instructies/Insert_product_information.php";
	?>
    <head>
        <meta cahrset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $display_name; ?> | Milky</title>
        <link rel="stylesheet" href="styleProductDetail.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
 <!---https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.1/css/fontawesome.min.css-->   
<body onload="error_check()"> 
	<?php include_once "header.php"; ?>

 <!---single product details--->

<div class="small-container single-product">
	<div class="row">
	<?php Write_Product_info($row, $display_name, $product_size, $is_admin); ?>
	</div>
</div>
 
 <!---title--->
 
 <div class="small-container">
	<div class="row row-2">
		<h2>Related Products</h2>
		<a href="products.php?page=1&order=alphabetic"><p>View More</p></a>
	</div>
 </div>
 
 
 <!---products---->
 <div class="small-container">
    <h2 class="title">Aanbevolen producten</h2>
		<div class="row">
			<?php Get_Display_category_random_Data($conn, 4, $category, $no_Show); ?>
        </div>
    </div>
  </div>


  <!----------- footer ------------>  
   
  <?php 
	include_once "footer.php"; 
	Add_Script($product_size, $row, $is_admin);
  ?>

     <script>
		var ProductImg = document.getElementById("ProductImg");
		var SmallImg = document.getElementsByClassName("small-img");
		
		SmallImg[0].onclick = function()
		{
			ProductImg.src = SmallImg[0].src
		}
		
		SmallImg[1].onclick = function()
		{
			ProductImg.src = SmallImg[1].src
		}
		
		SmallImg[2].onclick = function()
		{
			ProductImg.src = SmallImg[2].src
		}
		
		SmallImg[3].onclick = function()
		{
			ProductImg.src = SmallImg[3].src
		}
			
			
     </script>
</html>