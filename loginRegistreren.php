<!DOCTYPE html>
<html>
	<?php
		session_start();
		include_once "php_Instructies/database_connection.php";
	?>
    <head>
        <title>Log In / Register</title>
        <link rel="stylesheet" href="styleLoginPage.css">
    </head>
    <body>
        <!------Achtergrond------->
        <div class="container">
            <!----login/registreer veld------>
            <div class="card">
                <div class="inner-box" id="card">
                    <!---Inlogpagine--->
                    <div class="card-front">
                        <h2>INLOGGEN</h2>
                        <!--inloggegevens invoeren-->
                        
						<!-----login respons---->
						<br>
						<a>
						<?php
						if(isset($_SESSION["User"]))
						{
							echo "
							<form action='php_Instructies/account_login_logout.php' method='post'>
								<button type='submit' class='submit-btn' name='submit' >Uitloggen</button>
							</form>";
						}
						else
						{
							echo "
							<form action='php_Instructies/account_login_logout.php' method='post'>
								<input type='email' class='input-box' name='email' placeholder='E-mailadres' required>
								<input type='password' class='input-box' name='password' placeholder='Wachtwoord' required>
								<button type='submit' class='submit-btn' name='submit' >Inloggen</button>
								<input type='checkbox'><span>Onthoud Mij</span>
							</form>";
						}
						
						
						if(isset($_GET["account_error"]))
						{
							if($_GET["account_error"] == "email_in_gebruik")
							{
								echo "email word al gebruikt";
							}
							else if ($_GET["account_error"] == "no_error")
							{
								echo "Succesvolle account aangemaakt";
							}
							else
							{
								echo $_GET["account_error"];
							}
						}
						else if(isset($_GET["login_error"]))
						{
							if($_GET["login_error"] == "no_match")
							{
								echo "verkeert email of wachtwoord";
							}
							else if ($_GET["login_error"] == "no_error")
							{
								echo "Succesvol ingelogd";
							}
							else
							{
								echo $_GET["login_error"];
							}
						}
						else
						{
							echo "&nbsp;";
						}
						?></a>
						
						<span class="card-part">
                        <button type="button" class="btn" onclick="openRegister()">Nog geen account</button>
                        <a href="">Wachtwoord Vergeten?</a>
                        <a href="index.php">Thuispagina</a>
						</span>
                    </div>
                    <!-----Registreerpagina---->
                    <div class="card-back">
                        <h2>REGISTREREN</h2>
                        <!--registreergegevens invoeren-->
                        <form action="php_Instructies/account_creation.php" method="post">
                            <input type="text" class="input-box" name="first_name" placeholder="Voornaam" required>
							<input type="text" class="input-box" name="last_name" placeholder="Achternaam" required>
							<input type="text" class="input-box" name="nickname" placeholder="Bijnaam" required>
                            <input type="email" class="input-box" name="email" placeholder="E-mailadres" required>
                            <input type="password" class="input-box" name="password" placeholder="Wachtwoord" required>
                            <input type="city" class="input-box" name="place" placeholder="Plaats" required>
                            <input type="postal-code" class="input-box" name="postal_code" placeholder="Postcode" required>
                            <input type="adres" class="input-box" name="adres" placeholder="Adres" required>
                            <button type="submit" class="submit-btn" name="submit">Registreer</button>
                            <input type="checkbox" name="remember"><span>Onthoud Mij</span>
                        </form>
						<span class="card-part">
                        <button type="button" class="btn" onclick="openLogin()">Ik heb een account</button>
						<a href="">Wachtwoord Vergeten?</a>
						<a href="index.php">Thuispagina</a>
						</span>
                    </div>
                </div>
            </div>
        </div>
        <script>
            var card = document.getElementById("card");
            //ga naar registreerpagina
            function openRegister(){
                card.style.transform = "rotateY(-180deg)";
            }
            //ga naar loginpagina
            function openLogin(){
                card.style.transform = "rotateY(0deg)";
            }
        </script>
    </body>
</html>