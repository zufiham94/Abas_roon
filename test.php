<?php
session_start();
echo "<h1>Session Debugger</h1>";
echo "<b>Name:</b> " . (isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "Not Logged In") . "<br><br>";
echo "<b>Role:</b> " . (isset($_SESSION['role']) ? $_SESSION['role'] : "NO ROLE FOUND") . "<br><br>";
?>