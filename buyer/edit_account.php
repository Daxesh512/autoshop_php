<?php

@include('header.php');

if(isset($_GET['edit_account'])){
	
	$buyer_email = $_SESSION['user']['buyer_email'];
	
	$get_buyer = "select * from buyers where buyer_email = '$buyer_email'";
	
	$run_buyer = mysqli_query($con, $get_buyer);
	
	$row_buyer = mysqli_fetch_array($run_buyer);
	
	$name = $_SESSION['user']['buyer_name'];
	$email = $row_buyer['buyer_email'];
	$pass = $row_buyer['buyer_password'];
	$country = $row_buyer['buyer_country'];
	$city = $row_buyer['buyer_city'];
	$phone = $row_buyer['buyer_phone'];
	$address = $row_buyer['buyer_address'];
	$image = $row_buyer['buyer_image'];	
	
	
	
	
	
	}

?>


                <div class="banner3">
                    <div class="container">
                    	<div class="col-md-3">
                    		<div class="main-list" style="height:800px;">
                    			<h3>ACCOUNT SETTINGS</h3>
                    		
                    			
                                <p><a href="all_products.php"></a></p><hr>
                                <p><a href="profile.php">My Profile</a></p><hr>
                                <p><a href="edit_account?edit_account.php">Edit Account</a></p><hr>
                                <p><a href="my_orders.php">My Orders</a></p><hr>
                                <p><a href="logout.php">Logout</a></p><hr>
                    			
                        
                                
                    		</div>
                    	</div>
                    	<div class="col-md-9">
	                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 products">
	                        	<h2 style="width:1000px; padding: 10px 10px 10px 10px; height:50px; background-color:#000000; color:#F4E4E4;"> My Account</h2>
	                        </div> 
                        </div>
                        <div class="col-md-9">
	                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 products">
	                        	
										<div class="col-md-6">
                            <h3>EDIT ACCOUNT</h3>
                            <div class="content">
                                <form action="" method="post">
                                    <div class="form-group">
                                        <label for="name">Name <span>*</span></label>
                                        <input type="text" name="b_name" class="form-control" value="<?php echo $name; ?>" id="email" required="">
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email address <span>*</span></label>
                                        <input type="email" name="b_email" class="form-control" id="email" required="">
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Password <span>*</span></label>
                                        <input type="password" name="b_pass" class="form-control" id="email" required="">
                                    </div>
                                    <div class="form-group">
                                        <label for="country">Country <span>*</span></label>
                                        <input type="text" name="b_country" class="form-control" id="email" required="">
                                    </div>
                                    <div class="form-group">
                                        <label for="city">City <span>*</span></label>
                                        <input type="text" name="b_city" class="form-control" id="pwd" required="">
                                    </div>
                                    <div class="form-group">
                                        <label for="add">Address <span>*</span></label>
                                        <input type="text" name="b_address" class="form-control" id="email" required="">
                                    </div>
                                    <div class="form-group">
                                        <label for="phone">Contact No <span>*</span></label>
                                        <input type="text" name="b_phone" class="form-control" id="email" required="">
                                    </div>
                                    <div class="form-group">
                                        <label for="image">Photo<span>*</span></label>
                                        <input type="file" name="b_image" required="">
                                    </div>
                                    <button type="submit" name="update" class="btn btn-default" style="float:right; background-color:#10364E; color:#F8F7F7; width:180px; height:50px; font-weight:bolder;">UPDATE</button>
                                </form>
                            </div>
                        </div>
      
        
	                        </div> 
                        </div>
                         
                    </div>
                </div>



<?php

@include('footer.php');


?>