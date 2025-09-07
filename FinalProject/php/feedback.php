
<?php
    // include '../index.php';
    $cf_name = $_POST['name'];
    $cf_email = $_POST['email'];
    $cf_message = $_POST['message'];

    $conn = mysqli_connect('localhost','root','') or die('Unable to connect..!');
	mysqli_select_db($conn, 'trainingcompanies');

    $sql ="INSERT INTO feedback (Your_Name, Email,Message) VALUES (' $cf_name', ' $cf_email', '$cf_message')";
    if ($conn->query($sql) === TRUE) {
        echo '<script>if(confirm("Your request has been successfully sent, it will be reviewed *_*") == true){window.open("http://localhost/FinalProject/","_self");}else{window.open("http://localhost/FinalProject/","_self");}</script>';
    }else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }


?>