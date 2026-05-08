<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    $current_user = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "NOT LOGGED IN";
    $current_role = isset($_SESSION['role'])      ? $_SESSION['role']      : "NO ROLE SET";
    die("<div style='text-align:center;margin-top:80px;font-family:sans-serif;'>
            <h2 style='color:#e53e3e;'>Access Denied. Admins only.</h2>
            <div style='background:white;padding:25px;border-radius:8px;display:inline-block;text-align:left;border:2px solid #cbd5e0;'>
                <h3 style='color:#2d3748;'>Diagnostics</h3>
                <ul style='color:#4a5568;'><li>Name: $current_user</li><li>Role: <strong style='color:red;'>$current_role</strong></li><li>Required: <strong style='color:green;'>admin</strong></li></ul>
            </div><br><br>
            <a href='logout.php' style='padding:12px 25px;background:#4299e1;color:white;text-decoration:none;border-radius:5px;font-weight:bold;'>Clear Session</a>
         </div>");
}

$col_check = $conn->query("SHOW COLUMNS FROM courses LIKE 'category'");
if ($col_check && $col_check->num_rows == 0) {
    $conn->query("ALTER TABLE courses ADD COLUMN category VARCHAR(100) DEFAULT 'General'");
}

$message = "";

if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    if ($conn->query("DELETE FROM courses WHERE id = $delete_id") === TRUE)
        $message = "<div class='success-msg'>Course deleted!</div>";
    else
        $message = "<div class='error-msg'>Error: " . $conn->error . "</div>";
}

