<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$message   = "";
$cart_items = [];
$total      = 0;
$already_owned = [];

// Fetch cart items from DB
if (!empty($_SESSION['cart'])) {
    $ids    = implode(',', array_map('intval', $_SESSION['cart']));
    $result = $conn->query("SELECT * FROM courses WHERE id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $cn  = $conn->real_escape_string($row['title']);
        $own = $conn->query("SELECT id FROM orders WHERE user_id='$user_id' AND course_name='$cn'");
        if ($own->num_rows > 0) {
            $already_owned[] = $row['id'];
        } else {
            $cart_items[] = $row;
            $total += $row['price'];
        }
    }
}

// Process Checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($cart_items)) {
    $transaction_id = $conn->real_escape_string(trim($_POST['transaction_id']));
    if (empty($transaction_id)) {
        $message = "<div class='msg error'>Please enter your Transaction ID (UTR).</div>";
    } else {
        foreach ($cart_items as $item) {
            $cn = $conn->real_escape_string($item['title']);
            $conn->query("INSERT INTO orders (user_id, payment_id, transaction_id, course_name, status)
                          VALUES ('$user_id', 'CART_MANUAL', '$transaction_id', '$cn', 'Pending')");
        }
        $_SESSION['cart'] = [];
        $cart_items = [];
        $total = 0;
        $message = "success:$transaction_id";
    }
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
$upi_id  = "7990712123@slc";
$merchant= "Kaushal Classes";
$upi_link= "upi://pay?pa={$upi_id}&pn=" . urlencode($merchant) . "&am={$total}&cu=INR";
$qr_img  = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($upi_link);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Cart | Kaushal Classes</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{background:#f4f7f6;color:#333;}
header{background:#1a202c;color:white;padding:1rem 5%;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:100;box-shadow:0 2px 10px rgba(0,0,0,.5);}
.logo{font-size:1.6rem;font-weight:bold;color:white;text-decoration:none;}
nav ul{list-style:none;display:flex;gap:20px;align-items:center;}
nav a{color:#e2e8f0;text-decoration:none;font-weight:500;transition:color .3s;}
nav a:hover{color:#63b3ed;}
.cart-badge{background:#e53e3e;color:white;font-size:.7rem;font-weight:bold;padding:2px 6px;border-radius:10px;margin-left:2px;}
.page{max-width:1100px;margin:40px auto;padding:0 20px;display:grid;grid-template-columns:1fr 380px;gap:30px;align-items:start;}
@media(max-width:850px){.page{grid-template-columns:1fr;}}
.box{background:white;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,.08);padding:30px;}
.box h2{margin-bottom:20px;color:#2d3748;font-size:1.5rem;border-bottom:2px solid #e2e8f0;padding-bottom:12px;}
.cart-item{display:flex;align-items:center;gap:16px;padding:16px 0;border-bottom:1px solid #e2e8f0;}
.cart-item:last-child{border-bottom:none;}
.cart-item img{width:80px;height:60px;object-fit:cover;border-radius:8px;flex-shrink:0;}
.item-info{flex:1;}
.item-info h3{font-size:1rem;color:#2d3748;margin-bottom:4px;}
.cat-tag{font-size:.78rem;color:#a0aec0;background:#edf2f7;padding:2px 8px;border-radius:10px;}
.item-price{font-size:1.15rem;font-weight:bold;color:#48bb78;white-space:nowrap;}
.remove-btn{color:#e53e3e;text-decoration:none;font-size:1.4rem;flex-shrink:0;transition:transform .2s;}
.remove-btn:hover{transform:scale(1.2);}
.total-row{display:flex;justify-content:space-between;align-items:center;margin-top:20px;padding-top:16px;border-top:2px solid #e2e8f0;font-size:1.2rem;font-weight:bold;color:#2d3748;}
.total-amount{color:#48bb78;font-size:1.6rem;}
.payment-block{background:#edf2f7;border-radius:10px;padding:20px;text-align:center;margin-bottom:16px;}
.payment-block h3{color:#2d3748;margin-bottom:12px;}
.payment-block img{border:4px solid white;border-radius:8px;box-shadow:0 4px 10px rgba(0,0,0,.1);}
.upi-id{background:white;padding:8px 16px;border-radius:6px;font-weight:bold;color:#2b6cb0;margin-top:10px;display:inline-block;}
.divider{display:flex;align-items:center;gap:10px;color:#a0aec0;margin:14px 0;font-size:.9rem;}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:#cbd5e0;}
.bank-info{background:#edf2f7;border-radius:8px;padding:16px;font-size:.9rem;line-height:2;color:#4a5568;}
label{display:block;font-weight:bold;color:#4a5568;font-size:.9rem;margin-bottom:6px;margin-top:16px;}
input[type=text]{width:100%;padding:12px;border:1px solid #cbd5e0;border-radius:6px;font-size:1rem;}
input[type=text]:focus{outline:none;border-color:#4299e1;box-shadow:0 0 0 3px rgba(66,153,225,.15);}
.checkout-btn{width:100%;padding:15px;background:linear-gradient(135deg,#48bb78,#38a169);color:white;border:none;border-radius:8px;font-size:1.1rem;font-weight:bold;cursor:pointer;transition:.3s;margin-top:14px;}
.checkout-btn:hover{transform:translateY(-1px);box-shadow:0 6px 15px rgba(72,187,120,.4);}
.empty{text-align:center;padding:60px 20px;grid-column:1/-1;}
.empty-icon{font-size:4rem;margin-bottom:16px;}
.empty h2{color:#2d3748;margin-bottom:10px;}
.empty p{color:#718096;margin-bottom:24px;}
.browse-btn{display:inline-block;background:#4299e1;color:white;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:bold;}
.msg{padding:14px;border-radius:8px;margin-bottom:14px;font-weight:500;}
.error{background:#fed7d7;color:#822727;border-left:4px solid #e53e3e;}
.success-box{background:white;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,.08);padding:50px 30px;text-align:center;grid-column:1/-1;}
.success-box h2{color:#38a169;font-size:2rem;margin-bottom:12px;}
.txn-badge{background:#f0fff4;border:2px solid #c6f6d5;padding:10px 20px;border-radius:8px;font-weight:bold;color:#276749;display:inline-block;margin:16px 0;}
.go-dash{display:inline-block;margin-top:20px;background:#4299e1;color:white;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:bold;}
.owned-warn{background:#fefcbf;border:1px solid #ecc94b;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:.9rem;color:#744210;}
.whatsapp-float{position:fixed;bottom:30px;right:30px;z-index:9999;display:flex;flex-direction:column;align-items:flex-end;gap:10px;}
.whatsapp-tooltip{background:#25d366;color:white;padding:10px 16px;border-radius:25px;font-size:.95rem;font-weight:bold;white-space:nowrap;box-shadow:0 4px 15px rgba(37,211,102,.4);animation:ptip 2s infinite;}
.whatsapp-btn{background:#25d366;width:62px;height:62px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(37,211,102,.5);text-decoration:none;transition:transform .2s;}
.whatsapp-btn:hover{transform:scale(1.1);}
.whatsapp-btn svg{width:34px;height:34px;fill:white;}
@keyframes ptip{0%,100%{opacity:1}50%{opacity:.75}}
</style>
</head>
<body>
<header>
  <a href="index.php" class="logo">Kaushal Classes</a>
  <nav><ul>
    <li><a href="index.php">🏠 Catalog</a></li>
    <li><a href="dashboard.php">🎓 My Dashboard</a></li>
    <li><a href="cart.php">🛒 Cart<?php if($cart_count>0): ?><span class="cart-badge"><?php echo $cart_count;?></span><?php endif;?></a></li>
    <li><a href="logout.php" style="color:#fc8181;">Logout</a></li>
  </ul></nav>
</header>

<div style="max-width:1100px;margin:30px auto;padding:0 20px;">
  <h1 style="color:#2d3748;font-size:2rem;margin-bottom:4px;">🛒 My Cart</h1>
  <p style="color:#718096;">Review your courses and complete your purchase below.</p>
</div>

<?php if(strpos($message,'success:')===0):
  $txn=substr($message,8); ?>
<div class="page">
  <div class="success-box">
    <div style="font-size:4rem;">🎉</div>
    <h2>Payment Submitted!</h2>
    <p style="color:#4a5568;font-size:1.1rem;">Your transaction has been received. The admin will verify and unlock your courses within <strong>2–4 hours</strong>.</p>
    <div class="txn-badge">Transaction ID: <?php echo htmlspecialchars($txn);?></div>
    <p style="color:#a0aec0;font-size:.9rem;">You'll find your courses in your dashboard once approved.</p>
    <br><a href="dashboard.php" class="go-dash">Go to My Dashboard ➔</a>
  </div>
</div>

<?php elseif(empty($cart_items) && empty($already_owned)): ?>
<div class="page">
  <div class="empty">
    <div class="empty-icon">🛒</div>
    <h2>Your cart is empty</h2>
    <p>Browse our courses and add them to your cart!</p>
    <a href="index.php#courses" class="browse-btn">Explore Courses</a>
  </div>
</div>

<?php else: ?>
<div class="page">
  <div>
    <?php if($message) echo $message; ?>
    <?php if(!empty($already_owned)): ?>
      <div class="owned-warn">⚠️ Some items were removed because you already own or have a pending payment for them.</div>
    <?php endif; ?>
    <div class="box">
      <h2>Cart Items (<?php echo count($cart_items);?>)</h2>
      <?php if(empty($cart_items)): ?>
        <p style="color:#718096;text-align:center;padding:20px 0;">No payable items in cart. <a href="index.php">Browse courses</a></p>
      <?php else: ?>
        <?php foreach($cart_items as $item): ?>
        <div class="cart-item">
          <img src="<?php echo htmlspecialchars($item['image_url']);?>"
               onerror="this.src='https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=200';" alt="">
          <div class="item-info">
            <h3><?php echo htmlspecialchars($item['title']);?></h3>
            <span class="cat-tag"><?php echo htmlspecialchars($item['category'] ?? 'General');?></span>
          </div>
          <div class="item-price">₹<?php echo number_format($item['price']);?></div>
          <a href="remove_from_cart.php?course_id=<?php echo $item['id'];?>" class="remove-btn" title="Remove">✕</a>
        </div>
        <?php endforeach; ?>
        <div class="total-row">
          <span>Total Amount</span>
          <span class="total-amount">₹<?php echo number_format($total);?></span>
        </div>
      <?php endif; ?>
    </div>
    <div style="margin-top:12px;"><a href="index.php#courses" style="color:#4299e1;text-decoration:none;">← Continue Shopping</a></div>
  </div>

  <?php if(!empty($cart_items)): ?>
  <div class="box">
    <h2>Complete Payment</h2>
    <div class="payment-block">
      <h3>📱 Scan & Pay via UPI</h3>
      <img src="<?php echo $qr_img;?>" alt="UPI QR" width="200">
      <br><span class="upi-id"><?php echo $upi_id;?></span>
      <p style="font-size:.85rem;color:#718096;margin-top:8px;">Total: <strong style="color:#38a169;">₹<?php echo number_format($total);?></strong></p>
    </div>
    <div class="divider">OR</div>
    <div class="bank-info">
      <strong>Direct Bank Transfer</strong><br>
      Account Name: Md Mahefuz Alam<br>
      Account No: 033325221572524<br>
      IFSC Code: NESF0000333
    </div>
    <form method="POST">
      <label>Enter Transaction ID (UTR No.)</label>
      <p style="font-size:.82rem;color:#a0aec0;margin-bottom:8px;">After paying, enter the 12-digit reference number from your UPI app.</p>
      <input type="text" name="transaction_id" placeholder="e.g., 312345678901" required>
      <button type="submit" class="checkout-btn">🔒 Confirm Payment — ₹<?php echo number_format($total);?></button>
    </form>
    <p style="font-size:.78rem;color:#a0aec0;text-align:center;margin-top:12px;">Courses unlocked within 2–4 hours after verification.</p>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<div class="whatsapp-float">
  <div class="whatsapp-tooltip">💬 Need help?</div>
  <a href="https://wa.me/917990712123?text=Hello%20Kaushal%20Classes!%20I%20need%20help%20with%20my%20payment." target="_blank" class="whatsapp-btn">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
  </a>
</div>
</body>
</html>
