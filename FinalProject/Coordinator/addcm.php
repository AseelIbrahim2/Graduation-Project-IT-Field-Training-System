<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Connected successfully";
    echo "<br>";
}

function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}


        $NAME = test_input($_POST['Name']);
        $Username = test_input($_POST['UserName']);
        $PASS = test_input($_POST['password']);

        $sql = "INSERT INTO company  VALUES ('','$NAME', '$Username', '$PASS','0','','','')";

        if (mysqli_query($conn, $sql)) {
            echo "<br>";
            header('Location: Showcmp.php?$Result=');
            exit;
            echo "<br>";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        
     
}

mysqli_close($conn);
?>