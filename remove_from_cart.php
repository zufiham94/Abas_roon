<?php
session_start();

if (isset($_GET['course_id']) && isset($_SESSION['cart'])) {
    $course_id = (int)$_GET['course_id'];
    $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], function($id) use ($course_id) {
        return $id != $course_id;
    }));
}

header("Location: cart.php");
exit();
?>
