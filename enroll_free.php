<?php
session_start();
require 'db.php';

// 1. Make sure they are logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['course'])) {
    $course_title = $conn->real_escape_string($_GET['course']);
    $user_id = $_SESSION['user_id'];

    // 2. SECURITY CHECK: Verify the course is actually free in the database
    $check_price_sql = "SELECT price FROM courses WHERE title = '$course_title'";
    $price_result = $conn->query($check_price_sql);
    
    if ($price_result->num_rows > 0) {
        $course = $price_result->fetch_assoc();
        
        if ($course['price'] == 0) {
            
            // 3. Prevent duplicate enrollments (Check if they already own it)
            $check_duplicate = $conn->query("SELECT id FROM orders WHERE user_id = '$user_id' AND course_name = '$course_title'");
            
            if ($check_duplicate->num_rows == 0) {
                // Generate a fake payment ID for free courses
                $free_payment_id = "FREE_" . time(); 
                
                // Insert into orders table
                $conn->query("INSERT INTO orders (user_id, payment_id, course_name, status) 
                              VALUES ('$user_id', '$free_payment_id', '$course_title', 'Completed')");
            }
            
            // 4. Send them straight to their dashboard to watch the video!
            header("Location: dashboard.php");
            exit();
            
        } else {
            die("<h2 style='text-align:center; color:red;'>Error: This course is not free.</h2>");
        }
    }
}

// If anything goes wrong, send them back to the homepage
header("Location: index.php");
exit();
?>