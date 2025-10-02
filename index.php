<!DOCTYPE html>
<html>
	<?php
		include_once "php_Instructies/objects_classes.php";
		session_start();
		include_once "php_Instructies/database_connection.php";
		include_once "php_Instructies/Insert_product_display.php";
	?>
	<!--Shows headtext, and also connects the file to the stylesheet, and other things-->
	<head>
		<meta cahrset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Milky - you need some milk?</title>
		<link rel="stylesheet" href="styleIndex.css">
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	</head>
 <!---https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.1/css/fontawesome.min.css-->   
<body>
	<div class="header">
	<?php include_once "header.php"; ?>
	<div class="headerTitel">
        <div class="row">
			<div class="col-2">
				<h1> You need some milk?</h1>
				<p>Ons bedrijf maakt melk producten voor de gewone consument, en voor bedrijven.</p>
            </div>
        </div>  
    </div>  
	</div>  
	
<!---------- featured categories ----------->
           
    <div class="categories">
      <div class="small-container">
        <div class="row">
           <div class="col-3">
               <img src="images/category-1.jpg">
           </div>
           <div class="col-3">
               <img src="images/bannerBoter.jfif">
           </div>
           <div class="col-3">
               <img src="images/bannerKaas.jpg">
           </div>
        </div>
      </div>
    </div>
<!---------- featured products ----------->   

      <div class="small-container">
        <h2 class="title">Aanbevolen producten</h2>
        <div class="row">
			<?php Get_Display_Popular_data($conn, 4);?>
        </div>
      </div>

<!---------- Recent products ----------->  

<div class="small-container">
    <h2 class="title">Andere Producten</h2>
    <div class="row">
		<?php Get_Display_random_Data($conn, 8); ?>
    </div>
  </div>

  

  <!---------- Recent products -----------> 

  <div class="offer">
       <div class="small-container">
          <div class="row">

              <div class="col-2">
                <p>Exclusief verkrijgbaar bij Milky</p>
                <h1>Milky | Honing</h1>
                <small>Tijdelijk verkrijg baar als deel van ons zomerassortiment</small>
                <br>
                <a href="productsdetails.php?Product=Honing" class="btn">Koop Nu &#8594;</a>
              </div>

              <div class="col-2">
                <img src="images/HoningStock2-removebg-preview.png" class="offer-img">
              </div>

          </div>
       </div>
  </div>

  <!----------- Review ------------>  

  <div class="review">
     <div class="small-contain">
        <div class="row">
             <div class="col-3">
                <i class="fa fa-quote-left"></i><br>
                <img src="images/user T.png"><h3>Thijs de Vries</h3>
                <p>Heel tevreden over Dairy Farms. Goede kwaliteit en aanvaardbare prijs! </p>

                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-o"></i>
                </div> 

             </div>

             <div class="col-3">
                <i class="fa fa-quote-left"></i><br>
                <img src="images/user T.png"><h3>Thomas van der Weiden</h3>
                <p>De très nouveau fromage puant smaakt heerlijk! zeker een aanrader!</p>

                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                </div> 

             </div>

             <div class="col-3">
                <i class="fa fa-quote-left"></i><br>
                <img src="images/user T.png"><h3>Tjipke Westerkamp</h3>
                <p>Niet tevreden over de prijs. Sommige artikelen zijn veel te duur.</p>

                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-o"></i>
                    <i class="fa fa-star-o"></i>
                    <i class="fa fa-star-o"></i>
                </div> 

             </div>

             <div class="col-3">
                <i class="fa fa-quote-left"></i><br>
                <img src="images/user T.png"><h3>Timen van der Poel</h3>
                <p>Mijn bestellingen kwamen veel te laat binnen! Ik heb een extra maand zitten wachten op de producten. Heel slecht, Dairy Farm</p>

                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-o"></i>
                    <i class="fa fa-star-o"></i>
                    <i class="fa fa-star-o"></i>
                    <i class="fa fa-star-o"></i>
                </div> 

             </div>
        </div>
     </div>
  </div>
  <!----------- footer ------------>  
   
  <?php include_once "footer.php"; ?>
  
  <!-- 
	when life gives you lemons, don't make lemonade! 
	Make life take the lemons back!
  -->
  </html>