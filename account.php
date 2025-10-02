<!DOCTYPE html>
<html>
	<?php 
		include_once "php_Instructies/objects_classes.php";
		session_start(); 
		include_once "php_Instructies/database_connection.php";
		include_once "php_Instructies/Insert_user_information.php";
	?>
	<head>
        <meta cahrset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>account | Milky</title>
        <link rel="stylesheet" href="styleAccount.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
 <!---https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.1/css/fontawesome.min.css-->   
<body>
	<?php include_once "header.php"; ?>
 <!--Text-->
    <div class="small-container account-page">
		
		<table class="data-user">
			<tr>
				<th class="data-user"> gegevents </th>
			</tr>
			
			<tr >
				<td class="box-separator no-top">
					naam: <?php echo $user->Get_FullName();  ?> <br>
					bijnaam: <?php echo $user->UserName; ?> <br>
					e-mail:	<?php echo $user->Email; ?> <br> 
					adres: <?php echo $user->Address; ?> <br> 
					place: <?php echo $user->Residence; ?> <br> 
					Postcode: <?php echo $user->PostalCode; ?> 
				</td>
			</tr>
			
		</table>
		
		<table class="change-data">
			<tr>
				<th colspan='3' class='test'>Aankoop geschiedenis</th>
			</tr>
		</table>
		<?php Write_Cart_Products($conn, $user->UserID) ?>	
		
		
		<table class="change-data">
			<tr>
				<th colspan="3"> verander je gegevents </th>
			</tr>
			
			<tr>
				
				<td class="no-top">
					<form action="php_Instructies/update_account.php" method="post">
					<label>Huidige Voornaam: "<?php echo $user->FirstName; ?>"</label><br>
					<br><label> verander naar </label><br>
					<input type="text" class="input-box" name="first_name" placeholder="Voornaam" required><br>
					<button type="submit" name="submit" class="btn">Wijzig</button>
					<input type="hidden" name="user" value="<?php echo $_GET["user"] ?>" >
					</form>
				</td>
				
				<td class="no-top">
					<form action="php_Instructies/update_account.php" method="post">
					<label>Huidige Achternaam: "<?php echo $user->LastName; ?>"</label><br>
					<br><label> verander naar </label><br>
					<input type="text" class="input-box" name="last_name" placeholder="Achternaam" required><br>
					<button type="submit" name="submit" class="btn">Wijzig</button>
					<input type="hidden" name="user" value="<?php echo $_GET["user"] ?>" >
					</form>
				</td>
				
			</tr>
			
		
			<tr>
				<td>
					<form action="php_Instructies/update_account.php" method="post">
					<label>Huidige Bijnaam: "<?php echo $user->UserName; ?>"</label><br>
					<br><label> verander naar </label><br>
					<input type="text" class="input-box" name="nickname" placeholder="Bijnaam" required><br>
					<button type="submit" name="submit" class="btn">Wijzig</button>
					<input type="hidden" name="user" value="<?php echo $_GET["user"] ?>" >
					</form>
				</td>
			
				<td>
					<form action="php_Instructies/update_account.php" method="post">
					<label>Huidige e-mail: "<?php echo $user->Email; ?>"</label><br>
					<br><label> verander naar </label><br>
					<input type="email" class="input-box" name="email" placeholder="E-mailadres" required><br>
					<button type="submit" name="submit" class="btn">Wijzig</button>
					<input type="hidden" name="user" value="<?php echo $_GET["user"] ?>" >
					</form>
				</td>
			</tr>
			
			<tr>
				<td>
					<form action="php_Instructies/update_account.php" method="post">
					<label> verander Wachtwoord </label><br>
					<input type="password" class="input-box" name="password1" placeholder="Wachtwoord" required><br><br>
					<input type="password" class="input-box" name="password2" placeholder="Wachtwoord" required><br>
					<button type="submit" name="submit" class="btn">Wijzig</button>
					<input type="hidden" name="user" value="<?php echo $_GET["user"] ?>" >
					</form>
				</td>
				
				<td>
					<form action="php_Instructies/update_account.php" method="post">
					<label>Huidige Plaats: "<?php echo $user->Residence; ?>"</label><br>
					<br><label> verander naar </label><br>
					<input type="city" class="input-box" name="place" placeholder="Plaats" required><br>
					<button type="submit" name="submit" class="btn">Wijzig</button>
					<input type="hidden" name="user" value="<?php echo $_GET["user"] ?>" >
					</form>
				</td>
			</tr>
			
			<tr>
				<td>
					<form action="php_Instructies/update_account.php" method="post">
					<label>Huidige Postcode: "<?php echo $user->PostalCode; ?>"</label><br>
					<br><label> verander naar </label><br>
					<input type="postal-code" class="input-box" name="postal_code" placeholder="Postcode" required><br>
					<button type="submit" name="submit" class="btn">Wijzig</button>
					<input type="hidden" name="user" value="<?php echo $_GET["user"] ?>" >
					</form>
				</td>
				
				<td>
					<form action="php_Instructies/update_account.php" method="post">
					<label>Huidige Adres: "<?php echo $user->Address; ?>"</label><br>
					<br><label> verander naar </label><br>
					<input type="adres" class="input-box" name="adres" placeholder="Adres" required><br>
					<button type="submit" name="submit" class="btn">Wijzig</button>
					<input type="hidden" name="user" value="<?php echo $_GET["user"] ?>" >
					</form>
				</td>
			</tr>
			
			<?php  
			if($_SESSION["User"]->Admin == 1)
			{
				
				switch ($user->Admin) 
				{
					case 0:
						$status = "gerbuiker";
						break;
					case 1:
						$status = "admin";
						break;
					case 2:
						$status = "helper";
						break;
				}
				
				echo "
				<tr>
					<td>
						<form action='php_Instructies/update_account.php' method='post'>
						<label>Huidige admin status: ". $status ."</label><br>
						<br><label> verander naar </label><br>
						<select type='Admin' class='input-box' name='admin' placeholder='admin' required>
							<option value='0'>
								gerbuiker
							</option>
							<option value='1'>
								admin
							</option>
							<!--
							<option value='2'>
								helper 
							</option> needs to be adde
							-->
						</select><br>
						<button type='submit' name='submit' class='btn'>Wijzig</button>
						<input type='hidden' name='user' value='".$_GET["user"]."' >
						</form>
					</td>
				</tr>";
			}
			
			?>
			
			
		</table>
	  
	</div>
	<?php include_once "footer.php"; ?>
</html>