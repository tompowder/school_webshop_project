
    <div class="container">

        <div class="navbar">
            <div class="logo">
                <a href="index.php"><img src="images/logo.png" width="150px"></a>
            </div>
            <nav>
				<ul id="MenuItems">
					<li><a href="index.php">Home</a></li>
					<li><a href="products.php?page=1&order=alphabetic">Producten</a></li>
					<li><a href="aboutUs.php">Over ons</a></li>
					<li><a href="https://www.youtube.com/watch?v=SyimUCBIo6c">Contact</a></li>
					<?php
					if(isset($_SESSION["admin"]))
					{
						echo "<li><a href='admin.php'>Admin</a></li>";
					}
					if(isset($_SESSION["User"]))
					{
						echo "<li><a href='account.php?user=".$_SESSION["User"]->UserName."'>Account</a></li>";
					}
					?>
					<li><a href="loginRegistreren.php">login/Registreren</a></li>
				</ul>
            </nav>  
            <a href="cart.php"><img src="images/cart.png" width="30px" height="30px"></a> 
            <img src="images/menu.png" class="menu-icon" onclick="menutoggel()">
        </div>
    </div>   
	