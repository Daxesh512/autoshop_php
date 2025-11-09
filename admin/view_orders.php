<?php

// Start the session
session_start();

if(!isset($_SESSION["user"]))
{
      echo "<script>window.open('login.php','_self')</script>";
      die();
}


@include('header.php');

?>


<!--main-container-part-->




   <div id="content">
   <div class="container-fluid">
    <hr>
    <div class="row-fluid">
      <div class="span12">
  	<div class="widget-box">
          <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
            <h4><b>All Orders</b></h4>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered data-table">
              <thead>
                <tr>
                  <th>Order No</th>
                  <th>Buyer Name</th>
                  <th>Email</th>
                  <th>Invoice No</th>
                  <th>Product ID</th>
                  <th>Quantity</th>
                  <th>Delivery Status</th>
                  <th>DELETE</th>
                </tr>
              </thead>
              <tbody>
                <tr class="gradeX" align="center">
                  <td>1</td>
                  <td>Imran Abbas</td>
                  <td>imran@gmail.com</td>
                  <td>45343454</td>
                  <td>02343</td>
                  <td>02</td>
                  <th>Pending</th>
                  <td><a href="#">X</td>
                </tr>
                
              </tbody>
            </table>
          </div>
        </div>	
     </div>
   </div>
  </hr>
</div>
    
  
  </div>
</div>

    
 </div>   

<?php

@include('footer.php');

?>