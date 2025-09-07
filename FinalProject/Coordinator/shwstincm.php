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
if (!isset($_SESSION['username'])) {
    header('Location: Coorlogin.php');
    exit();
}

// Fetch username from session
$username = $_SESSION['username'];



     
	  $cname = $_POST['cname']; 
	 
	 
	 
	 
    $tableData=" ";
    
    
    
     $sql = "SELECT * FROM students WHERE company='$cname'";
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
       
       <div class="album py-5 bg-body-tertiary">
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
		';
        while ($row = mysqli_fetch_assoc($result)) {
			
          $img=$row["image"];
	$tableData=$tableData.'	
	<div class="col">
              <div class="card" style="width: 18rem;">
  <img src="../Student/'.$img.'" class="card-img-top" alt="...">

  <ul class="list-group list-group-flush">
  
    <li class="list-group-item">Name: '.$row["Name"].'</li>
    <li class="list-group-item">University ID:'.$row["ID"].'</li>
	<li class="list-group-item">Interest:'.$row["Interest"].'</li>
  </ul>
  <div class="card-body"> 
   <a href="#" class="btn  btn-outline-primary">About</a>
   
  </div>
</div>

        </div>

	  ';
           
        }
		$tableData=$tableData." </div>
    </div></div>
	
	<div class='col'>
			  <a href='Showcmp.php'>
              <button  class='btn btn btn-dark'>Back</button>
             </a> </div>
	
	
	";
    }
}

mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <title>Student Of The Company</title>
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

    .wrapper {
        font-size: 36px;
        text-align: center;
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
    </nav> <br><br><br><br>
    <!-- End nav -->
		 
              
                   
        </table>
    </div>
    


        <!-- Students -->

<?php

if ($tableData == " "){
echo "<br><br>";
echo "<div class='container'>
<div class='alert alert-warning alert-dismissible fade show' role='alert'>
  <strong>There are no current student  ! </strong>
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div></div>";
echo "<br><br>";
}else{
	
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

    </section>

    <!-- footer-->





</body>

</html>


