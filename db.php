<?php
// db.php
$host = "localhost"; 
$db_user = "root";       // Default XAMPP username
$db_pass = "";           // Default XAMPP password is blank
$db_name = "kaushal_classes_db";

// Create connection
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>