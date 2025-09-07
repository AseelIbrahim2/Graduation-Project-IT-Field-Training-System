<?php
// افتح الاتصال بقاعدة البيانات واستعلم عن المسار
$servername = "localhost";
$username = "root"; // Changed to lowercase
$password = "";
$dbname = "trainingcompanies";

$conn = mysqli_connect($servername, $username, $password, $dbname);

// استعلم عن مسار الملف
$sql = "SELECT * FROM report WHERE student_id='{$_GET['idd']}'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// إغلاق الاتصال بقاعدة البيانات
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Show Student Report</title>
</head>
<body>

<?php
// فحص إذا كان هناك ملف متوفر
if (!empty($row['Report'])) {
    // عرض ملف PDF باستخدام العنصر <embed>
    echo "<embed src='../company/" .$row['Report'] . "' width='800px' height='600px' />";
} else {
    echo "لا يوجد ملف لعرضه.";
}
?>

</body>
</html>
