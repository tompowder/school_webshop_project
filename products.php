<!DOCTYPE html>
<html>
	<?php 
		include_once "php_Instructies/objects_classes.php";
		session_start(); 
		include_once "php_Instructies/database_connection.php";
		include_once "php_Instructies/Insert_product_display.php";
		include_once "php_Instructies/objects_classes.php";
		
		if(isset($_GET["category"]))
		{
			if($_GET["category"] == "Null")
			{
				$category = Null;
			}
			else
			{
				$category = $_GET["category"];
			}
		}
		else 
		{
			$category = Null;
		}
		
		if(isset($_GET["search"]))
		{
			$search = $_GET["search"];
		}
		else 
		{
			$search = Null;
		}
		
		if(isset($_GET["order"]))
		{
			$tesingInput = $_GET["order"];
			
			if($tesingInput == "alphabetic")
			{
				$order = $tesingInput;
			}
			else if ($tesingInput == "counter_alphabetic")
			{
				$order = $tesingInput;
			}
			else if ($tesingInput == "price_min")
			{
				$order = $tesingInput;
			}
			else if ($tesingInput == "price_max")
			{
				$order = $tesingInput;
			}
			else if ($tesingInput == "populair")
			{
				$order = $tesingInput;
			}
			else
			{
				header("location: products.php?page=1&order=alphabetic");
				exit();
			}
		}
		else
		{
			header("location: products.php?page=1&order=alphabetic");
			exit();
		}
		
		$amount_onpage = 12;
		$amount = Get_Amount_of_pages($conn, $category, $search, $amount_onpage);
		
		if(isset($_GET["page"]))
		{
			$tesingInput = $_GET["page"];
			
			// it geves a null if it is not an int
			$int_value = ctype_digit($tesingInput) ? intval($tesingInput) : null;
			
			if ($int_value === null || $amount < $tesingInput || 0 >= $tesingInput)
			{
				header("location: products.php?page=1&order=alphabetic");
				exit();
			}
			else
			{
				$pageNum = $_GET["page"];
			}
		}
		else
		{
			header("location: products.php?page=1&order=alphabetic");
			exit();
		}
		
	?>
    <head>
        <meta cahrset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>All Products | Milky</title>
        <link rel="stylesheet" href="styleProducts.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
 <!---https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.1/css/fontawesome.min.css-->   
<body>    
	<?php include_once "header.php"; ?>
 <!--Text-->
      <div class="small-container">

        <div class="row row-2">   
            <h2>Alle Producten</h2>
			
			<form action="" method="get">
				<input type="hidden" name="page" value="1"></input>
				<select name="order">
					<option value="alphabetic">
						alphabetic
					</option>
					<option value="counter_alphabetic">
						tegen alphabetic
					</option>
					<option value="price_min">
						prijs min
					</option>
					<option value="price_max">
						prijs max
					</option>
					<option value="populair">
						populair
					</option>
					
				</select>
				<select name="category" placeholder="categorie">
					<option value="Null">
						categorie
					</option>
					<option value="Milk">
						melk
					</option>
					<option value="Cheese">
						kaas
					</option>
					<option value="Yoghurt">
						Yoghurt
					</option>
					<option value="Honey">
						honing
					</option>
					<option value="Egg">
						eiren
					</option>
					<option value="Miscellaneous">
						rest
					</option>
				</select>
				<input type="text" name="search" value="<?php echo $search; ?>" placeholder="zoeken"> </input>
				<button type="submit" class="btn">ga</button>
			</form>
        </div>

        <div class="row">
			<?php Get_Display_Orderly_Data($conn, $amount_onpage, $category, $pageNum, $search, $order); ?>
        </div>
          <!--adds page buttons-->
			<?php
				echo "<div class='page-btn'>";
				
				if($pageNum <= $amount && $pageNum != 1)
				{
					$url = "products.php?page=". ($pageNum - 1) ."&order=". $order;
					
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
						$url = "products.php?page=$x&order=". $order;
					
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
					$url = "products.php?page=". ($pageNum + 1) ."&order=". $order;
					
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
				
				
			?>
        
      </div>


  <!----------- footer ------------>  
   
  <?php include_once "footer.php"; ?>
</html>