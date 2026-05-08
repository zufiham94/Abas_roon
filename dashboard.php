<?php
// 1. START SESSION & CONNECT TO DATABASE (Must be at the very top)
session_start();
require 'db.php';

// 2. SECURITY CHECK: Ensure the user is actually logged in
if (!isset($_SESSION['user_id'])) {
    // If they aren't logged in, redirect them immediately to the login page
    header("Location: login.php");
    exit();
}

// 3. GET LOGGED-IN USER DETAILS
$user_id = $_SESSION['user_id'];
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Student';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard | Abas_roon Classes</title>
    <style>
        /* Base Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* Navigation Bar */
        header {
            background-color: #1a202c;
            color: white;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 1px;
            color: white;
            text-decoration: none;
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
            margin: 0;
            padding: 0;
        }
        nav a {
            color: #cbd5e0;
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 500;
        }
        nav a:hover {
            color: white;
        }

        /* Dashboard Header */
        .dashboard-header {
            background-color: #2b6cb0;
            color: white;
            padding: 50px 5%;
            text-align: center;
        }
        .dashboard-header h1 {
            margin: 0 0 10px 0;
            font-size: 2.5rem;
        }
        .dashboard-header p {
            margin: 0;
            font-size: 1.2rem;
            color: #ebf8ff;
        }

        /* Course Grid Section */
        .my-courses {
            padding: 40px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }
        .section-title {
            font-size: 1.8rem;
            color: #2d3748;
            margin-bottom: 30px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        /* Individual Course Cards */
        .course-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
        }
        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0,0,0,0.15);
        }
        .course-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-bottom: 1px solid #e2e8f0;
        }
        .course-card h3 {
            padding: 20px 20px 10px;
            margin: 0;
            font-size: 1.25rem;
            color: #2d3748;
            flex-grow: 1;
        }
        .watch-btn {
            display: block;
            text-align: center;
            background-color: #48bb78;
            color: white;
            padding: 12px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            transition: background 0.3s;
            margin-top: auto; /* Pushes button to bottom of card */
        }
        .watch-btn:hover {
            background-color: #38a169;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .empty-state p {
            color: #718096;
            font-size: 1.2rem;
            margin-bottom: 20px;
        }
        .browse-btn {
            display: inline-block;
            background-color: #4299e1;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }
        .browse-btn:hover {
            background-color: #3182ce;
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">Abas_roon Classes</a>
        <nav>
            <ul>
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li><a href="admin.php">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="index.php">Browse Catalog</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="dashboard-header">
        <h1>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h1>
        <p>Ready to continue your learning journey?</p>
    </div>

    <section class="my-courses">
        <h2 class="section-title">My Learning Library</h2>
        
        <div class="course-grid">
            <?php
            // 4. FETCH PURCHASED COURSES FROM DATABASE
            // We join the orders table and the courses table to find exactly what this user bought
            $sql = "SELECT courses.title, courses.image_url, courses.id 
                    FROM orders 
                    JOIN courses ON orders.course_name = courses.title 
                    WHERE orders.user_id = '$user_id' AND orders.status = 'Completed'";
            
            $result = $conn->query($sql);

            // 5. DISPLAY THE COURSES
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="course-card">
                        <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="Course Image" onerror="this.src='https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=500';">
                        
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        
                        <a href="watch.php?course_id=<?php echo $row['id']; ?>" class="watch-btn">▶ Start Learning</a>
                    </div>
                    <?php
                }
            } else {
                // If they haven't bought anything yet, show this friendly message
                echo "<div class='empty-state' style='grid-column: 1 / -1;'>
                        <p>You haven't enrolled in any courses yet.</p>
                        <a href='index.php' class='browse-btn'>Explore Courses</a>
                      </div>";
            }
            ?>
        </div>
    </section>

    <!-- WhatsApp Floating Button -->
    <style>
        .whatsapp-float { position: fixed; bottom: 30px; right: 30px; z-index: 9999; display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }
        .whatsapp-tooltip { background: #25d366; color: white; padding: 10px 16px; border-radius: 25px; font-size: 0.95rem; font-weight: bold; white-space: nowrap; box-shadow: 0 4px 15px rgba(37,211,102,0.4); animation: pulse-tooltip 2s infinite; font-family: 'Segoe UI', sans-serif; }
        .whatsapp-btn { background-color: #25d366; color: white; width: 62px; height: 62px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 20px rgba(37,211,102,0.5); text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; }
        .whatsapp-btn:hover { transform: scale(1.1); box-shadow: 0 8px 25px rgba(37,211,102,0.7); }
        .whatsapp-btn svg { width: 34px; height: 34px; fill: white; }
        @keyframes pulse-tooltip { 0%, 100% { opacity: 1; } 50% { opacity: 0.75; } }
    </style>
    <div class="whatsapp-float">
        <div class="whatsapp-tooltip">💬 Need help? Chat with us!</div>
        <a href="https://wa.me/917990712123?text=Hello%20Kaushal%20Classes!%20I%20have%20a%20query%20about%20my%20course." target="_blank" class="whatsapp-btn" title="Chat on WhatsApp">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </a>
    </div>

</body>
</html>