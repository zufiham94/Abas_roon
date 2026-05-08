<?php
session_start();
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    
    // 1. Force the database to update this email to 'admin'
    $update_sql = "UPDATE users SET role = 'admin' WHERE email = '$email'";
    $conn->query($update_sql);

    // 2. Double-check that the user actually exists
    $check_sql = "SELECT id, full_name FROM users WHERE email = '$email'";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // 3. FORCE THE BROWSER SESSION TO ADMIN (The magic fix)
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['full_name'];
        $_SESSION['role'] = 'admin'; 
        
        $message = "<h2 style='color: #38a169;'>Success! System Override Complete.</h2>
                    <p>Your database and browser session have both been forced to Admin.</p>
                    <a href='admin.php' style='display:inline-block; padding: 10px 20px; background: #4299e1; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>Go to Admin Dashboard ➔</a>";
    } else {
        $message = "<h2 style='color: #e53e3e;'>Error!</h2>
                    <p>That email address is not in the database. Did you register it on register.php first?</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Emergency Admin Fixer</title>
    <style>
        body { font-family: sans-serif; background-color: #1a202c; color: white; display: flex; justify-content: center; margin-top: 100px; text-align: center; }
        .box { background: #2d3748; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); }
        input { padding: 10px; width: 80%; margin: 15px 0; border-radius: 4px; border: none; font-size: 1rem; }
        button { padding: 12px 20px; background: #48bb78; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 1rem; }
    </style>
</head>
<body>
    <div class="box">
        <?php if ($message) { echo $message; } else { ?>
            <h1 style="color: #ecc94b;">Emergency Admin Fixer</h1>
            <p>Enter the exact email you registered with.</p>
            <form method="POST">
                <input type="email" name="email" placeholder="your_email@example.com" required>
                <br>
                <button type="submit">Make Me Admin & Log Me In</button>
            </form>
        <?php } ?>
    </div>
</body>
</html>