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
session_start();

// Check if user is not logged in, then redirect to login page
if (!isset($_SESSION['ID'])) {
    header('Location: Studlogin.php');
    exit();
}

// Fetch username from session
$username = $_SESSION['ID'];



$Interest=$_POST['Interest'];
$Address=$_POST['Address'];
$phnum=$_POST['phnum'];


$sql =" UPDATE  students  SET  Address='$Address' , PhoneNumber='$phnum', Interest='$Interest'    WHERE    ID='$username'";

if (mysqli_query($conn , $sql)) {
	echo"<br>";
header('Location:StdProfile.php?$Result=');
	exit;
echo"<br>";
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}


mysqli_close($conn);
?>