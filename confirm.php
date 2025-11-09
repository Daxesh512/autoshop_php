<?php


// Start the session
session_start();

include("connection.php");

if(isset($_SESSION["Order"]))
{
    
    $Order = $_SESSION['Order']; 

    $totalamount = 0;

	foreach ($Order as $orderlineitem)
	{

		 $totalamount = $totalamount + $orderlineitem->price;

	}

  $add_order = "insert into buyer_orders (buyer_id,pro_price) values ( 1 , ". $totalamount .")";
	echo $add_order;
	die();

  $exe_brand = mysqli_query($con, $add_brand);


      echo "<script>window.open('login.php','_self')</script>";
      die();


}



?>