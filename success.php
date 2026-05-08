<?php
// success.php
// Connect to your database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kaushal_classes_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get the data from the URL
if(isset($_GET['payment_id']) && isset($_GET['course'])) {
    $payment_id = htmlspecialchars($_GET['payment_id']);
    $course_name = htmlspecialchars($_GET['course']);
    
    // In a real application, you would verify the payment_id with Razorpay API here to prevent fraud.

    // Insert order into database
    $sql = "INSERT INTO orders (payment_id, course_name, status) VALUES ('$payment_id', '$course_name', 'Completed')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<div style='text-align:center; padding: 50px; font-family: sans-serif;'>";
        echo "<h1>Payment Successful!</h1>";
        echo "<p>You now have access to: <strong>" . $course_name . "</strong></p>";
        echo "<a href='dashboard.php' style='padding: 10px 20px; background: #48bb78; color: white; text-decoration: none; border-radius: 5px;'>Go to My Dashboard</a>";
        echo "</div>";
    } else {
        echo "Error recording purchase.";
}

$conn->close();
?>