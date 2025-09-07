<?php
require 'config.php';
require 'testinput.php';
//require 'header.php';

session_start();

// Check if user is already logged in, then redirect to home page
if (isset($_SESSION['Username'])) {
    header('Location:AdminSignout.php');
    exit();
}




if (isset($_POST['submit'])) {
    if (empty($_POST['Username'])) {
        header('location:Aminlogin.php?error=The User Name is empty');
    } else {
        if (empty($_POST['Passw'])) {
            header('location:Aminlogin.php?error=The Password is empty');
        } else {
            $Username = test_input($_POST['Username']);
            $Passw = test_input($_POST['Passw']);

            //sql statement to insert values
            $sql = mysqli_prepare($conn, 'SELECT * FROM adminn WHERE Username = ? AND Passw = ?');
            $sql->bind_param("ss", $Username, $Passw);
            $sql->execute();
            $result = $sql->get_result();
            if ($result->num_rows == 1) {
                // Fetch user data
                $user_data = $result->fetch_assoc();

                // Start session and set username session variable
                $_SESSION['Username'] = $user_data['Username'];

                // Redirect to home page
                header('location:coordinator.php');
                exit();
            } else {
                header('location:Aminlogin.php?error=Invalid User Name or Password');
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Login</title>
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
        color: #030303;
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

    .remember-forgot {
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
        color: #030303;
        font-weight: 600;
    }

    .register-link {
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
</head> 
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
                        <a href="http://localhost/FinalProject/index.php" class="nav-link smoothScroll">Home</a>
                    </li>

                    
                    
                    
                </ul>

                
            </div>

        </div>
    </nav>
    
 
    <!-- End nav --> 
	
	
<br><br>	


      
    <!-- login -->
    <section class="vh-100" style="background-color: #eeeeee">
        <div class="container py-5 h-100 ">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col col-xl-10">
                    <div class="card" style="border-radius: 1rem;">
                        <div class="row g-0">
                            <div class="col-md-6 col-lg-5 d-none d-md-block">
                                <img src="img/adlogin.jpg" alt="login form" class="img-fluid h-100"
                                    style="border-radius: 1rem 0 0 1rem;" />
                            </div>
                            <div class="col-md-6 col-lg-7 d-flex align-items-center">
                                <div class="card-body p-4 p-lg-5 text-black ">
                                    <form method="post" action="<?php echo htmlspecialchars('Aminlogin.php') ?>">
                                        <div class="d-flex align-items-center mb-3 pb-1">
                                            
                                           <span class="fw-bold mb-1 pb-1  wrapper" style="letter-spacing: 1px;">Admin Login</span>

                                        </div>
                                        <h5 class="fw-normal mb-3 pb-3  wrapper" style="letter-spacing: 1px;">Sign into
                                            your account</h5>
                                        <div class="input-box">
                                            <input type="Username" name="Username" id="Username" placeholder="User Name"
                                                required>
                                            <i class='bx bxs-user'></i>
                                        </div>
                                        <br><br>
                                        <div class="input-box">
                                            <input type="Password" name="Passw" id="Passw" placeholder="Password"
                                                required>
                                            <i class='bx bxs-lock-alt'></i>
                                        </div>
                                        <br>
                                        <div class="pt-1 mb-4">
                                            <button type="submit" class="button" name="submit">Login</button>
                                        </div>
                                        
                                    </form>
                                    <?php
                                    if (isset($_GET['error'])) {
                                        echo '<div class="alert alert-danger" role="alert">' . $_GET['error'] . '</div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				</div>
				</div>
				 </section>
				
				
				
				  <section class="">
				  
				  
				  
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