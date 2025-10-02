<?php
// a class to put in an session so the website can 
// use this information everywhere
class User 
{
	// the id of the user
	public $UserID;
	
	// the nickname of the user
	public $UserName;
	
	// the firstName of the user
	public $FirstName;
	
	// the lastName of the user
	public $LastName;
	
	// the Email of the user
	public $Email;
	
	// the address of the user
	public $Address;
	
	// the residence/place of the user
	public $Residence;
	
	// the postalCode of the user
	public $PostalCode;
	
	// permissions of the account
	public $Admin;

	// make an user
	function __construct($userId, $userName, $firstName, $lastName, $email, $admin) 
	{
		$this->UserID = $userId;
		$this->UserName = $userName;
		$this->FirstName = $firstName;
		$this->LastName = $lastName;
		$this->Email = $email;
		$this->Admin = $admin;
	}
	
	// get the full name of the user FirstName + LastName
	function Get_FullName()
	{
		return $this->FirstName. " ". $this->LastName;
	}
	
}

// the order for the admin page to put it neatly togeder
class Order
{
	// the number of the order
	public $OrderNum;
	
	// the date the order is status Is changed from incomplete to pending
	public $RegDate;
	
	// the data that is in the order
	public $row = array();
	
	// the status of the order
	public $Status;
	
	// the none product part of the order
	function __construct($orderNum, $regDate, $status)
	{
		$this->OrderNum = $orderNum;
		$this->RegDate = $regDate;
		$this->Status = $status;
	}
	
	// add an order detail to the order
	function add_product($Row)
	{
		array_push($this->row, $Row);
	}
	
	// write the order "for admin page only" 
	function Write_Order($link)
	{
		echo"
		<div class='col-4'>
		<form action='php_Instructies/update_status.php' method='post' onsubmit='return Confirm_Send(this)'>
		<table class='order'>
			<tr>
			<th>Producten</th>
			<th>Aantal</th>
			</tr>
		";
		for ($x = 0; $x <= count($this->row) - 1; $x++)
		{
			echo"
			<tr>
				<td>
				<div class='cart-info'>
					<div>
						<p>
							". $this->row[$x]["Product_Name"] ." <br>
						<small> 
							". $this->row[$x]["Quantity"] ." ". $this->row[$x]["Metric"] ." <br>
						</small>
							id: ". $this->row[$x]["ProductNum"] ."<br>
							detail id: ". $this->row[$x]["ProductDetailNum"] ."
						</p>
						<input type='hidden' name='Productnr".$x."' value='". $this->row[$x]["ProductDetailNum"] ."' />
						<input type='hidden' name='Amount".$x."' value='". $this->row[$x]["Amount"] ."' />
						<br> 
					</div>
				</td>
				<td>
					". $this->row[$x]["Amount"] ."<br>
				</td>
				
				</div>
				
			</tr>
			";
			
		}
		
		echo"
		</table>
			
		<div class='total-price order'>
		
			<table>
				
				<tr>
					<td> status: <br> ". $this->Status ." 
					
					<select name='Status' style='width: 90px;' > 
						<option value='Null'> 
							verander
						</option> 
						<option value='incomplete'> 
							incomplete 
						</option> 
						<option value='pending'> 
							pending 
						</option> 
						<option value='send'> 
							versturen 
						</option> 
						<option value='complete'> 
							compleet 
						</option> 
					</select>
					
					</td>
					<td>  bestel datum: <br> ". $this->RegDate ."  </td>
				</tr>
				
				<tr>
					<td> order id: ". $this->OrderNum ."  </td>
					<input type='hidden' name='OrderNum' value='".$this->OrderNum ."' />
					<input type='hidden' name='link' value='". $link ."' />
					<td><button type='submit' class='btn' name='submit' style='margin: 0 0;'>verander</button></td>
				</tr>
				
			</table>
		</div>
		</div>
		</form>";
	}
}
?>