<?php

function Password($length = 16) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ01234567890123456789';
    $numChars = strlen($chars);
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $index = rand(0, $numChars - 1);
        $password .= $chars[$index];
    }
    return $password;
}

$pass = Password(16);


?>

<?php
function test_input($data) {
$data = trim($data);
$data = stripslashes($data);
$data = htmlspecialchars($data);
return $data;
}
if($_SERVER["REQUEST_METHOD"]=="POST"){
	$Result=test_input($_REQUEST['Result']);
	echo $Result;
	echo"<br>";
}
?>
<?php

session_start();

// Check if user is not logged in, then redirect to login page
if (!isset($_SESSION['Username'])) {
    header('Location: Aminlogin.php');
    exit();
}

// Fetch username from session
$Username = $_SESSION['Username'];


?>

<?php
$servername = "localhost";
$username = "root";
$pas = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername,$username,$pas,$dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
	
	
$flag="0";
$card="";

$sql1 = "SELECT * FROM  coordinator WHERE Username ='coordinator@ex.com'";
$result1 = mysqli_query($conn, $sql1);
if (mysqli_num_rows($result1) > 0) { 
$flag="1";	
if($flag=="1"){
$card='<section class="py-5 text-center container">
    <div class="row py-lg-5" style="background-color:#030303;">
      <div class="col-lg-6 col-md-8 mx-auto">
      <h3 style="color: #f9f9f9;" >coordinator</h3>
      <p style="color: darkred;">
       Click to remove a coordinator.
      </p>
    </div>
    </div>
  </section>
   <div class="album py-5 bg-body-tertiary">
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">';
	
while($row = mysqli_fetch_assoc($result1)) {
$img=$row["image"];	
$card=$card.'
<!-- members -->
	 <!-- card --> 
<div class="col">  
    <div class="card" style="width: 20rem;">  
      <img src="../Coordinator/'.$img.'" class="card-img-top w-80 h-80" alt="Chicago Skyscrapers"/>  
       
      <ul class="list-group list-group-light list-group-small">  
        <li class="list-group-item px-4"><b>Name:</b> '.$row["FullName"].'</li>  
        <li class="list-group-item "><b>Job Number:</b>'.$row["JobID"].'</li>  
        <li class="list-group-item "><b>User Name:</b>'.$row["username"].'</li>
		<li class="list-group-item "><b>Password:</b>'.$row["Passw"].'</li>
      </ul>  
   <div>  
      <div class="card-body ">   
        <button class="btn btn-danger " data-bs-toggle="modal" data-bs-target="#r">Remove</button>  
      </div>  
   </div>  
    </div>  
  </div>  
  <!-- Modal Remove--> 
  <div id="r" class="modal">  
  <div class="modal-dialog">  
    <div class="modal-content">  
      <div class="modal-header">  
        <h5 class="modal-title"><b>Rmove  Account</b></h5>  
        <button class="btn-close" data-bs-dismiss="modal"></button>  
      </div>  
      <div class="modal-body">  
        <form  action="deletcoracount.php" method="post">  
		<div class="form-group">  
            <label for="inputEmail"><b>Job ID</b></label>  
            <input type="Number" name="jid" value="'.$row["JobID"].'" readonly  style=" border-style: none; text-align:center;" >  
          </div>  
	<br>
       
<div class="modal-footer">  
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>  
        <button type="submit" class="btn btn-primary">Done</button>  
      </div> 			

        </form>  
      </div>  
       
    </div>  
  </div>  
  </div>
  <!--end card-->
  

';
}
$card=$card.' </div> 
 </div>
    </div>
<!--end members-->
';
}}
if($flag=="0"){
$sql = "SELECT * FROM  coordinator WHERE username!='coordinator@ex.com'";
$result = mysqli_query($conn, $sql);

	if (mysqli_num_rows($result) > 0) {

	$card='<section class="py-5 text-center container">
    <div class="row py-lg-5" style="background-color:#030303;">
      <div class="col-lg-6 col-md-8 mx-auto">
      <h3 style="color: #f9f9f9;">Department members</h3>
      <p style="color: darkred;">
          Click to Assigned a coordinator.
        </p>
    </div>
    </div>
  </section>
   <div class="album py-5 bg-body-tertiary">
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">';
	
while($row = mysqli_fetch_assoc($result)) {
$img=$row["image"];		
$card=$card.'
<!-- members -->
	 <!-- card --> 
<div class="col">  
    <div class="card" style="width: 20rem;">  
      <img src="../Coordinator/'.$img.'" class="card-img-top w-80 h-80" alt="Chicago Skyscrapers"/>  
       
      <ul class="list-group list-group-light list-group-small">  
        <li class="list-group-item px-4"><b>Name:</b> '.$row["FullName"].'</li>  
        <li class="list-group-item "><b>Job Number:</b>'.$row["JobID"].'</li>  
        
      </ul>  
   <div>  
      <div class="card-body ">  
        <button  type="button" class="btn btn-dark " data-bs-toggle="modal" data-bs-target="#m'.$row["id"].'">Assigned as coordinator</a>  
          
      </div>  
   </div>  
    </div>  
  </div>  
<!-- Modal Add -->  
<div id="m'.$row["id"].'" class="modal">  
  <div class="modal-dialog">  
    <div class="modal-content">  
      <div class="modal-header">  
        <h5 class="modal-title"><b>Create Account</b></h5>  
        <button class="btn-close" data-bs-dismiss="modal"></button>  
      </div>  
      <div class="modal-body">  
        <form  action="creatcoracount.php" method="post">  
		<div class="form-group">  
            <label for="inputEmail"><b>Job ID: </b></label>  
            <input type="Number" name="jobid" value="'.$row["JobID"].'" readonly  style=" border-style: none; " >  
          </div>  
	
          <div class="form-group">  
            <label for="inputEmail"><b>User name:</b></label>  
			<input type="text"   name="cusername" value="coordinator@ex.com"  style="border-style: none;"> 
             
          </div>  
          <div class="form-group">  
            <label for="inputPassword"><b>Password</b></label>  
            <input type="password" class="form-control" value="'.$pass.'" name="cpasswordd" placeholder="Enter Password">  
			<div class="modal-footer">  
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>  
        <button type="submit" class="btn btn-primary">Done</button>   </form> 
      </div>
          </div>  
        
      </div>  
        
    </div>  
  </div>  
  </div> 
 
  <!--end card-->
';
}
$card=$card.' </div> 
 </div>
    </div>
<!--end members-->
';
}	
	
	
}	
}


