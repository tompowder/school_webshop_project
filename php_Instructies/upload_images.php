<?php

include_once "database_connection.php";
session_start();

// cheke if the user is logged in
if(!isset($_SESSION["User"]))
{
	header("location: ../index.php");
	exit();
}

if(isset($_POST["submit"]))
{
	if($_SERVER["REQUEST_METHOD"] == "POST" && $_SESSION["User"]->Admin == 1)
	{
		
		$link_start = "../images/";
		$all_Images = array();
		$all_Images_link = array("Image1"=>Null, "Image2"=>Null, "Image3"=>Null, "Image4"=>Null);
		
		$Product_Name = test_input($_POST["Product_Name"]);
		$Productnr = test_input($_POST["Productnr"]);
		
		// check if an image is uploade and put this image in an link and an array
		if($_FILES["Image1"]["size"] != 0)
		{
			$Image1 = $_FILES["Image1"];
			array_push($all_Images, $Image1);
			$all_Images_link["Image1"] = "images/" . basename($Image1["name"]);
		}
		
		if($_FILES["Image2"]["size"] != 0)
		{
			$Image2 = $_FILES["Image2"];
			array_push($all_Images, $Image2);
			$all_Images_link["Image2"] = "images/" . basename($Image2["name"]);
		}
		
		if($_FILES["Image3"]["size"] != 0)
		{
			$Image3 = $_FILES["Image3"];
			array_push($all_Images, $Image3);
			$all_Images_link["Image3"] = "images/" . basename($Image3["name"]);
		}
		
		if($_FILES["Image4"]["size"] != 0)
		{
			$Image4 = $_FILES["Image4"];
			array_push($all_Images, $Image4);
			$all_Images_link["Image4"] = "images/" . basename($Image4["name"]);
		}
		
		// if no images are uploade return to productdetail page
		if(count($all_Images) == 0)
		{
			header("location: ../productsdetails.php?Product=". $Product_Name ."&error=no_Images");
			exit();
		}
		
		
		//$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
		
		// check every image for corect file type and the size
		foreach ($all_Images as $Image) 
		{
			Check_for_image($Image, $Product_Name);
			Check_for_size($Image, $Product_Name);
		}
		
		// check if the image are alredy saved  
		$all_Images = Check_for_dupe($link_start, $all_Images, $Product_Name);
		
		// uploaded the image to the file
		uploaded_image($all_Images, $link_start, $Product_Name);
		// change the database image link to the niew image
		change_database_image_link($conn, $Productnr, $all_Images_link);
		
		header("location: ../productsdetails.php?Product=". $Product_Name ."&error=no_error");
		exit();
		
	}
}

// check if the uploade file an image is
function Check_for_image($Image, $Product_Name)
{
	$check = getimagesize($Image["tmp_name"]);
	
	if($check !== false) 
	{
		return;
	} 
	else 
	{
		
		header("location: ../productsdetails.php?Product=". $Product_Name ."&error=not_am_image");
		exit();
	}
	
}

// check if the file is not too big
function Check_for_size($Image, $Product_Name)
{
	if ($Image["size"] > 500000) 
	{
		header("location: ../productsdetails.php?Product=". $Product_Name ."&error=image_to_large");
		exit();
	}
}

// if an image name is the same as one from the 
// file remove it from the list and provend it from being uploade
function Check_for_dupe($link_start, $all_Images, $Product_Name)
{
	for ($x = 0; $x < count($all_Images); $x++)
	{
		$file_path = $link_start . basename($all_Images[$x]["name"]);
		
		if (file_exists($file_path))
		{
			unset($all_Images[$x]);
			
		}
		
		// check if the image that are uploade are the same
		for ($i = 0; $i < count($all_Images); $i++)
		{
			if($i != $x)
			{
				if($all_Images[$x]["name"] == $all_Images[$i]["name"])
				{
					unset($all_Images[$x]);
				}
				
			}
		}
		
	}
	
	return $all_Images;
}

// uploade the images to the file
function uploaded_image($all_Images, $link_start, $Product_Name)
{
	
	foreach ($all_Images as $Image) 
	{
		$file_path = $link_start . basename($Image["name"]);
		
		if (!move_uploaded_file($Image["tmp_name"], $file_path)) 
		{
			header("location: ../productsdetails.php?Product=". $Product_Name ."&error=error");
			exit();
		} 
		
	}
	
}

// give the link of the image to the database
function change_database_image_link($conn, $Productnr, $all_Images_link)
{
	$query = "
	UPDATE product
	INNER JOIN productdetail ON product.ProductNum = productdetail.ProductNum
	SET ";
	
	$array_input_data = array();
	
	if($all_Images_link["Image1"] != Null)
	{
		$query .= " product.Image_1 = ?,";
		array_push($array_input_data, $all_Images_link["Image1"]);
	}
	
	if($all_Images_link["Image2"] != Null)
	{
		$query .= " product.Image_2 = ?,";
		array_push($array_input_data, $all_Images_link["Image2"]);
	}
	
	if($all_Images_link["Image3"] != Null)
	{
		$query .= " product.Image_3 = ?,";
		array_push($array_input_data, $all_Images_link["Image3"]);
	}
	
	if($all_Images_link["Image4"] != Null)
	{
		$query .= " product.Image_4 = ?,";
		array_push($array_input_data, $all_Images_link["Image4"]);
	}
	
	$query = substr($query, 0, strlen($query) - 1);
	
	$query .= "WHERE productdetail.ProductDetailNum = ?;";
	array_push($array_input_data, $Productnr);
	
	try 
	{
		$stmt = $conn->prepare($query);
		
		$stmt->execute($array_input_data);
	}
	catch(PDOException $e) 
	{
		$conn = Null;
		die("Connection failed: " . $e->getMessage());
	}
	
}

function test_input($data) 
{
	trim($data);
	stripslashes($data);
	htmlspecialchars($data, ENT_QUOTES);
	return $data;
}

?>