<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "findme_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$type        = mysqli_real_escape_string($conn, $_POST['type']);
$category    = mysqli_real_escape_string($conn, $_POST['category']);
$name        = mysqli_real_escape_string($conn, $_POST['name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$location    = mysqli_real_escape_string($conn, $_POST['location']);
$date        = mysqli_real_escape_string($conn, $_POST['date']);
$contact     = mysqli_real_escape_string($conn, $_POST['contact']);
$imagePath   = NULL;

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

    $uploadDir = 'uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $filename = uniqid('report_') . '.' . $ext;
    $target   = $uploadDir . $filename;

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $fileType     = $_FILES['image']['type'];
    $maxSize      = 5 * 1024 * 1024;

    if (in_array($fileType, $allowedTypes) && $_FILES['image']['size'] <= $maxSize) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $imagePath = $target;
        }
    }
}

$imageValue = $imagePath ? "'$imagePath'" : "NULL";

$sql = "INSERT INTO reports (type, category, name, description, location, date, contact, image)
        VALUES ('$type', '$category', '$name', '$description', '$location', '$date', '$contact', $imageValue)";

if (mysqli_query($conn, $sql)) {
    header("Location: report-form.php?type=$type&category=$category&success=1");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>