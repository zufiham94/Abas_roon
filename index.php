<?php
session_start();
require 'db.php';

// Auto-add category column if it doesn't exist yet
$col_check = $conn->query("SHOW COLUMNS FROM courses LIKE 'category'");
if ($col_check && $col_check->num_rows == 0) {
    $conn->query("ALTER TABLE courses ADD COLUMN category VARCHAR(100) DEFAULT 'General'");
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Abas_roon Classes | Premium Online Learning</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}
body{background:#f4f7f6;color:#333;}
header{background:#1a202c;color:white;padding:1rem 5%;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:100;box-shadow:0 2px 10px rgba(0,0,0,.5);}
.logo{font-size:1.8rem;font-weight:bold;letter-spacing:1px;color:white;text-decoration:none;}
nav ul{list-style:none;display:flex;gap:18px;align-items:center;flex-wrap:wrap;}
nav a{color:#e2e8f0;text-decoration:none;transition:color .3s;font-weight:500;}
nav a:hover{color:#63b3ed;}
.nav-btn{background:#4299e1;padding:8px 16px;border-radius:4px;color:white !important;}
.nav-btn:hover{background:#3182ce !important;}
.admin-badge{background:#e53e3e;padding:5px 10px;border-radius:4px;font-size:.8rem;font-weight:bold;}
.cart-nav{display:flex;align-items:center;gap:5px;background:#2d3748;padding:7px 14px;border-radius:6px;color:white !important;transition:background .3s;}
.cart-nav:hover{background:#4a5568 !important;}
.cart-badge{background:#e53e3e;color:white;font-size:.7rem;font-weight:bold;padding:2px 7px;border-radius:10px;}
.hero{background:linear-gradient(rgba(26,32,44,.85),rgba(26,32,44,.85)),url('https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1200') center/cover;height:60vh;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;color:white;padding:0 20px;}
.hero h1{font-size:3.5rem;margin-bottom:15px;color:#63b3ed;}
.hero p{font-size:1.3rem;margin-bottom:30px;max-width:600px;color:#e2e8f0;}
.cta-button{background:#48bb78;color:white;padding:15px 30px;text-decoration:none;border-radius:5px;font-weight:bold;font-size:1.2rem;transition:background .3s;}
.cta-button:hover{background:#38a169;}
.filter-section{background:white;padding:24px 5%;box-shadow:0 2px 10px rgba(0,0,0,.06);position:sticky;top:70px;z-index:90;}
.filter-inner{max-width:1200px;margin:0 auto;}
.search-row{display:flex;gap:12px;align-items:center;margin-bottom:14px;}
.search-box{flex:1;position:relative;}
.search-box input{width:100%;padding:11px 20px 11px 46px;border:2px solid #e2e8f0;border-radius:30px;font-size:1rem;transition:border .3s;background:#f7fafc;}
.search-box input:focus{outline:none;border-color:#4299e1;background:white;box-shadow:0 0 0 3px rgba(66,153,225,.12);}
.search-icon{position:absolute;left:16px;top:50%;transform:translateY(-50%);font-size:1.1rem;color:#a0aec0;}
.results-count{color:#718096;font-size:.9rem;white-space:nowrap;font-weight:500;}
.category-pills{display:flex;gap:8px;flex-wrap:wrap;}
.pill{padding:8px 16px;border:2px solid #e2e8f0;border-radius:30px;background:white;font-size:.88rem;font-weight:600;cursor:pointer;transition:all .2s;color:#4a5568;white-space:nowrap;}
.pill:hover{border-color:#4299e1;color:#4299e1;}
.pill.active{background:#4299e1;border-color:#4299e1;color:white;box-shadow:0 4px 12px rgba(66,153,225,.3);}
.pill[data-cat="AI Courses"].active{background:#805ad5;border-color:#805ad5;}
.pill[data-cat="Canva Courses"].active{background:#e53e3e;border-color:#e53e3e;}
.pill[data-cat="CapCut Courses"].active{background:#dd6b20;border-color:#dd6b20;}
.pill[data-cat="Video Editing Courses"].active{background:#c53030;border-color:#c53030;}
.pill[data-cat="Website Courses"].active{background:#2b6cb0;border-color:#2b6cb0;}
.pill[data-cat="Digital Marketing Courses"].active{background:#276749;border-color:#276749;}
.courses-section{padding:50px 5%;max-width:1200px;margin:0 auto;}
.section-title{font-size:2.2rem;text-align:center;margin-bottom:8px;color:#2d3748;}
.section-sub{text-align:center;color:#718096;margin-bottom:38px;}
.course-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:28px;}
.course-card{background:white;border-radius:12px;overflow:hidden;box-shadow:0 4px 10px rgba(0,0,0,.08);transition:transform .3s,box-shadow .3s;display:flex;flex-direction:column;}
.course-card:hover{transform:translateY(-6px);box-shadow:0 14px 24px rgba(0,0,0,.14);}
.thumb-wrap{position:relative;}
.course-card img{width:100%;height:200px;object-fit:cover;}
.card-category{position:absolute;top:12px;left:12px;background:rgba(26,32,44,.82);color:white;font-size:.74rem;font-weight:bold;padding:4px 10px;border-radius:20px;}
.course-info{padding:20px;flex:1;display:flex;flex-direction:column;}
.course-card h3{font-size:1.15rem;color:#2d3748;margin-bottom:8px;line-height:1.4;}
.course-card p{color:#718096;font-size:.9rem;line-height:1.5;margin-bottom:14px;flex:1;}
.price{font-size:1.35rem;font-weight:bold;margin-bottom:14px;}
.btn-row{display:flex;gap:8px;}
.buy-btn{flex:1;padding:11px 10px;border:none;border-radius:7px;font-size:.95rem;font-weight:bold;cursor:pointer;text-align:center;text-decoration:none;display:block;transition:all .25s;}
.btn-cart{background:#4299e1;color:white;}
.btn-cart:hover{background:#3182ce;transform:translateY(-1px);}
.btn-incart{background:#e2e8f0;color:#4299e1;border:2px solid #4299e1;}
.btn-viewcart{background:#48bb78;color:white;}
.btn-viewcart:hover{background:#38a169;}
.btn-free{background:#ecc94b;color:#744210;}
.btn-free:hover{background:#d69e2e;color:white;}
.btn-login{background:#a0aec0;color:white;}
.empty-state{text-align:center;padding:60px 20px;grid-column:1/-1;display:none;}
.empty-state.show{display:block;}
.empty-state p{color:#718096;font-size:1.2rem;margin-bottom:20px;}
footer{background:#1a202c;color:#a0aec0;text-align:center;padding:30px;margin-top:40px;}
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
  <a href="index.php" class="logo">Abas_roon Classes</a>
  <nav><ul>
    <li><a href="#courses">Catalog</a></li>
    <?php if(isset($_SESSION['user_id'])): ?>
      <li><a href="dashboard.php" style="color:#48bb78;">🎓 My Dashboard</a></li>
      <?php if(isset($_SESSION['role']) && $_SESSION['role']==='admin'): ?>
        <li><a href="admin.php" class="admin-badge">⚙️ Admin</a></li>
      <?php endif; ?>
      <li>
        <a href="cart.php" class="cart-nav">
          🛒 Cart
          <?php if($cart_count>0): ?>
            <span class="cart-badge"><?php echo $cart_count;?></span>
          <?php endif; ?>
        </a>
      </li>
      <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
      <li><a href="login.php">Log In</a></li>
      <li><a href="register.php" class="nav-btn">Sign Up</a></li>
    <?php endif; ?>
  </ul></nav>
</header>

<section class="hero">
  <h1>Master New Skills Online</h1>
  <p>Learn AI, Canva, CapCut, Video Editing, Web Development, Digital Marketing and more!</p>
  <a href="#courses" class="cta-button">Explore Courses ↓</a>
</section>

<!-- SEARCH + CATEGORY FILTER -->
<div class="filter-section" id="courses">
  <div class="filter-inner">
    <div class="search-row">
      <div class="search-box">
        <span class="search-icon">🔍</span>
        <input type="text" id="searchInput" placeholder="Search courses by name…">
      </div>
      <span class="results-count" id="resultsCount"></span>
    </div>
    <div class="category-pills">
      <button class="pill active" data-cat="all">🌐 All Courses</button>
      <button class="pill" data-cat="AI Courses">🤖 AI Courses</button>
      <button class="pill" data-cat="Canva Courses">🎨 Canva Courses</button>
      <button class="pill" data-cat="CapCut Courses">🎬 CapCut Courses</button>
      <button class="pill" data-cat="Video Editing Courses">📹 Video Editing</button>
      <button class="pill" data-cat="Website Courses">🌐 Website Courses</button>
      <button class="pill" data-cat="Digital Marketing Courses">📣 Digital Marketing</button>
    </div>
  </div>
</div>

<section class="courses-section">
  <h2 class="section-title">Our Courses</h2>
  <p class="section-sub">Click a category or search to find your perfect course.</p>
  <div class="course-grid" id="courseGrid">

    <?php
    $sql    = "SELECT * FROM courses ORDER BY id DESC";
    $result = $conn->query($sql);
    if ($result->num_rows > 0):
      while($row = $result->fetch_assoc()):
        $in_cart  = isset($_SESSION['cart']) && in_array($row['id'], $_SESSION['cart']);
        $category = htmlspecialchars($row['category'] ?? 'General');
        $search_data = strtolower($row['title'] . ' ' . ($row['description'] ?? '') . ' ' . ($row['category'] ?? ''));
    ?>
    <div class="course-card"
         data-category="<?php echo $category; ?>"
         data-search="<?php echo htmlspecialchars($search_data); ?>">
      <div class="thumb-wrap">
        <img src="<?php echo htmlspecialchars($row['image_url']); ?>"
             onerror="this.src='https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=500';" alt="">
        <span class="card-category"><?php echo $category; ?></span>
      </div>
      <div class="course-info">
        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <p><?php echo htmlspecialchars($row['description']); ?></p>

        <?php if($row['price'] == 0): ?>
          <div class="price" style="color:#d69e2e;">🎁 Free Enrollment</div>
          <?php if(isset($_SESSION['user_id'])): ?>
            <a href="enroll_free.php?course=<?php echo urlencode($row['title']);?>" class="buy-btn btn-free">Enroll for Free</a>
          <?php else: ?>
            <a href="login.php" class="buy-btn btn-login">Log in to Enroll</a>
          <?php endif; ?>
        <?php else: ?>
          <div class="price" style="color:#48bb78;">₹<?php echo number_format($row['price']);?></div>
          <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($in_cart): ?>
              <div class="btn-row">
                <span class="buy-btn btn-incart" style="cursor:default;">✓ In Cart</span>
                <a href="cart.php" class="buy-btn btn-viewcart">View Cart →</a>
              </div>
            <?php else: ?>
              <a href="add_to_cart.php?course_id=<?php echo $row['id'];?>" class="buy-btn btn-cart">🛒 Add to Cart</a>
            <?php endif; ?>
          <?php else: ?>
            <a href="login.php" class="buy-btn btn-login">Log in to Buy</a>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endwhile;
    else: ?>
    <p style="text-align:center;grid-column:1/-1;color:#718096;font-size:1.2rem;">New courses coming soon!</p>
    <?php endif; ?>

    <div class="empty-state" id="emptyState">
      <p>😕 No courses found. Try a different keyword or category.</p>
      <button onclick="resetFilters()" style="padding:10px 24px;background:#4299e1;color:white;border:none;border-radius:6px;font-size:1rem;cursor:pointer;font-weight:bold;">Show All Courses</button>
    </div>
  </div>
</section>

<footer><p>&copy; 2026 Abas_roon Classes. All rights reserved.</p></footer>

<div class="whatsapp-float">
  <div class="whatsapp-tooltip">💬 Chat with us!</div>
  <a href="https://wa.me/917990712123?text=Hello%20Kaushal%20Classes!%20I%20have%20a%20query%20about%20your%20courses." target="_blank" class="whatsapp-btn">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
  </a>
</div>

<script>
const searchInput  = document.getElementById('searchInput');
const pills        = document.querySelectorAll('.pill');
const cards        = document.querySelectorAll('.course-card');
const emptyState   = document.getElementById('emptyState');
const resultsCount = document.getElementById('resultsCount');
let activeCategory = 'all';

function filterCourses() {
  const term = searchInput.value.toLowerCase().trim();
  let visible = 0;
  cards.forEach(card => {
    const matchCat  = activeCategory === 'all' || card.dataset.category === activeCategory;
    const matchTerm = term === '' || card.dataset.search.includes(term);
    const show = matchCat && matchTerm;
    card.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  emptyState.classList.toggle('show', visible === 0);
  resultsCount.textContent = cards.length > 0 ? (visible + ' course' + (visible !== 1 ? 's' : '') + ' found') : '';
}

pills.forEach(pill => {
  pill.addEventListener('click', () => {
    pills.forEach(p => p.classList.remove('active'));
    pill.classList.add('active');
    activeCategory = pill.dataset.cat;
    filterCourses();
  });
});

searchInput.addEventListener('input', filterCourses);

function resetFilters() {
  searchInput.value = '';
  activeCategory = 'all';
  pills.forEach(p => p.classList.remove('active'));
  document.querySelector('[data-cat="all"]').classList.add('active');
  filterCourses();
}

filterCourses();
</script>
</body>
</html>
