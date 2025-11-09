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
            <h4><b>All Buyers</b></h4>
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered data-table">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>Buyer Name</th>
                  <th>Email</th>
                  <th>Country</th>
                  <th>Phone No</th>
                  <th>Image</th>
                  <th>DELETE</th>
                </tr>
              </thead>
              <tbody>
                <tr class="gradeX" align="center">
                  <td>1</td>
                  <td>Imran Abbas</td>
                  <td>imran@gmail.com</td>
                  <td>Pakistan</td>
                  <td>03216767078</td>
                  <th><a href="#">Picture</th>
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
<!--Footer-part-->
<?php

@include('footer.php');

?>