<?php

@include('header.php');




?>

                <div class="banner3">
                    <div class="container">
                    	<div class="col-md-3">
                    		<div class="main-list" style="height:700px;">
                    			<h3>ACCOUNT SETTINGS</h3>
                    		
                    			
                                <p><a href="all_products.php"></a></p><hr>
                                <p><a href="profile.php">My Profile</a></p><hr>
                                <p><a href="edit_account.php">Edit Account</a></p><hr>
                                <p><a href="my_orders.php">My Orders</a></p><hr>
                                <p><a href="logout.php">Logout</a></p><hr>
                    			
                        
                                
                    		</div>
                    	</div>
                    	<div class="col-md-9">
	                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 products">
	                        	<h2 style="width:900px; padding: 10px 10px 10px 10px; height:50px; background-color:#000000; color:#F4E4E4;"> My Account</h2>
	                        </div> 
                        </div>
                        <div class="col-md-9">
	                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 products">
	                        	<h2>My Orders</h2>
<table width="900" align="center" bgcolor="#8D65E3" border="2">

	<tr align="center">
    	<th>Order No.</th>
        <th>Due Amount</th>
        <th>Invoice No</th>
        <th>Total Products</th>
        <th>Order Date</th>
        <th>Paid/Unpaid</th>
        <th>Status</th>
    </tr>

	<tr align='center'>
			<td>$i</td>
			<td>$due_amount</td>
			<td>$invoice_no</td>
			<td>$products</td>
			<td>$date</td>
			<td>$status</td>
			<td><a href="#">Confirm if Paid</td>		
	</tr>
		
		

</table>
</div>
</div>

	                        </div> 
                        </div>
                         
                    </div>
                </div>



<?php

@include('footer.php');


?>