<?php
$servername = "localhost";
$username = "root"; // Changed to lowercase
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
  

    function test_input($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    session_start();

    // Check if user is not logged in, then redirect to login page
    if (!isset($_SESSION['UserName'])) { 
        header('Location: Cmplogin.php');
        exit();
    }

    // Fetch username from session
    $UserName = $_SESSION['UserName']; 
    
$tableData=" ";
    
    
    $sql = "SELECT * FROM company WHERE UserName='$UserName'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $Name = $row["Name"];
        } }
    
     $sql = "SELECT * FROM students WHERE company='$Name' AND Request='Request' ";
        $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
		$tableData=$tableData.'
		 <br><br>
    <div class="container">
        <section class="py-5 text-center container">
            <div class="row py-lg-3" style="background-color:#030303;">
                <div class="col-lg-4 col-md-4 mx-auto">
                    <h1 style="color: #f9f9f9;">Students</h1>
                    <p style="color: darkred;">
                      Current students
                    </p>
                </div>
            </div>
        </section>
        <br><br><br>
        <table class="table  align-middle mb-0 bg-white">
            <thead class="bg-light text-center">
                <tr>
                    <th>Student</th>                    
                    
					<th>Coordinator</th>
					<th>Show Profile</th>
                    <th></th>
                    
                </tr>
		';
        while ($row = mysqli_fetch_assoc($result)) {
			
            $img=$row["image"];
            
             
         
	$tableData=$tableData."<tbody>
    <tr>
	<form method='get' action='ACstd.php'>
      <td>
        <div class='d-flex align-items-center text-center'>	
		<img src='../Student/".$img."' style='width: 50px; height: 50px' class='rounded-circle'/>
          <div class='ms-3'>
<p class='fw-normal mb-1 text-center'>".$row["Name"]."</p>
 <input class='fw-normal mb-1 text-center' value='".$row["ID"]."' name='stdid' style='border-style:none' onlyread>
          </div>
        </div>
      </td>
	   
					
	   
              
					
					 
                     <td>
					<center>
                       <p class='fw-normal mb-1 text-center'>".$row["Coordinator"]."</p>
						</center>
                    </td>
					<td>
					<center>
                       <button type='submit' name='btn' class='btn  btn-dark' value='Show Profile'>Show Profile</button>
						</center>
                    </td>
					 
                    <td>
					<center>
                       <button type='submit' name='btn' class='btn  btn-dark' value='Accept'>Accept</button>
					   <button type='submit' name='btn' class='btn  btn-dark' value='Reject'>Reject</button>
					   </center>
                    </td></form>
                  
                </tr>
	  ";
           
        }
		$tableData=$tableData."</tbody></table></div>";
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Student Requests</title>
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


      <br><br><br>
        <!-- Students -->

<?php

if ($tableData == " "){
echo "<br><br>";
echo "<div class='container'>
<div class='alert alert-warning alert-dismissible fade show' role='alert'>
  <strong>There are no current student interns ! </strong>
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div></div>";
echo "<br><br>";
}else{
	echo "<br><br>";
echo $tableData ;
echo "<br><br>";
}
?>

        <!-- end Students -->
        <br><br><br> <br><br><br> <br><br><br> <br><br><br> <br><br><br> <br><br><br> <br><br><br> <br><br><br> <br><br><br>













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