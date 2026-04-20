<?php
include "connect.php";

$type = $_POST['type'];
$title = $_POST['title'];
$description = $_POST['description'];
$contact = $_POST['contact'];

$sql = "INSERT INTO reports (type, title, description, contact)
VALUES ('$type', '$title', '$description', '$contact')";

if ($conn->query($sql) === TRUE) {
    echo "DATA SAVED SUCCESSFULLY";
} else {
    echo "ERROR: " . $conn->error;
}

$conn->close();
?>