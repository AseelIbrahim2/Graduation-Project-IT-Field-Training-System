<?php
error_reporting(0);
session_start();

// Check if user is not logged in, then redirect to login page
if (!isset($_SESSION['UserName'])) {
    header('Location: Cmplogin.php');
    exit();
}

// Fetch username from session
$UserName = $_SESSION['UserName'];

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (isset($_POST['btn_save'])) {
    $status = $_POST['status'];
    $student_id = $_GET['idd'];
    
    // Handling file upload
    $upload_dir = 'uploads/';
    $file_name = basename($_FILES['file']['name']);
    $target_file = $upload_dir . $file_name;
    $file_type = pathinfo($target_file, PATHINFO_EXTENSION);

    // Allow only PDF files
    if($file_type != "pdf") {
        echo "Sorry, only PDF files are allowed.";
        exit();
    }

    // Check if file was uploaded without errors
    if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
        // Insert into database
        $sql = "INSERT INTO `report`(`student_id`, `Report`, `status`) VALUES ('$student_id', '$target_file', '$status')";
        mysqli_query($conn, $sql);
        echo "The file ". htmlspecialchars($file_name). " has been uploaded.";
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}

$sql = "SELECT * FROM students WHERE idd='{$_GET['idd']}'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Reports</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .textarea-tall {
            height: 200px;
        }
        .custom-hr {
            border: none;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }
        .form-label {
            text-align: left;
        }
    </style>
</head>
<body>


<section class="vh-100" style="background-color: #eeeeee">
    <br>
    <center>
        <div class="card w-50 h-80 " style="border-radius:1rem;">
            <div class="card-header-center bg-light " style="border-radius: 1rem;">
                <h1 class="text-center" style="font-family: cursive;">Student Report</h1>
            </div>
            <div class="card-body-center p-4 p-lg-4 text-black">
                <form method="post" action="" class="form-inline my-2 my-lg-0 p-5" enctype="multipart/form-data">
                    <div data-mdb-input-init class="form-outline mb-4 text-start">
                        <label class="form-label " style='font-family:cursive'>Student Name :</label>
                        <input type="text" value="<?php echo $row['Name']; ?>" style="font-family:cursive; border-style:none" readonly></input>
                    </div>
                    <hr class="custom-hr">
                    <div data-mdb-input-init class="form-outline mb-4 text-start">
                        <label class="form-label " style='font-family:cursive'>University ID :</label>
                        <input type="text" name="stid" value="<?php echo $row['ID']; ?>" style="font-family:cursive; border-style:none" readonly></input>
                    </div>
                    <hr class="custom-hr">
                    <div data-mdb-input-init class="form-outline mb-4 text-start">
                        <label class="form-label " style='font-family:cursive'>Specialization :</label>
                        <input type="text" value="<?php echo $row['Specialization']; ?>" style="font-family:cursive; border-style:none" readonly></input>
                    </div>
                    <hr class="custom-hr">
                    <div data-mdb-input-init class="form-outline mb-4 text-start">
                        <label class="form-label " style='font-family:cursive'>Status:</label>
                        <select name="status" class="select " aria-label="Default select example" style="font-family:cursive;">
                        <option value="In progress">In progress</option>
                        <option value="In progress">In progress</option>
                        <option value="In progress">In progress</option>
                        </select>
                    </div>
                    <hr class="custom-hr">
                    <div class="form-outline mb-4 text-start">
                        <label class="form-label " style='font-family:cursive'>Upload Report (PDF):</label>
                        <input type="file" name="file" accept=".pdf" class="form-control" style="font-family:cursive;">
                    </div>
                    <hr class="custom-hr">
                    <div class="form-submit-btn">
                        <a href="Showstud.php" class="btn btn-dark">Back</a>
                        <button type="submit" class="btn btn-dark" name="btn_save">Send to the coordinator</button>
					<br>
					<br>
					 <a href="view_Report.php?idd=<?php echo $row['idd'] ?>" class="btn btn-dark">
                            view Report
                            </a>
                    </div>
                </form>
            </div>
        </div>
    </center>
</section>


</body>
</html>
