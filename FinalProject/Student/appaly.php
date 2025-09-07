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

$stid=$_POST['sid'];
$compname=$_POST['cname'];



$sql =" UPDATE  students  SET   company='$compname', Status='Request' WHERE ID='$stid' ";

if (mysqli_query($conn , $sql)) {
	echo"<br>";
header('Location:ApplyTraining.php?$Result=');
	exit;
echo"<br>";
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}


mysqli_close($conn);
?>

