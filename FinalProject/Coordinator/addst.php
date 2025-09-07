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
if (!isset($_SESSION['username'])) {
    header('Location: Coorlogin.php');
    exit();
}

// Fetch username from session
$cnm= $_SESSION['username'];


     $sql1 = "SELECT * FROM coordinator WHERE username='$cnm'";
    $result1 = mysqli_query($conn ,$sql1);

    if (mysqli_num_rows($result1) > 0) {
        while ($row = mysqli_fetch_assoc($result1)) {
            $cname=$row["FullName"];
        } }



$NAME=test_input($_POST['Name']);
$ID=test_input($_POST['ID']);
$Specialization=test_input($_POST['Specialization']);
$PASS=test_input($_POST['Password']);
$sql ="INSERT INTO students  VALUES ('','$ID','$NAME','$PASS','$Specialization','','0','','$cname','','0','','')";

if (mysqli_query($conn , $sql)) {
	echo"<br>";
header('Location:addcompany.php?$Result=');
	exit;
echo"<br>";
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}


mysqli_close($conn);
?> 