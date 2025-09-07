<?php
session_start();

// Check if user is not logged in, then redirect to login page
if (!isset($_SESSION['username'])) {
    header('Location: Coorlogin.php');
    exit();
}

// Fetch username from session
$username = $_SESSION['username'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = test_input($_POST['Name']);
    $id = test_input($_POST['ID']);
    $password = test_input($_POST['Password']);
    $specialization = test_input($_POST['Specialization']);
    $gender = test_input($_POST['gender']);

    // Server-side validation for password
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $password)) {
        header('location:addstd.php?error=Password must be at least 8 characters long and contain both letters and numbers');
        exit();
    }

    // Proceed with storing the student information in the database
    // (Your database code goes here)
}

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Student registration</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width-device-width , initial-scale-1">
    <link href="http://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="http://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "poppins", sans-serif;
    }

    .wrapper {
        width: 500px;
        padding: 70px 50px;
        background: transparent;
        border: 2px solid solid #030303;
        /* background-filter: blur(20px); */
        box-shadow: 0 0 10px rgba(0, 0, 0, 2);
        color: #030303;
        border-radius: 10px;
        height: 800px;

    }

    .wrapper h1 {
        font-size: 36px;
        text-align: center;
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
        color: #030303;
        padding: 20px 45px 20px 20px;
    }

    .input-box input::placeholder {
        color: #030303;
    }

    .input-box i {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 20px;
    }

    .wrapper .remember-forgot {
        display: flex;
        justify-content: space-between;
        font-size: 14.5px;
        margin: -15px 0 15px;
    }

    .remember-forgot label input {
        accent-color: #030303;
        
    }

    .remember-forgot a {
        color: #030303;
        text-decoration: none;
    }

    .remember-forgot a:hover {
        text-decoration: underline;
    }

    .wrapper .button {
        width: 100%;
        height: 45px;
        background: #fff;
        border: none;
        outline: none;
        border-radius: 40px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 1);
        cursor: pointer;
        font-size: 16px;
        color: #030303;
        font-weight: 600;
    }

    .wrapper .register-link {
        font-size: 14.5px;
        text-align: center;
        margin: 20px 0 15px;
    }

    .register-link p a {
        color: #030303;
        text-decoration: none;
        font-weight: 600;
    }

    .register-link p a:hover {
        text-decoration: underline;
    }
	.form-check {
  display: flex;
  align-items: center;
}

.form-check-input {
  margin-right: 10px; 
}
.select {
      
        background: transparent;
        border: 2px solid rgba(211, 205, 208, 0.8);
        border-radius: 40px;
        font-size: 16px;
        color: #030303;
        padding: 20px 20px 20px 20px;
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
	
	
    <script>
        function validateForm() {
            var password = document.getElementById('Password').value;
            var passwordPattern = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/;

            if (!passwordPattern.test(password)) {
                alert('Password must be at least 8 characters long and contain both letters and numbers.');
                return false;
            }
            return true;
        }
    </script>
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
		 

    <!-- add student form -->
    <center>
        <div class="wrapper">
            <form method="post" action="<?php echo htmlspecialchars('addst.php') ?>" onsubmit="return validateForm()">
                <h1 class="display-3">Student registration</h1>
                <div class="input-box">
                    <input type="text" name="Name" id="Name" placeholder="Name" required>
                </div>
                <div class="input-box">
                    <input type="text" name="ID" id="ID" placeholder="Student ID" required>
                </div>
                <div class="input-box">
                    <input type="password" name="Password" id="Password" placeholder="Password" required>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                    <label class="form-check-label" for="flexRadioDefault1" style="text-align:left; font-size:25px"><b>Specialization:</b></label>
                    <select name="Specialization" class="select " aria-label="Default select example">
                        <option value="CS">CS</option>
                        <option value="CIS">CIS</option>
                        <option value="MIS">MIS</option>
                        <option value="CY">CY</option>
						<option value="DSAI">DSAI</option>
                    </select>
                </div>
              
                <br>
                <button type="submit" class="button" name="submit">ADD</button>
                <br>
            </form>
        </div>
    </center>
    <br><br>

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
