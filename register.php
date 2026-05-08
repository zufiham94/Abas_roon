<?php
// Include the database connection
require 'db.php';
$message = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into the database
    $sql = "INSERT INTO users (full_name, email, password) VALUES ('$name', '$email', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        $message = "<p style='color: green;'>Registration successful! You can now log in.</p>";
    } else {
        // If email already exists, it will trigger an error because we set email to UNIQUE in SQL
        $message = "<p style='color: red;'>Error: Could not register. Email might already be in use.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Kaushal Classes</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; padding-top: 100px; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; padding: 10px; background-color: #4299e1; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #3182ce; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Student Sign Up</h2>
        
        <?php echo $message; ?>

        <form method="POST" action="register.php">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Create Password" required>
            <button type="submit">Register</button>
        </form>
    </div>

</body>
</html>