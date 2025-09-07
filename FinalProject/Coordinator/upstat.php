
<?php
$servername = "localhost";
$Username = "root";
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername,$Username,$password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
	
	
$stdid= $_POST['stdid'];	
$company = $_POST['company'];	
		
	
	
	
	
$sql = "UPDATE students SET company ='$company', Request='Request'  WHERE ID ='$stdid'";
$result = mysqli_query($conn, $sql);
if (mysqli_query($conn , $sql)) {
	echo"<br>";
header('Location:addcompany.php?$Result=');
	exit;
echo"<br>";
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);

}}


mysqli_close($conn);



?>