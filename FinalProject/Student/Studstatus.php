<?php
session_start();

// Check if user is not logged in, then redirect to login page
if (!isset($_SESSION['ID'])) {
    header('Location: Studlogin.php');
    exit();
}

// Fetch ID from session
$username = $_SESSION['ID'];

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
$imge="";	
 $tableData = "";

    $sql = "SELECT * FROM  students WHERE ID  ='$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) { 
        while ($row = mysqli_fetch_assoc($result)) {  
            $idd = $row["idd"];		
            $Name = $row["Name"];
            $ID = $row["ID"];
            $Mark = $row["Mark"];
            $Coordinator = $row["Coordinator"];
            
            $Company = $row["company"]; 
            // Determine image path based on gender
            $imge= $row["image"];
                 
    }
}
$status='';
  $sql = "SELECT status FROM  report WHERE student_id='$idd'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) { 
        while ($row = mysqli_fetch_assoc($result)) { 
		$status= $row["status"];	
		
		
		
		}



}}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Student Status</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  
  
  <link rel="apple-touch-icon" sizes="76x76" href="admin/assets/img/apple-icon-hlf.png">
     <link rel="icon" type="image/png" href="admin/assets/img/apple-icon-hlf.png">
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=Edge">
     <meta name="description" content="">
     <meta name="keywords" content="">
     <meta name="author" content="">
     <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

   
     
     <!-- MAIN CSS -->
     <link rel="stylesheet" href="css/tooplate-gymso-style.css">
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
	 
	<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.3/font/bootstrap-icons.min.css" rel="stylesheet">
	
  
</head>

<body>
 <!-- navbar -->
	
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
				<li class="nav-item mx-5">
                        
                    </li>
					
					<li class="nav-item mx-3">
                        <a href="http://localhost/FinalProject/index.php" class="nav-link smoothScroll">Home</a>
                    </li>
                    <li class="nav-item mx-3">
                        <a href="StdProfile.php" class="nav-link smoothScroll">My Profile
						</a>

                    <li class="nav-item mx-3">
                        <a href="Studstatus.php" class="nav-link smoothScroll">My status</a>
                    </li>
					
                 
                    <!-- User Dropdown -->
                <li class="nav-item dropdown mx-5">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> <?php echo $Name ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="STchangepass.php">Change Password</a></li>
                        <li><a class="dropdown-item" href="StudSignout.php">Signout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    </nav>
    
 
    
    <!-- End nav -->
    
 
 









<!-- form-->  
  <section class="vh-100" style="background-color: #f4f5f7;"> 
  <div class="container py-5 h-100"> 
    <div class="row d-flex justify-content-center align-items-center h-100"> 
      <div class="col col-lg-6 mb-4 mb-lg-0"> 
        <div class="card mb-3" style="border-radius: .5rem;"> 
          <div class="row g-0"> 
            <div class="col-md-4 gradient-custom text-center text-white bg-dark" 
              style="border-top-left-radius: .5rem; border-bottom-left-radius: .5rem;"> 
              <img src="<?php echo $imge; ?>" 
                alt="Avatar" class="img-fluid rounded-circle my-5" style="width: 80px;" /> 
              <h5><?php echo $Name; ?></h5> 
              <p><?php echo $ID; ?></p> 
              
            </div> 
            <div class="col-md-8"> 
              <div class="card-body p-4"> 
                <h6>Information</h6> 
                <hr class="mt-0 mb-4"> 
                <div class="row pt-1"> 
                  
       
                  <div class="col-6 mb-3"> 
                     <p class="text-muted">Coordinaror:</p> 
                    <p class="text-muted"><?php echo $Coordinator; ?></p> 
                  </div> 
                  <div class="col-6 mb-3"> 
                       <p class="text-muted">Company:</p> 
                    <p class="text-muted"> <?php echo $Company; ?></p> 
                  </div> 
      <h6>Evaluation</h6> 
                <hr class="mt-0 mb-4"> 
       <div class="col-6 mb-3"> 
                    <p class="text-muted">Status:<?php echo $status; ?></p> 
                     
                  </div> 
      <div class="col-6 mb-3"> 
                    <p class="text-muted">Mark: <?php echo $Mark; ?></p> 
                     
                  </div> 
                </div> 
                </div> 
                 
                
               
              </div> 
            </div> 
          </div> 
        </div> 
      </div> 
    </div> 
</section> 
  
 <!-- end form-->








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