
<?php
$servername = "localhost";
$Username = "root";
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername,$Username,$password, $dbname);

if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}else{
	
	
$stdid=$_GET['stdid'];
$btn=$_GET['btn'];

 if($btn=='Accept'){
$sql ="UPDATE  students SET Request='Accept'
WHERE ID='$stdid'";
if (mysqli_query($conn , $sql)) {
	echo"<br>";
header('Location:ARST.php?$Result=');
	exit;
echo"<br>";
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
 }else if($btn=='Reject'){
$sql ="UPDATE students SET Request='Reject' , company=''
WHERE ID='$stdid'";
if (mysqli_query($conn , $sql)) {
	echo"<br>";
header('Location:ARST.php?$Result=');
	exit;
echo"<br>";
} else {
echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
}else if($btn=='Show Profile'){

header('Location: ShowstPr.php?data=' . urlencode($stdid));
	exit;

}





}


mysqli_close($conn);



?>