<?php
$servername = "localhost";
$Username = "root";
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername,$Username,$password,$dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
echo "Connected successfully";
echo"<br>";
}
function test_input($data) {
$data = trim($data);
$data = stripslashes($data);
$data = htmlspecialchars($data);
return $data;
}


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


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $photo = $_FILES['photo']['name'];
    $target_dir = "photo/";
    $target_file = $target_dir . basename($photo);

    // التأكد من عدم وجود أخطاء في رفع الصورة
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
        // إدخال معلومات الطالب في قاعدة البيانات
        $sql = "UPDATE coordinator SET  image='$target_file' WHERE UserName='$username' ";
        if ($conn->query($sql) === TRUE) {
          header('Location:account.php?$Result=');
	        exit;
        } else {
            echo "خطأ: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "حدث خطأ أثناء رفع الملف.";
    }
}

mysqli_close($conn);
?>
