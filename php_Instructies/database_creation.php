<?php
$db_servername = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "Milkly";

// check if ther is a MYSQL
try 
{
	$conn = new PDO("mysql:host=$db_servername", $db_username, $db_password);
	$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch(PDOException $e) 
{
	die("Connection failed: " . $e->getMessage());
}
$conn = Null;


// check if ther is a database and conect to it
try
{
	$conn = new PDO("mysql:host=$db_servername;dbname=$db_name", $db_username, $db_password);
	$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e) 
{
	if($e->getMessage() == "SQLSTATE[HY000] [1049] Unknown database 'milkly'")
	{
		
		// make the database
		$conn = Null;
		$conn = new PDO("mysql:host=$db_servername", $db_username, $db_password);
		$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		
		$sql = "CREATE DATABASE Milkly";
		$conn->exec($sql);
		$conn = Null;
		
		$conn = new PDO("mysql:host=$db_servername;dbname=$db_name", $db_username, $db_password);
		$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		
		$sql = "CREATE TABLE product (
			ProductNum INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			Product_Name VARCHAR(40) NOT NULL,
			Category VARCHAR(30) NOT NULL,
			Active BOOL Not NULL,
			Image_1 VARCHAR(40) NOT NULL,
			Image_2 VARCHAR(40) NOT NULL,
			Image_3 VARCHAR(40) NOT NULL,
			Image_4 VARCHAR(40) NOT NULL,
			Description VARCHAR(512) NOT NULL
		)";
		$conn->exec($sql);
		
		$sql = "CREATE TABLE productdetail (
			ProductDetailNum INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			ProductNum INT(11) NOT NULL,
			Stock int(15) NOT NULL,
			Quantity int(15) NOT NULL,
			Metric VARCHAR(15) NOT NULL,
			Price decimal(10,2) NOT NULL
		)";
		$conn->exec($sql);
		
		$sql = "CREATE TABLE user (
			UserNum INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			First_name VARCHAR(50) NOT NULL,
			Last_name VARCHAR(50) NOT NULL,
			Nickname VARCHAR(50) NOT NULL,
			Email VARCHAR(50) NOT NULL,
			Password VARCHAR(50) NOT NULL,
			Address VARCHAR(50),
			Residence VARCHAR(50),
			PostalCode VARCHAR(50),
			Admin tinyint(1) NOT NULL
		)";	
		$conn->exec($sql);
		
		$sql = "CREATE TABLE `order` (
			OrderNum INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY, 
			UserNum INT(11) NOT NULL, 
			Status VARCHAR(25) NOT NULL, 
			Reg_date TIMESTAMP
		)";	
		$conn->exec($sql);
		
		$sql = "CREATE TABLE orderdetail (
			Total_ordersdetailsNum INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			OrderNum INT(11) NOT NULL,
			OrderLineNum INT(11) NOT NULL,
			ProductNum INT(11) NOT NULL,
			Amount INT(11) NOT NULL
		)";	
		$conn->exec($sql);
		
		
		$conn->beginTransaction();
		
		// fill producten
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('Melk', 'Milk', 0, 'images/HalfVolleMelk.png', 'images/Milk.png', 'images/MelkStock3.jpg', 'images/MelkStock4.jpg', 
			'halfvolle melk zit vol voedingstoffen die je elke dag nodig hebt zoals calcium voor sterke botten en tanden, proteïne voor de groei en het herstel van je spieren en vitamine B2 en B12 voor extra energie. Met elke slok halfvolle melk word je sterker! Door de jarenlange ervaring van onze boeren maken we de beste en de lekkerste producten van oer-Hollandse zuivel. Al bijna 150 jaar. We halen de eerlijke en pure kracht uit de natuur. En dat proef je.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('Geitenmelk', 'Milk', 1, 'images/GmelkMain.jpg', 'images/MelkStock1.jpg', 'images/MelkStock3.jpg', 'images/MelkStock4.jpg', 
			'Gezonde vervanger of verassend alternatief voor koemelk. Lekker romig en heerlijk mild van smaak.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('48 plus Beemster Jong belegen', 'Cheese', 1, 'images/KaasSoort1Main.jpg', 'images/KaasSoort1Stock1.webp', 'images/KaasSoort1Stock2.jpg', 'images/KaasSoort1Stock3.jpg', 
			'Neem het ervan en geniet van het lekkerste dat de natuur te bieden heeft. Van onze biologische producten kun je met een goed gevoel genieten dankzij de aandacht en inspanning van de boeren en producenten die ze voor ons maken. Natuurlijk worden al onze biologische producten onafhankelijk gecontroleerd en daarom verdienen ze het Europese keurmerk.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('48 plus Gouda Jong belegen', 'Cheese', 1, 'images/KaasSoort2Main.jpg', 'images/KaasSoort2Stock1.jpg', 'images/KaasSoort2Stock2.jpg', 'images/KaasSoort2Stock3.jpg', 
			'Deze zuivel is voor 100% afkomstig van koeien die minimaal 120 dagen per jaar, 6 uur per dag in de wei lopen. De weidegang geeft koeien meer bewegingsruimte en in de wei hebben de koeien ruimte voor hun natuurlijke graasgedrag. Zo kunt u blijven genieten van het karakteristieke landschap met koeien in de wei.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('30 plus Gouda jong belegen', 'Cheese', 1, 'images/product-4.jpg', 'images/KaasSoort1Stock3.jpg', 'images/KaasSoort1Stock2.jpg', 'images/KaasSoort2Stock1.jpg', 
			'Deze zuivel is voor 100% afkomstig van koeien die minimaal 120 dagen per jaar, 6 uur per dag in de wei lopen. De weidegang geeft koeien meer bewegingsruimte en in de wei hebben de koeien ruimte voor hun natuurlijke graasgedrag. Zo kunt u blijven genieten van het karakteristieke landschap met koeien in de wei.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('48 plus Goudse oud', 'Cheese', 1, 'images/KaasSoort4Main.jpg', 'images/KaasSoort4Stock1.jpg', 'images/KaasSoort4Stock2.jpg', 'images/KaasSoort4Stock3.jpg', 
			'Deze zuivel is voor 100% afkomstig van koeien die minimaal 120 dagen per jaar, 6 uur per dag in de wei lopen. De weidegang geeft koeien meer bewegingsruimte en in de wei hebben de koeien ruimte voor hun natuurlijk graasgedrag. Zo kunt u blijven genieten van het karakteristieke landschap met koeien in de wei.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('Très bon fromage puant', 'Cheese', 1, 'images/KaasSoort3Main.png', 'images/KaasSoort3Stock1.jpg', 'images/KaasSoort3Stock2.jpg', 'images/KaasSoort3Stock3.jpg', 
			'Deze Très bon fromage puant, de meest bekende Franse kaassoort, is heerlijk zacht en toegankelijk van smaak. Een gegarandeerd succes op de kaasplank.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('Geitenkaas', 'Cheese', 1, 'images/GeitenKaasMain.jpg', 'images/GeitenKaasStock1.jpg', 'images/GeitenKaasStock2.jpg', 'images/GeitenKaasStock3.jpg', 
			'Deze geitenkaas is toegankelijk voor iedereen die op zoek is naar variatie of iets nieuws wil proberen, en is geschikt voor vegetariërs');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('Yoghurt', 'Yoghurt', 1, 'images/YoghurtMain.jpg', 'images/YoghurtStock1.jpg', 'images/YoghurtStock2.jpg', 'images/YoghurtStock3.jpg', 
			'Yoghurt gemaakt volgens Grieks recept. Vol en romig van smaak met toch maar 2% vet. Lekker met muesli of vers fruit als ontbijt of tussendoor.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('Griekse Yoghurt', 'Yoghurt', 1, 'images/KwarkMain.jpg', 'images/YoghurtStock1.jpg', 'images/YoghurtStock2.jpg', 'images/YoghurtStock3.jpg', 
			'Magere kwark met magere yoghurt is heerlijk fris en vol van smaak. Dit product bevat 0% vet en geen toegevoegde suikers. Smaakt lekker, voelt goed.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('Roomboter', 'Miscellaneous', 1, 'images/product-12.jpg', 'images/Roomboter2.jpg', 'images/Roomboter3.jpg', 'images/Roomboter4.webp', 
			'Deze Dairy Farm zuivel is voor 100% afkomstig van koeien die minimaal 120 dagen per jaar, 6 uur per dag in de wei lopen. De weidegang geeft koeien meer bewegingsruimte en in de wei hebben de koeien ruimte voor hun natuurlijke graasgedrag. Zo kunt u blijven genieten van het karakteristieke landschap met koeien in de wei.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('Honing', 'Honey', 1, 'images/product-1.jpg', 'images/HoningStock1.jpg', 'images/HoningStock2.jpeg', 'images/HoningStock3.jpg', 
			'Vloeibare bloemenhoning met een fijne en zachte smaak. De basis voor dressings en marinades. Lekker op een broodje met geitenkaas, door de yoghurt of in de muntthee.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('Heide Honing', 'Honey', 1, 'images/product-2.webp', 'images/heidehoning1.jpg', 'images/heidehoning2.jpg', 'images/heidehoning3.jpg', 
			'Vloeibare bloemenhoning met een fijne en zachte smaak. De basis voor dressings en marinades. Lekker op een broodje met geitenkaas, door de yoghurt of in de muntthee.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('Witte Eieren', 'Egg', 1, 'images/Whiteegg1.jpg', 'images/Whiteegg2.jpg', 'images/Whiteegg3.jpg', 'images/Whiteegg4.jpg', 
			'Deze eieren worden gelegd door vrijlopende kippen, nooit kippen in kooien.');");
		
		$conn->exec("INSERT INTO product (Product_Name, Category, Active, Image_1, Image_2, Image_3, Image_4, Description)
			VALUES ('Bruine Eieren', 'Egg', 1, 'images/Eibruin3.jpg', 'images/Eibruin1.jpg', 'images/Eibruin2.jpg', 'images/Eibruin4.jpg', 
			'Deze eieren worden gelegd door vrijlopende kippen, nooit kippen in kooien.');");
		
		
		// fill producten details
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (1, 20, 1, 'Liter', 0.80);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (2, 20, 1, 'Liter', 1.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (3, 20, 1, 'KG', 5.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (4, 20, 1, 'KG', 6.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (5, 20, 1, 'KG', 7.00);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (6, 0, 1, 'KG', 6.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (7, 20, 1, 'KG', 20.00);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (8, 20, 1, 'KG', 14.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (9, 20, 1, 'KG', 1.75);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (10, 20, 1, 'KG', 4.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (11, 20, 1, 'KG', 9.00);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (12, 20, 450, 'GR', 6.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (13, 20, 450, 'GR', 8.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (14, 20, 30, 'ST', 3.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (14, 20, 12, 'ST', 1.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (14, 20, 10, 'ST', 1.25);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (15, 20, 30, 'ST', 3.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (15, 20, 12, 'ST', 1.50);");
		
		$conn->exec("INSERT INTO productdetail (ProductNum, Stock, Quantity, Metric, Price)
			VALUES (15, 20, 10, 'ST', 1.25);");
		
		// fill gebruikers
		
		$conn->exec("INSERT INTO user (First_name, Last_name, Nickname, Password, Admin, Email)
			VALUES ('root', 'root', 'root', '". md5(addslashes("admin")) ."', 1, 'root@root.com');");	
	
		$conn->exec("INSERT INTO user (First_name, Last_name, Nickname, Password, Admin, Address, Residence, PostalCode, Email)
			VALUES ('Hina', 'Griffioen', '5_points_to_Gryffindor', '". md5(addslashes("liefhondje153")) ."', 0, 'Zeendamsweg 14', 'Zwolle', NULL, 'hinaGriffioen@outlook.com');");
		
		$conn->exec("INSERT INTO user (First_name, Last_name, Nickname, Password, Admin, Address, Residence, PostalCode, Email)
			VALUES ('Warda', 'Tak', 'tic Tac', '". md5(addslashes("dat_kan_niet56")) ."', 0, 'Dille 47', 'Almelo', NULL, 'tak@gmail.com');");

		$conn->exec("INSERT INTO user (First_name, Last_name, Nickname, Password, Admin, Address, Residence, PostalCode, Email)
			VALUES ('Quandale', 'Dingle', 'Fatherless', '". md5(addslashes("Here")) ."', 0, 'digal 47', 'Alkmaar', NULL, 'QuandaleDingle@QuandaleDingle.com');");			
		
		$conn->exec("INSERT INTO user (First_name, Last_name, Nickname, Password, Admin, Address, Residence, PostalCode, Email)
			VALUES ('Elton', 'Schreiber', 'Nucleus', '". md5(addslashes("123456789")) ."', 0, 'Rosalinestraat 14', 'Nijverdal', NULL, 'SchreiberElton@gmail.com');");
		
		$conn->exec("INSERT INTO user (First_name, Last_name, Nickname, Password, Admin, Address, Residence, PostalCode, Email)
			VALUES ('Beyzavander', 'Scheer', 'Accident', '". md5(addslashes("the_legend27")) ."', 0, 'Kartelaarsdijk 3', 'Almelo', NULL, 'reehcs.@outlook.com');");
		
		$conn->commit();
		
	}
	else
	{
		die("Connection failed: " . $e->getMessage());
		$conn = Null;
	}
}




?>