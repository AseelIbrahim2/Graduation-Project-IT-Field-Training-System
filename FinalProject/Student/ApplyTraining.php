<?php
session_start();

// Check if user is not logged in, then redirect to login page
if (!isset($_SESSION['ID'])) {
    header('Location: Studlogin.php');
    exit();
}

// Fetch username from session
$username = $_SESSION['ID'];

?>
<?php
$servername = "localhost";
$Username = "root";
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername, $Username, $password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{


function test_input($data) {
$data = trim($data);
$data = stripslashes($data);
$data = htmlspecialchars($data);
return $data;
}
$card=" ";
$flag="0";


$sql= "SELECT * FROM students WHERE ID='$username' AND Status!='Request' AND company " ;
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result)>0) {	
$flag="1";	
while($row = mysqli_fetch_assoc($result)) {
$compny=$row["company"];
}}
if($flag=="1"){
	$sql = "SELECT * FROM company WHERE Name='$compny' ";
    $result = mysqli_query($conn, $sql);
	if (mysqli_num_rows($result) > 0) {	
$card=$card.'<section class="py-5 text-center container"> 
    <div class="row py-lg-5" style="background-color:#eeeeee;"> 
      <div class="col-lg-6 col-md-8 mx-auto"> 
      <h1>COMPANY</h1> 
      <p> 
      Current training company. 
      </p> 
    </div> 
    </div> 
  </section>';
while($row = mysqli_fetch_assoc($result)) {
	$card=$card.' 
<div class="col p-5">  
    <div class="card" style="width: 20rem;">  
      <img src="img/CMP.png" class="card-img-top" alt="Chicago Skyscrapers"/>  
           
      <ul class="list-group list-group-light list-group-small">  
        <li class="list-group-item px-4">Company Name:'.$row["Name"].'</li>  
        <li class="list-group-item px-4">Phone Number:'.$row["PhoneNumber"].'</li> 
        <li class="list-group-item px-4">Address: '.$row["Address"].'</li>  
        <li class="list-group-item px-4">Email:'.$row["Email"].'</li>       
      </ul>  
   </div>   
   </div>  
    ';
}		
}}


$sql = "SELECT * FROM students WHERE ID='$username' AND Status='Request'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {	
$flag="2";	
while($row = mysqli_fetch_assoc($result)) {
$compny=$row["company"];
}}
if($flag=="2"){
	$sql = "SELECT * FROM company WHERE Name='$compny' ";
    $result = mysqli_query($conn, $sql);
	if (mysqli_num_rows($result) > 0) {	
$card=$card.'<br><br> 
<section class="py-5 text-center container"> 
    <div class="row py-lg-5" style="background-color:#eeeeee;"> 
      <div class="col-lg-6 col-md-8 mx-auto"> 
      <h1>COMPANY</h1> 
      <p> 
     Click to delete the training request at the company. 
      </p> 
    </div> 
    </div> 
  </section> 
  <div class="album py-5 bg-body-tertiary">
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">	
 ';
while($row = mysqli_fetch_assoc($result)) {
	$card=$card.'<br><br> 
<div class="col p-5">  
    <div class="card" style="width: 20rem;">  
      <img src="img/CMP.png" class="card-img-top" alt="Chicago Skyscrapers"/>   
	  	
      <ul class="list-group list-group-light list-group-small">  
        <li class="list-group-item px-4">Name:'.$row["Name"].'</li>  
         <li class="list-group-item px-4">Phone Number:'.$row["PhoneNumber"].'</li> 
        <li class="list-group-item px-4">Address: '.$row["Address"].'</li>  
        <li class="list-group-item px-4">Email:'.$row["Email"].'</li>  
         
      </ul>  
   
      <div class="card-body ">  
        <button class="btn btn-danger " data-bs-toggle="modal" data-bs-target="#m">Remove</button>  
      </div>  
     
    </div>  
  </div>  
<!-- Modal -->  
<div id="m" class="modal">  
  <div class="modal-dialog">  
    <div class="modal-content">  
      <div class="modal-header">  
        <h5 class="modal-title">Cancel the training request </h5>  
        <button class="btn-close" data-bs-dismiss="modal"></button>  
      </div>  
      <div class="modal-body">  
        <form method="post" action="removeap.php"> 
          <div class="form-group">  
		   <input name="sid" value="'.$username.'" style=" border-style: none  " readonly>
            <p>Are you sure you want to Cancel the training request?</p>  
          </div>  
          
      </div>  
      <div class="modal-footer">  
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>  
        <button type="submit" class="btn btn-primary">Done</button>  
      </div> </form> 
    </div>  
  </div>  
  </div> 
 <br><br>  ';
} $card=$card.' </div> 
 </div>
 </div>';		
}}
if($flag=="0"){		
$sql = "SELECT * FROM company ";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {		
	$card=$card.'<section class="py-5 text-center container"> 
    <div class="row py-lg-5" style="background-color:#eeeeee;"> 
      <div class="col-lg-6 col-md-8 mx-auto"> 
      <h1>COMPANY</h1> 
      <p> 
      Click to apply for training at the company. 
      </p> 
    </div> 
    </div> 
  </section> 
	<div class="album py-5 bg-body-tertiary">
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">	
			
	';
	while($row = mysqli_fetch_assoc($result)) {
		
		
$card=$card.' <div class="col ">  
    <div class="card" style="width: 20rem;">  
      <img src="img/CMP.png" class="card-img-top" alt="Chicago Skyscrapers"/>  
       <form method="post" action="appaly.php">
      <ul class="list-group list-group-light list-group-small"> 
        <li class="list-group-item px-4">Name:<input name="cname" value="'.$row["Name"].'"  style=" border-style: none  " readonly ></li>  
        <li class="list-group-item px-4">Phone Number: '.$row["PhoneNumber"].'</li>  
  <li class="list-group-item px-4">Address: '.$row["Address"].'</li>  
  <li class="list-group-item px-4">Email: '.$row["Email"].'</li>  
      </ul>  
   
      <div class="card-body ">  
        <button class="btn btn-dark " data-bs-toggle="modal" data-bs-target="#m">Apply</a>  
      </div>  
 
  </div>  
<!-- Modal -->  
<div id="m" class="modal">  
  <div class="modal-dialog">  
    <div class="modal-content">  
      <div class="modal-header">  
        <h5 class="modal-title">Applay </h5>  
        <button class="btn-close" data-bs-dismiss="modal"></button>  
      </div>  
      <div class="modal-body">  
          <div >
              <input name="sid" value="'.$username.'" style=" border-style: none  " readonly>		  
             <p>Are you sure you want to apply for this company?</p>  
          </div>  
          
      </div>  
      <div class="modal-footer">  
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>  
        <button type="submit" class="btn btn-primary">Yes</button>  
		</form>
      </div>  
    </div>  
  </div>  
  </div> 
<br><br> 
<!--END  APLLAY-->
';
 } 
 $card=$card.' </div> 
 </div>
 </div>';
}}}

