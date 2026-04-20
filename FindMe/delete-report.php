<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "findme_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // احذف الصورة أولاً إذا كانت موجودة
    $result = mysqli_query($conn, "SELECT image FROM reports WHERE id = $id");
    $report = mysqli_fetch_assoc($result);

    if ($report && $report['image'] && file_exists($report['image'])) {
        unlink($report['image']);
    }

    // احذف التقرير من قاعدة البيانات
    mysqli_query($conn, "DELETE FROM reports WHERE id = $id");
}

mysqli_close($conn);
header("Location: reports.php");
exit();
?>