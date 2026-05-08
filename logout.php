<?php
session_start();
// This completely destroys the session and clears your ID card
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logged Out</title>
    <style>body { font-family: sans-serif; text-align: center; margin-top: 100px; }</style>
</head>
<body>
    <h2 style="color: green;">System Reset Successful!</h2>
    <p>Your old session has been completely erased.</p>
    <a href="login.php" style="padding: 10px 20px; background: #4299e1; color: white; text-decoration: none; border-radius: 5px;">Click here to log in fresh</a>
</body>
</html>