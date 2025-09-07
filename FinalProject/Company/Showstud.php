<?php
error_reporting(0);
session_start();

$servername = "localhost";
$username = "root";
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

    // Check if user is not logged in, then redirect to login page
    if (!isset($_SESSION['UserName'])) {
        header('Location: Cmplogin.php');
        exit();
    }

    // Fetch username from session
    $UserName = $_SESSION['UserName'];

    $tableData = "";

    $sql = "SELECT * FROM company WHERE UserName='$UserName'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $Name = $row["Name"];
        }
    }

    $sql = "SELECT * FROM students WHERE company='$Name' AND Request='Accept'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $tableData = $tableData . '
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
        <form method="post" action="Showreport.php" enctype="multipart/form-data">
        <table class="table  align-middle mb-0 bg-white">
            <thead class="bg-light text-center">
                <tr>
                    <th>Student</th>
					<th>Coordinator</th>
                    <th>ID</th>
                    <th>Report</th>
                </tr>
        ';
        while ($row = mysqli_fetch_assoc($result)) {

         $img=$row["image"];
            // Modified the code to echo PHP variables within the HTML
            $tableData .= "<tbody>
    <tr>
      <td>
        <div class='d-flex align-items-center text-center'>  
        <img src='../Student/".$img."' style='width: 50px; height: 50px' class='rounded-circle'/>
          <center>
           <p class='fw-normal m-2 text-center'> " . $row["Name"] . "</p>
            <p class='fw-normal m-2 text-center'>AABU</p>
          </center>
        </div>
      </td>
	  <td>
       <center>
		
          ". $row["Coordinator"] . "
       </center>
      </td>
      <td><center>
        " . $row["ID"] . "
		</center>
      </td>
      <td>
    <center>
            <input type='hidden' name='stdn' value='" . $row['Name'] . "'>
            <!-- Add a hidden input field with a unique value for each student -->
            <input type='hidden' name='student_id' value='" . $row['ID'] . "'>
            <a href='Showreport.php?idd={$row['idd']}' class='btn btn-dark'>
        Add Report
            </a>
    </center>
</td>

    </tr>
    </tbody>";
        }
        $tableData .= "</table></form></div>";
    }
}

mysqli_close($conn);
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <title>Show Students</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
         * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "poppins", sans-serif;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    .table thead th {
        font-weight: bold;
        vertical-align: top;
    }

    .table tbody td {
        font-weight: normal;
        color: #000; /* Adjust the color as needed */
    }

    .table tbody tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .wrapper {
        font-size: 36px;
        text-align: center;
        color:
color: #ff3333;
    }

    .wrapper .input-box {
        position: relative;
        width: 100%;
        height: 50%;
        margin: 30px 0;
    }

    .input-box input {
        width: 100%;
        height: 100%;
        background: transparent;
        border: none;
        outline: none;
        border: 2px solid rgba(211, 205, 208, 0.8);
        border-radius: 40px;
        font-size: 16px;
        color: #ff3333;
        padding: 20px 45px 20px 20px;
    }

    .input-box input::placeholder {
        color: #ff3333;
    }

    .input-box i {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 20px;
    }

    .remember-forgot {
        display: flex;
        justify-content: space-between;
        font-size: 14.5px;
        margin: -15px 0 15px;
    }

    .remember-forgot label input {
        accent-color: #ff3333;
        margin-right: 3px;
    }

    .remember-forgot a {
        color: #ff3333;
        text-decoration: none;
    }

    .remember-forgot a:hover {
        text-decoration: underline;
    }

    .button {
        width: 100%;
        height: 45px;
        background: #fff;
        border: none;
        outline: none;
        border-radius: 40px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 1);
        cursor: pointer;
        font-size: 16px;
        color: #ff3333;
        font-weight: 600;
    }

    .register-link {
        font-size: 14.5px;
        text-align: center;
        margin: 20px 0 15px;
    }

    .register-link p a {
        color: #ff3333;
        text-decoration: none;
        font-weight: 600;
    }

    .register-link p a:hover {
        text-decoration: underline;
    }
  
    </style>
	
	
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
                        <a href="http://localhost/FinalProject/index.php" class="nav-link smoothScroll">Home</a>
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
    
 <br><br><br>
    
    <!-- End nav -->
  

    <!-- Students -->

    <?php

if ($tableData == ""){
echo "<br><br>";
echo "<div class='container'>
<div class='alert alert-warning alert-dismissible fade show' role='alert'>
  <strong>There are no current student interns ! </strong>
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div></div>";
echo "<br><br><br><br><br><br><br><br><br><br><br>";
}else{

echo $tableData ;
echo "<br><br>";
}
?>

    <!-- end Students -->
    <br><br><br> <br><br><br> 


    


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