<?php
$servername = "localhost";
$Username = "root";
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername, $Username, $password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
$card=" ";

function test_input($data) {
$data = trim($data);
$data = stripslashes($data);
$data = htmlspecialchars($data);
return $data;
}
$tableData=" ";
$cmop="";

$sql1 = "SELECT * FROM company";
$result1 = mysqli_query($conn, $sql1);
if (mysqli_num_rows($result1) > 0) {
	while ($row = mysqli_fetch_assoc($result1)) {
	
	$cmop=$cmop."
	 <option >".$row["Name"]."</option>
	";
	
	
}}
	
	
	

$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);


if (mysqli_num_rows($result) > 0) {
		$tableData=$tableData.'<section class="py-5 text-center container">
    <div class="row py-lg-5" style="background-color:#030303;">
      <div class="col-lg-6 col-md-8 mx-auto">
      <h1 style="color: #f9f9f9;">Students</h1>
     
    </div>
    </div>
  </section>';
	
$tableData=$tableData."<section><div class='container'>
<table class='table align-middle mb-0 bg-white'>
  <thead class='bg-light text-center'>
    <tr>
       <th>Student</th>
	   <th>Address</th>
	   <th>Interest</th>
       <th>ID</th>
	   <th>Company</th>
    </tr>
  </thead>
";

while ($row = mysqli_fetch_assoc($result)) {
	$company=$row["company"];
              if (strlen($company) <= 0){
				   $company="<center>
					<select class='fw-normal mb-1 text-center'  name='company'   >
					".$cmop."
					</select>
                       <button type='submit' class='btn  btn-dark'>Add company</button>
					   </center>";
             
                }
                 else  { 
            $company="<center>
                            <p class='fw-normal mb-1 text-center'>".$row["company"]."</p>
                        </center>";
             }
			
          $img=$row["image"];
	$tableData=$tableData."<tbody>
    <tr>
	
      <td>
        <div class='d-flex align-items-center text-center'>	
		<img src='../Student/".$img."' style='width: 50px; height: 50px' class='rounded-circle'/>
          <div class='ms-3'>
<input class='fw-normal mb-1 text-center' value='".$row["Name"]."' name='stdn' style='border-style:none' onlyread>
<p class='fw-normal mb-1 text-center'>".$row["Specialization"]."</p>
          </div>
        </div>
      </td>
	    <td>
                        <center>
                            <p class='fw-normal mb-1 text-center'>".$row["Address"]."</p>
                        </center>
                    </td>
	    <td>
                        <center>
                            <p class='fw-normal mb-1 text-center'>".$row["Interest"]."</p>
                        </center>
                    </td>
					
	   
              
					<form method='post' action='upstat.php'>
                    <td>
					<center>
                        <input class='fw-normal mb-1 text-center'name='stdid'  value='".$row["ID"]."'  style='border-style:none' onlyread>
						</center>
                    </td>

					 
                    <td>
					".$company."
                    </td></form>
                  
                </tr>
	  ";
           
        }
		$tableData=$tableData."</tbody></table></div>";
    }
}

mysqli_close($conn);
?>



<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){
	$Result=test_input($_REQUEST['Result']);
	echo $Result;
	echo"<br>";
}

session_start();

// Check if user is not logged in, then redirect to login page
if (!isset($_SESSION['username'])) {
    header('Location: Coorlogin.php');
    exit();
}

// Fetch username from session
$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>All Students</title>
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
                        <a href="http://localhost/FinalProject/index.php" class="nav-link smoothScroll">Home</a>
                    </li>
					 <li class="nav-item">
                        <a href="account.php" class="nav-link smoothScroll">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a href="addstd.php" class="nav-link smoothScroll">Add Std
						</a></li>

                    <li class="nav-item">
                        <a href="addcmp.php" class="nav-link smoothScroll">Add Cmp</a>
                    </li>
					
                    <li class="nav-item">
                        <a href="Showstudents.php" class="nav-link smoothScroll">Show Reports</a>
                    </li>
                    <li class="nav-item">
                        <a href="Showcmp.php" class="nav-link smoothScroll">Show Cmp</a>
                    </li>
					<li class="nav-item">
                        <a href="addcompany.php" class="nav-link smoothScroll">Show Std</a>
                    </li>
                    <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> <?php echo $username ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="userDropdown">
					 
                        <li><a class="dropdown-item" href="Cchangepass.php">Change Password</a></li>
                        <li><a class="dropdown-item" href="CoorSignout.php">Signout</a></li>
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
 <br><br><br> <br><br><br> <br><br><br><br><br><br><br><br><br>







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