mysqli_close($conn);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Appoint a Coordinator</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js">

</script>


<link rel="apple-touch-icon" sizes="76x76" href="admin/assets/img/apple-icon-hlf.png">
     <link rel="icon" type="image/png" href="admin/assets/img/apple-icon-hlf.png">
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=Edge">
     <meta name="description" content="">
     <meta name="keywords" content="">
     <meta name="author" content="">
     <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

     <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="css/font-awesome.min.css">
     <link rel="stylesheet" href="css/aos.css">
     <link rel="stylesheet" href="css/style.css">
     
     <!-- MAIN CSS -->
     <link rel="stylesheet" href="css/tooplate-gymso-style.css">
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
	 
	<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
        .dropdown-menu {
            background-color: #000000; /* black background */
        }
        .dropdown-menu .dropdown-item {
            color: #ffffff; /* white text */
        }
        .dropdown-menu .dropdown-item:hover {
            background-color: #343a40; /* darker background on hover */
        }
    </style>
	 
</head>
<body>

<!-- MENU BAR -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">

            <a class="navbar-brand" href="#">IT Field Training</a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-
            target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-lg-auto">
				<li class="nav-item">
                        
                    </li>
					
					<li class="nav-item">
                        <a href="http://localhost/FinalProject/index.php"  class="nav-link smoothScroll">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="coordinator.php" class="nav-link smoothScroll">Coordinator
						</a></li>
						<li class="nav-item">
                        <a href="addcoor.php" class="nav-link smoothScroll">Add Coordinator</a>
                    </li>

                    <li class="nav-item">
                        <a href="Studentrepo.php" class="nav-link smoothScroll">Students Reports</a>
                    </li>

                    <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> <?php echo $Username ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="changepass.php">Change Password</a></li>
                        <li><a class="dropdown-item" href="AdminSignout.php">Signout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    </nav>
    
 
    
    <!-- End nav -->






 


 <!-- members -->
 
 

<?php


echo "<br><br>";
echo $card ;
echo "<br><br>";

?>






 <!--end members -->
	
	
	






 <!-- Footer -->
    <footer class="text-center text-white w-100" style="background-color: black;">
     <footer class="site-footer">
          <div class="container">
               <div class="row">

                    <div class="ml-auto col-lg-4 col-md-5">
                        <p class="copyright-text">Copyright &copy; 2024 IT Field Training.</p>
                    </div>

                    <div class="d-flex justify-content-center mx-auto col-lg-5 col-md-7 col-12">
                        <p class="mr-4">
                            <i class="fa fa-envelope-o mr-1"></i>
                            <a href="#">info@ITFieldTraining.com</a>
                        </p>
                        <p><i class="fa fa-phone mr-1"></i> (+962) 786290968</p>
                    </div>
                    
               </div>
          </div>
     </footer>

    <!-- footer-->
	
	

	</body>
	</html>
	
	


	