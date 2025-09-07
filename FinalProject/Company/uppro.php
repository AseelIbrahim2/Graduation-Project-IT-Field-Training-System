<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername,$username,$password,$dbname);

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
session_start();

// Check if user is not logged in, then redirect to login page
if (!isset($_SESSION['UserName'])) {
    header('Location: Cmplogin.php');
    exit();
}

// Fetch username from session
$UName = $_SESSION['UserName'];



$Email=$_POST['Email'];
$Address=$_POST['Address'];
$phnum=$_POST['phnum'];


$sql =" UPDATE  company SET    PhoneNumber='$phnum', Email='$Email', Address='$Address'    WHERE   	UserName='$UName'";

if (mysqli_query($conn , $sql)) {
	echo"<br>";
header('Location:CProfile.php?$Result=');
	exit;
echo"<br>";
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}


mysqli_close($conn);
?>