mysqli_close($conn);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Home Page</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js">

    </script>

</head>

<body>
       <!-- navbar -->
    <nav class="navbar navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Student </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">

            </ul>
            <form class="d-flex mt-3" role="search">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-light" type="submit">Search</button>
            </form>

            <div class="offcanvas offcanvas-start text-white   bg-dark " tabindex="-1" id="offcanvasDarkNavbar"
                aria-labelledby="offcanvasDarkNavbarLabel">
                <div class="offcanvas-header">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-header">

                    <div class="card-body text-center">
                        <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Student</h5><br>
                        <div class="mt-3 mb-4">
                            <img src="img/ddd.png" class="rounded-circle img-fluid" style="width: 100px;" />
                        </div>
                        <h4 class="mb-2"><?php echo $username; ?></h4>

                    </div>

                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="Studhome.php">Home Page</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="StdProfile.php"> Student Profile </a>
                        </li>
						<li class="nav-item">
                            <a class="nav-link" href="ApplyTraining.php">Apply for training </a>
                        </li>
						<li class="nav-item">
                            <a class="nav-link" href="Studstatus.php">My status </a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                More
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark">
                                <li><a class="dropdown-item" href="STchangepass.php">Change Password</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="StudSignout.php">Sign out</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- End nav -->

   



<!-- COMPANYS -->
<?php

if ($card == " "){

echo "<div class='container'>
<div class='alert alert-warning alert-dismissible fade show' role='alert'>
  <strong>There are no current company ! </strong>
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div></div>";

}else{

echo $card ;

}
?>
<!--END COMPANYS -->
 <br><br><br> <br><br><br> 






  
  
  
  
  
  
  
  
  
        <!-- Footer -->

        <footer class="text-center text-white w-100" style="background-color: black;">
            <!-- Grid container -->
            <div class="container p-4 pb-0 w-100">
                <section class="w-100">
                    <p class="d-flex justify-content-center align-items-center">
                        <span class="me-3">Register for free</span>
                        <button type="button" class="btn btn-outline-light btn-rounded">
                            Sign up!
                        </button>
                    </p>
                </section>
            </div>
            <!-- Grid container -->

            <!-- Copyright -->
            <div class="text-center p-3 w-100" style="background-color: rgba(0, 0, 0, 0.2);">
                © 2023 Copyright:
                <a class="text-white" href="#">TrainingCompanies.com</a>
            </div>
            <!-- Copyright -->
        </footer>


        <!-- footer-->



</body>

</html>