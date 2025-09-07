<?php
session_start();

function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if user is not logged in, then redirect to login page
if (!isset($_SESSION['UserName'])) {
    header('Location: Cmplogin.php');
    exit();
}

// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit('POST request method required');
}

// Check if files were uploaded
if (empty($_FILES['file'])) {
    exit('No files uploaded');
}

$stdn = test_input($_POST['stdn']);
$student_id = test_input($_POST['student_id']);

// Ensure proper file upload configuration in the form
if ($_FILES["file"]["error"] !== UPLOAD_ERR_OK) {
    // Handle various upload errors
    switch ($_FILES["file"]["error"]) {
        case UPLOAD_ERR_PARTIAL:
            exit('File only partially uploaded');
            break;
        case UPLOAD_ERR_NO_FILE:
            exit('No file was uploaded');
            break;
        case UPLOAD_ERR_EXTENSION:
            exit('File upload stopped by a PHP extension');
            break;
        case UPLOAD_ERR_FORM_SIZE:
            exit('File exceeds MAX_FILE_SIZE in the HTML form');
            break;
        case UPLOAD_ERR_INI_SIZE:
            exit('File exceeds upload_max_filesize in php.ini');
            break;
        case UPLOAD_ERR_NO_TMP_DIR:
            exit('Temporary folder not found');
            break;
        case UPLOAD_ERR_CANT_WRITE:
            exit('Failed to write file');
            break;
        default:
            exit('Unknown upload error');
            break;
    }
}

// Reject uploaded file larger than 1MB
if ($_FILES["file"]["size"] > 1048576) {
    exit('File too large (max 1MB)');
}

// Replace any characters not \w- in the original filename
$pathinfo = pathinfo($_FILES["file"]["name"]);
$base = $pathinfo["filename"];
$base = preg_replace("/[^\w-]/", "_", $base);
$filename = $base . "." . $pathinfo["extension"];

// Directory path based on student's name
$upload_dir = __DIR__ . "/../common_uploads/" . $stdn;

// Create directory if it doesn't exist
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$destination = $upload_dir . "/" . $filename;

// Add a numeric suffix if the file already exists
$i = 1;
while (file_exists($destination)) {
    $filename = $base . "($i)." . $pathinfo["extension"];
    $destination = $upload_dir . "/" . $filename;
    $i++;
}

// Move uploaded file to destination
if (move_uploaded_file($_FILES["file"]["tmp_name"], $destination)) {
    // File uploaded successfully, insert file path into database
    $Report = "common_uploads/" . $stdn . "/" . $filename; // Path relative to the 'common_uploads' directory
    $sql_update = "UPDATE students SET Report = '$Report' WHERE Name = '$stdn'";
    if (mysqli_query($conn, $sql_update)) {
        // Redirect back to Showstud.php after successful upload and database update
        header('Location: Showstud.php');
        exit();
    } else {
        echo "Error updating database: " . mysqli_error($conn);
    }
} else {
    exit("Can't move uploaded file");
}

mysqli_close($conn);
?>
