<?php
session_start();

// Check if user is not logged in, then redirect to login page
if (!isset($_SESSION['UserName'])) {
    header('Location: Cmplogin.php');
    exit();
}

// Fetch username from session
$UserName = $_SESSION['UserName'];

?>
<?php
$servername = "localhost";
$Username = "root";
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername,$Username,$password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
	
	


$sql = "SELECT * FROM  company WHERE UserName ='$UserName'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) { 
while($row = mysqli_fetch_assoc($result)) {	
 
 $Name=$row["Name"];
 $imge= $row["image"];
   if (strlen($imge) > 0){
	   $img='<img src="'.$row['image'].'"alt="avatar"
              class=" img-fluid w-50 h-50 " > ';	
				  
             
                }else{
			 $img='
			 <i class="bi bi-person-circle"></i> 
			 ';
				}
         
	 $PhoneNumb=$row["PhoneNumber"]; 
              if (strlen($PhoneNumb) > 0){
				   $PhoneNumber='<input  name="phnum" value="'.$row["PhoneNumber"].'" style="border-style:none"></input>';
             
                }else{
					 $PhoneNumber='<input  name="phnum"  style="border-style:none"></input>';
				}	
                $Emai=$row["Email"]; 
                if (strlen($Emai) > 0){
				   $Email='<input  name="Email" value="'.$row["Email"].'" style="border-style:none"></input>';
             
                }else{
					 $Email='<input  name="Email"  style="border-style:none"></input>';
				}	
                $Addre=$row["Address"]; 
                 if (strlen($Addre) > 0){
				   $Address='<input  name="Address" value="'.$row["Address"].'" style="border-style:none"></input>';
             
                }else{
					 $Address='<input  name="Address"  style="border-style:none"></input>';
				}	
}}
}	



mysqli_close($conn);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Company Profile</title>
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


<!-- navbar -->
		 
		 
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
                        <a href="CProfile.php" class="nav-link smoothScroll">Profile
						</a>

                    <li class="nav-item">
                        <a href="ARST.php" class="nav-link smoothScroll">Student Training Requests</a>
                    </li>
					
                    <li class="nav-item">
                        <a href="Showstud.php" class="nav-link smoothScroll">Add student reports</a>
                    </li>
                    
                    <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> <?php echo $UserName ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="Cmpchangepass.php">Change Password</a></li>
                        <li><a class="dropdown-item" href="CmpSignout.php">Signout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    </nav>
    
 
    
    <!-- End nav -->





    

<!-- company Profile-->

<section style="background-color:#f3f6f4;">
<br><br><br><br><br>

  <div class="container py-5">
  <h2 style="text-align:center; font-family:cariour; padding-top:20px"> Company Profile</h2>  
    </div>
    <div class="row">
      <div class="col-lg-4">
        <div class="card mb-4">
          <div class="card-body text-center">
		  <div>
          <?php echo $img; ?><br>
		  <br>
			<button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#r">Update photo</button>
			</div>
          </div>
        </div>

        </div>
		
		
      <div class="col-lg-8">
	 
        <div class="card mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-sm-3">
			  <form method="post" action="uppro.php">
                <p class="mb-25">Name</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $Name ; ?></p>
              </div>
            </div>
			<hr>
            <div class="row">
              <div class="col-sm-3">
                <p class="mb-25">Address</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $Address; ?></p>
              </div>
            </div>
			  
			<hr>
            <div class="row">
              <div class="col-sm-3">
                <p class="mb-25">Email</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $Email; ?></p>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-3">
                <p class="mb-25">Phone</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"> <?php echo $PhoneNumber; ?></p>
              </div>
            </div>
			<div class="row">
			<div class="col-sm-9">
                <p class="mb-25"></p>
              </div>
			  <div class="col-sm-3">
			<button class="btn btn-dark" type="submit">Update profile</button>
              </div ></div>
           
           
            
             
  </div>
  </div>
  </div></div></form>
  <br><br><br><br>
</section>
<!-- End company Profile-->
<!-- Modal add ph--> 
  <div id="r" class="modal">  
  <div class="modal-dialog">  
    <div class="modal-content">  
      <div class="modal-header">  
        <h5 class="modal-title"><b>Update photo</b></h5>  
        <button class="btn-close" data-bs-dismiss="modal"></button>  
      </div>  
      <div class="modal-body">  
       <form method="post" action="upload.php" enctype="multipart/form-data" >  
	    <?php echo $img; ?><br><br>
		<div class="form-group">  
            <label for="inputEmail"><b>Add a new photo:</b></label> 
       <input type="file" class="form-control"  name="photo" id="photo" ></input><br>			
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
 <!-- Modal add ph--> 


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