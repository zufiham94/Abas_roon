<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['course_id'])) {
    $course_id = (int)$_GET['course_id'];

    // Verify course exists and is paid
    $check = $conn->query("SELECT id, price FROM courses WHERE id = $course_id");
    if ($check && $check->num_rows > 0) {
        $course = $check->fetch_assoc();
        if ($course['price'] > 0) {
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
            if (!in_array($course_id, $_SESSION['cart'])) {
                $_SESSION['cart'][] = $course_id;
            }
        }
    }
}

// Redirect back to referring page (or index)
$ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
header("Location: $ref");
exit();
?>
