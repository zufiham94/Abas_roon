<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ensure a course was selected
if (!isset($_GET['course_id'])) {
    die("Error: No course selected. <a href='index.php'>Go back</a>");
}

$course_id = (int)$_GET['course_id'];
$course_result = $conn->query("SELECT * FROM courses WHERE id = $course_id");
if ($course_result->num_rows == 0) {
    die("Course not found.");
}
$course = $course_result->fetch_assoc();

$message = "";

// PROCESS THE SUBMITTED TRANSACTION ID
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $transaction_id = $conn->real_escape_string($_POST['transaction_id']);
    $user_id = $_SESSION['user_id'];
    $course_name = $conn->real_escape_string($course['title']);
    
    // Check if they already submitted this
    $check = $conn->query("SELECT id FROM orders WHERE user_id = '$user_id' AND course_name = '$course_name'");
    if ($check->num_rows == 0) {
        // Insert as PENDING
        $sql = "INSERT INTO orders (user_id, payment_id, transaction_id, course_name, status) 
                VALUES ('$user_id', 'MANUAL', '$transaction_id', '$course_name', 'Pending')";
        if ($conn->query($sql) === TRUE) {
            $message = "<div style='background:#c6f6d5; color:#22543d; padding:20px; border-radius:8px; text-align:center; margin-bottom:20px;'>
                            <h2>Payment Submitted!</h2>
                            <p>We are verifying your transaction ID: <strong>$transaction_id</strong></p>
                            <p>Your course will be unlocked in your Dashboard within 2-4 hours.</p>
                            <br><a href='dashboard.php' style='background:#48bb78; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Go to Dashboard</a>
                        </div>";
        }
    } else {
        $message = "<div style='color:red; text-align:center;'>You have already submitted a payment for this course. Please wait for admin approval.</div>";
    }
}

// YOUR PAYMENT DETAILS
$upi_id = "7990712123@slc"; 
$merchant_name = "Kaushal Classes"; 
$amount = $course['price'];
// Automatically generate the UPI Link
$upi_link = "upi://pay?pa={$upi_id}&pn=" . urlencode($merchant_name) . "&am={$amount}&cu=INR";
// Automatically generate the QR Code Image using a free API
$qr_image = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($upi_link);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Checkout | Kaushal Classes</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 40px 20px; display: flex; justify-content: center; }
        .checkout-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 500px; width: 100%; }
        h1 { margin-top: 0; color: #2d3748; text-align: center; }
        .price-tag { text-align: center; font-size: 2rem; color: #48bb78; font-weight: bold; margin: 15px 0; }
        .payment-methods { background: #e2e8f0; padding: 20px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #cbd5e0; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 14px; background: #4299e1; color: white; border: none; border-radius: 4px; font-size: 1.1rem; font-weight: bold; cursor: pointer; }
        button:hover { background: #3182ce; }
    </style>
</head>
<body>

    <div class="checkout-box">
        <?php if($message) { echo $message; } else { ?>
            
            <h1>Complete Your Purchase</h1>
            <p style="text-align:center; color:#718096;">Course: <strong><?php echo htmlspecialchars($course['title']); ?></strong></p>
            <div class="price-tag">₹<?php echo $amount; ?></div>

            <div class="payment-methods">
                <h3>Option 1: Scan & Pay (UPI)</h3>
                <img src="<?php echo $qr_image; ?>" alt="UPI QR Code" style="border: 5px solid white; border-radius: 8px; margin-bottom: 10px;">
                <p style="margin:0; color:#4a5568;">UPI ID: <strong><?php echo $upi_id; ?></strong></p>
                
                <hr style="border: 0; border-top: 1px solid #cbd5e0; margin: 20px 0;">
                
                <h3>Option 2: Direct Bank Transfer</h3>
                <p style="text-align:left; font-size: 0.95rem; line-height: 1.6; color:#4a5568;">
                    <strong>Bank:</strong> Slice (NESFB)<br>
                    <strong>Account Name:</strong> Md Mahefuz Alam<br>
                    <strong>Account No:</strong> 033325221572524<br>
                    <strong>IFSC Code:</strong> NESF0000333
                </p>
            </div>

            <form method="POST">
                <label style="font-weight:bold; color:#2d3748;">Step 3: Enter Transaction ID (UTR)</label>
                <p style="font-size:0.85rem; color:#718096; margin-bottom:5px;">After paying, enter the 12-digit reference number here.</p>
                <input type="text" name="transaction_id" placeholder="e.g., 312345678901" required>
                <button type="submit">Submit Payment Proof</button>
            </form>
            <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#a0aec0; text-decoration:none;">Cancel</a>

        <?php } ?>
    </div>

</body>
</html>