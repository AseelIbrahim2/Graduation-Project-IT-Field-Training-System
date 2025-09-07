<?php
require 'config.php';
require 'testinput.php';

session_start();

// Check if user is not logged in, then redirect to login page
if (!isset($_SESSION['Username'])) {
    header('Location: Aminlogin.php');
    exit();
}

// Fetch username from session
$Username = $_SESSION['Username'];

if (isset($_POST['submit'])) {
    if (empty($_POST['Username'])) {
        $_SESSION['error'] = 'The User Name is empty';
        header('location:changepass.php');
        exit();
    } elseif (empty($_POST['Passw'])) {
        $_SESSION['error'] = 'The old password is empty';
        header('location:changepass.php');
        exit();
    } elseif (empty($_POST['newpassw'])) {
        $_SESSION['error'] = 'The new password is empty';
        header('location:changepass.php');
        exit();
    } else {
        $Username = test_input($_POST['Username']);
        $Passw = test_input($_POST['Passw']);
        $newpassw = test_input($_POST['newpassw']);

        // Server-side validation for new password
        if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $newpassw)) {
            $_SESSION['error'] = 'Password must be at least 8 characters long and contain both letters and numbers';
            header('location:changepass.php');
            exit();
        }

        // Check if the old password matches the one in the database for the specific company
        $sql = mysqli_prepare($conn, 'SELECT Passw FROM Adminn WHERE Username = ?');
        $sql->bind_param("s", $Username);
        $sql->execute();
        $result = $sql->get_result();
        $row = $result->fetch_assoc();

        if ($row) {
            // Verify the old password
            if ($Passw === $row['Passw']) { // Compare plain text passwords
                // Update the password for the specific company
                $update_sql = mysqli_prepare($conn, 'UPDATE Adminn SET Passw = ? WHERE Username = ?');
                $update_sql->bind_param("ss", $newpassw, $Username);
                $update_sql->execute();
                header('location:AdminSignout.php?success=Password changed successfully');
                exit();
            } else {
                $_SESSION['error'] = 'Invalid old password';
                header('location:changepass.php');
                exit();
            }
        } else {
            $_SESSION['error'] = 'Invalid username';
            header('location:changepass.php');
            exit();
        }
    }
}
?>






<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
            border: 2px solid #030303;
            box-shadow: 0 0 10px rgba(0, 0, 0, 2);
            color: #030303;
            border-radius: 10px;
            height: 600px;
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
            margin-right: 3px;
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
	
    <script>
        function validateForm() {
            var newPassword = document.getElementById('newpassw').value;
            var passwordPattern = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/;

            if (!passwordPattern.test(newPassword)) {
                alert('Password must be at least 8 characters long and contain both letters and numbers.');
                return false;
            }
            return true;
        }

        window.onload = function() {
            <?php
            if (isset($_SESSION['error'])) {
                echo 'alert("' . $_SESSION['error'] . '");';
                unset($_SESSION['error']);
            }
            ?>
        };
    </script>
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
    <br><br><br>
    <!-- form -->
    <center>
        <div class="wrapper">
            <form method="post" action="<?php echo htmlspecialchars('changepass.php') ?>" onsubmit="return validateForm()">
                <h1 class="display-3">Change Password</h1> <br><br>
                <div class="input-box">
                    <input type="text" name="Username" id="Username" placeholder="User Name">
                </div>
                <div class="input-box">
                    <input type="password" name="Passw" id="Passw" placeholder="Old Password" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>
                <div class="input-box">
                    <input type="password" name="newpassw" id="newpassw" placeholder="New Password" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>
                <button type="submit" class="button" name="submit">Change</button>
            </form>
        </div>
    </center>
    <br><br>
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