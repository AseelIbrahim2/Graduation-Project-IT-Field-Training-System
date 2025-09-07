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

$jobid=$_POST['jobid'];
$pass=$_POST['cpasswordd'];
$uname=$_POST['cusername'];


$sql =" UPDATE  coordinator  SET   username='$uname' , Passw='$pass'  WHERE JobID='$jobid' ";

if (mysqli_query($conn , $sql)) {
	echo"<br>";
header('Location:coordinator.php?$Result=');
	exit;
echo"<br>";
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}


mysqli_close($conn);
?>