if (isset($_GET['approve_txn'])) {
    $approve_txn = $conn->real_escape_string($_GET['approve_txn']);
    if ($conn->query("UPDATE orders SET status = 'Completed' WHERE transaction_id = '$approve_txn'") === TRUE)
        $message = "<div class='success-msg'>Payment Approved! All courses for Transaction ID <strong>$approve_txn</strong> are now unlocked.</div>";
    else
        $message = "<div class='error-msg'>Error: " . $conn->error . "</div>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title       = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $price       = (float)$_POST['price'];
    $image_url   = $conn->real_escape_string($_POST['image_url']);
    $video_url   = $conn->real_escape_string($_POST['video_url']);
    $category    = $conn->real_escape_string($_POST['category']);
    $sql = "INSERT INTO courses (title, description, price, image_url, video_url, category)
            VALUES ('$title', '$description', '$price', '$image_url', '$video_url', '$category')";
    if ($conn->query($sql) === TRUE)
        $message = "<div class='success-msg'>Course <strong>$title</strong> published under <strong>$category</strong>!</div>";
    else
        $message = "<div class='error-msg'>Error: " . $conn->error . "</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Kaushal Classes</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#e2e8f0;margin:0;padding:0;display:flex;}
.sidebar{width:250px;background:#1a202c;color:white;height:100vh;padding:20px;box-sizing:border-box;position:fixed;overflow-y:auto;}
.sidebar h2{margin-top:0;font-size:1.5rem;border-bottom:1px solid #4a5568;padding-bottom:15px;}
.sidebar a{color:#cbd5e0;text-decoration:none;display:block;padding:12px 0;transition:.3s;}
.sidebar a:hover{color:white;padding-left:8px;}
.main-content{margin-left:250px;flex:1;padding:40px;display:flex;flex-direction:column;align-items:center;}
.form-container{background:white;padding:30px 40px;border-radius:8px;box-shadow:0 4px 10px rgba(0,0,0,.1);width:100%;max-width:880px;margin-bottom:40px;box-sizing:border-box;}
.form-container h1{margin-top:0;color:#2d3748;margin-bottom:6px;}
.form-container p.hint{color:#718096;font-size:.9rem;margin-top:0;margin-bottom:20px;}
label{display:block;margin-top:15px;font-weight:bold;color:#4a5568;font-size:.9rem;}
input[type=text],input[type=number],textarea,select{width:100%;padding:12px;margin-top:5px;border:1px solid #cbd5e0;border-radius:4px;box-sizing:border-box;font-family:inherit;font-size:1rem;}
textarea{resize:vertical;height:100px;}
select{background:white;cursor:pointer;}
button{margin-top:25px;width:100%;padding:14px;background:#48bb78;color:white;border:none;border-radius:4px;font-size:1.1rem;cursor:pointer;font-weight:bold;}
button:hover{background:#38a169;}
.success-msg{background:#c6f6d5;color:#22543d;padding:15px;border-radius:4px;margin-bottom:20px;border-left:5px solid #48bb78;}
.error-msg{background:#fed7d7;color:#822727;padding:15px;border-radius:4px;margin-bottom:20px;border-left:5px solid #e53e3e;}
table{width:100%;border-collapse:collapse;margin-top:15px;}
th,td{padding:14px 12px;text-align:left;border-bottom:1px solid #e2e8f0;}
th{background:#f7fafc;color:#4a5568;font-weight:bold;}
tr:hover{background:#f7fafc;}
.delete-btn{background:#e53e3e;color:white;padding:7px 12px;text-decoration:none;border-radius:4px;font-size:.85rem;font-weight:bold;}
.delete-btn:hover{background:#c53030;}
.approve-btn{background:#48bb78;color:white;padding:7px 12px;text-decoration:none;border-radius:4px;font-size:.85rem;font-weight:bold;}
.approve-btn:hover{background:#38a169;}
.free-badge{background:#ecc94b;color:#744210;padding:4px 8px;border-radius:4px;font-size:.8rem;font-weight:bold;}
.cat-badge{background:#ebf8ff;color:#2b6cb0;padding:3px 8px;border-radius:4px;font-size:.8rem;font-weight:600;}
.txn-code{background:#edf2f7;padding:4px 8px;border-radius:4px;font-family:monospace;}
.count-tag{display:inline-block;background:#e2e8f0;color:#4a5568;padding:2px 8px;border-radius:10px;font-size:.8rem;margin-left:4px;}
</style>
</head>
<body>
<div class="sidebar">
  <h2>Kaushal Classes</h2>
  <p style="color:#a0aec0;font-size:.85rem;margin-top:-5px;margin-bottom:25px;">Logged in as: <strong><?php echo htmlspecialchars($_SESSION['user_name']);?></strong></p>
  <a href="index.php">🌐 View Live Website</a>
  <a href="admin.php">➕ Manage Courses</a>
  <a href="dashboard.php">🎓 Student Dashboard</a>
  <a href="logout.php" style="color:#fc8181;margin-top:40px;border-top:1px solid #4a5568;padding-top:20px;">🚪 Secure Logout</a>
</div>
<div class="main-content">
  <?php if($message) echo $message; ?>

  <div class="form-container">
    <h1>Upload a New Course</h1>
    <p class="hint">Set price to <strong>0</strong> for a free course. Choose the correct category!</p>
    <form method="POST" action="admin.php">
      <label>Course Title</label>
      <input type="text" name="title" placeholder="e.g., Master Canva Design in 30 Days" required>
      <label>Short Description</label>
      <textarea name="description" placeholder="What will students learn?" required></textarea>
      <label>Category</label>
      <select name="category" required>
        <option value="General">General / Other</option>
        <option value="AI Courses">🤖 AI Courses</option>
        <option value="Canva Courses">🎨 Canva Courses</option>
        <option value="CapCut Courses">🎬 CapCut Courses</option>
        <option value="Video Editing Courses">📹 Video Editing Courses</option>
        <option value="Website Courses">🌐 Website Courses</option>
        <option value="Digital Marketing Courses">📣 Digital Marketing Courses</option>
        <option value="Graphic Design Courses">🖌️ Graphic Design Courses</option>
        <option value="Photography Courses">📷 Photography Courses</option>
        <option value="Social Media Courses">📱 Social Media Courses</option>
        <option value="MS Office Courses">💼 MS Office Courses</option>
        <option value="Excel Courses">📊 Excel Courses</option>
        <option value="Tally Courses">🧾 Tally Courses</option>
        <option value="Freelancing Courses">💻 Freelancing Courses</option>
        <option value="Blogging Courses">✍️ Blogging Courses</option>
        <option value="Affiliate Marketing Courses">🔗 Affiliate Marketing</option>
        <option value="Stock Market Courses">📈 Stock Market Courses</option>
        <option value="Spoken English Courses">🗣️ Spoken English Courses</option>
        <option value="Programming Courses">👨‍💻 Programming Courses</option>
        <option value="Cybersecurity Courses">🔐 Cybersecurity Courses</option>
      </select>
      <label>Price (₹)</label>
      <input type="number" name="price" placeholder="Type 0 for Free" required>
      <label>Course Thumbnail URL</label>
      <input type="text" name="image_url" placeholder="https://example.com/image.jpg" required>
      <label>Video Embed URL</label>
      <input type="text" name="video_url" placeholder="https://www.youtube.com/embed/video_id" required>
      <button type="submit">Publish Course</button>
    </form>
  </div>

  <div class="form-container">
    <h1>Pending Payments to Review</h1>
    <p class="hint">Check your UPI app for the UTR. Click <strong>Approve All</strong> to unlock all courses in that payment at once.</p>
    <table>
      <tr><th>Transaction ID (UTR)</th><th>Courses Ordered</th><th>Total Price</th><th>Student</th><th>Action</th></tr>
      <?php
      $pq = "SELECT o.transaction_id, 
                    GROUP_CONCAT(o.course_name SEPARATOR ', ') AS courses, 
                    o.user_id, COUNT(*) AS cnt,
                    SUM(c.price) AS total_price
             FROM orders o
             LEFT JOIN courses c ON o.course_name = c.title
             WHERE o.status='Pending'
             GROUP BY o.transaction_id, o.user_id
             ORDER BY MIN(o.id) DESC";
      $pl = $conn->query($pq);
      if ($pl && $pl->num_rows > 0) {
          while($r = $pl->fetch_assoc()) {
              echo "<tr>";
              echo "<td><span class='txn-code'>" . htmlspecialchars($r['transaction_id']) . "</span></td>";
              echo "<td>" . htmlspecialchars($r['courses']);
              if ($r['cnt'] > 1) echo " <span class='count-tag'>" . $r['cnt'] . " courses</span>";
              echo "</td>";
              $price_display = ($r['total_price'] !== null) ? "₹" . number_format($r['total_price']) : "<span style='color:#a0aec0;'>N/A</span>";
              echo "<td><strong style='color:#48bb78;font-size:1.05rem;'>$price_display</strong></td>";
              echo "<td>User #" . htmlspecialchars($r['user_id']) . "</td>";
              echo "<td><a href='admin.php?approve_txn=" . urlencode($r['transaction_id']) . "' class='approve-btn'>✅ Approve All</a></td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='4' style='text-align:center;color:#718096;padding:20px;'>No pending payments. 🎉</td></tr>";
      }
      ?>
    </table>
  </div>

  <div class="form-container">
    <h1>Manage Existing Courses</h1>
    <table>
      <tr><th>ID</th><th>Course Title</th><th>Category</th><th>Price</th><th>Action</th></tr>
      <?php
      $cl = $conn->query("SELECT id, title, price, category FROM courses ORDER BY id DESC");
      if ($cl && $cl->num_rows > 0) {
          while($r = $cl->fetch_assoc()) {
              $cat = htmlspecialchars($r['category'] ?? 'General');
              echo "<tr><td>#" . $r['id'] . "</td>";
              echo "<td><strong>" . htmlspecialchars($r['title']) . "</strong></td>";
              echo "<td><span class='cat-badge'>$cat</span></td>";
              echo "<td>" . ($r['price'] == 0 ? "<span class='free-badge'>FREE</span>" : "₹" . number_format($r['price'])) . "</td>";
              echo "<td><a href='admin.php?delete_id=" . $r['id'] . "' class='delete-btn' onclick=\"return confirm('Delete this course?');\">Delete</a></td></tr>";
          }
      } else {
          echo "<tr><td colspan='5' style='text-align:center;color:#718096;padding:20px;'>No courses yet.</td></tr>";
      }
      ?>
    </table>
  </div>
</div>
</body>
</html>
