<?php
session_start();
require 'db.php'; 

// 1. SECURITY: Kick out anyone who isn't logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. SECURITY: Check if a course ID is actually in the URL (e.g., watch.php?course_id=1)
if (!isset($_GET['course_id'])) {
    die("<div style='text-align:center; margin-top:100px; font-family: sans-serif;'>
            <h2>Error: No course selected.</h2>
            <a href='dashboard.php' style='color: #4299e1;'>Go back to Dashboard</a>
         </div>");
}

$course_id = (int)$_GET['course_id'];
$user_id = $_SESSION['user_id'];

// 3. THE VAULT: Verify this specific user bought (or enrolled for free in) this specific course
$sql = "SELECT courses.* FROM courses 
        JOIN orders ON courses.title = orders.course_name 
        WHERE courses.id = '$course_id' AND orders.user_id = '$user_id' AND orders.status = 'Completed'";

$result = $conn->query($sql);

// If the query returns 0 rows, they didn't enroll! Block them.
if ($result->num_rows == 0) {
    die("<div style='text-align:center; margin-top:100px; font-family: sans-serif;'>
            <h2 style='color: #e53e3e;'>Access Denied.</h2>
            <p>You have not enrolled in this course, or your transaction is still pending.</p>
            <br>
            <a href='index.php' style='padding: 10px 20px; background: #4299e1; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>Browse Course Catalog</a>
         </div>");
}

// 4. They own it! Fetch the course data.
$course = $result->fetch_assoc();

// Get the video URL from the database (or use a placeholder if empty)
$video_url = !empty($course['video_url']) ? $course['video_url'] : "https://www.youtube.com/embed/dQw4w9WgXcQ"; 

// 5. AUTOMATIC YOUTUBE LINK FIXER
// This automatically converts standard YouTube links into Embed links so they don't break
if (strpos($video_url, 'youtube.com/watch?v=') !== false) {
    // Converts https://www.youtube.com/watch?v=ID to https://www.youtube.com/embed/ID
    $video_url = str_replace('watch?v=', 'embed/', $video_url);
    
    // Remove any extra tracking stuff at the end of the URL (like &t=10s)
    if (($amp_pos = strpos($video_url, '&')) !== false) {
        $video_url = substr($video_url, 0, $amp_pos);
    }
} elseif (strpos($video_url, 'youtu.be/') !== false) {
    // Converts https://youtu.be/ID to https://www.youtube.com/embed/ID
    $video_url = str_replace('youtu.be/', 'youtube.com/embed/', $video_url);
    
    if (($ques_pos = strpos($video_url, '?')) !== false) {
        $video_url = substr($video_url, 0, $ques_pos);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['title']); ?> | Kaushal Classes</title>
    <style>
        /* Dark Theme for Theater Mode */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #1a202c; /* Deep dark blue/gray */
            color: white;
            margin: 0;
            padding: 0;
        }
        
        /* Top Navigation */
        .top-nav {
            background-color: #2d3748;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }
        .top-nav a {
            color: #63b3ed;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }
        .top-nav a:hover {
            color: #90cdf4;
        }
        .user-badge {
            color: #a0aec0;
            font-size: 0.9rem;
        }
        
        /* Video Player Area */
        .video-container {
            width: 100%;
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
            box-sizing: border-box;
        }
        
        /* This wrapper forces the iframe to maintain a perfect 16:9 ratio */
        .iframe-wrapper {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
            height: 0;
            overflow: hidden;
            background-color: #000;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8);
            border: 1px solid #4a5568;
        }
        
        .iframe-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Course Details Below Video */
        .course-info {
            max-width: 1100px;
            margin: 0 auto 60px auto;
            padding: 30px;
            background-color: #2d3748;
            border-radius: 10px;
            box-sizing: border-box;
            border: 1px solid #4a5568;
        }
        .course-info h1 {
            margin-top: 0;
            color: #edf2f7;
            font-size: 2rem;
            border-bottom: 2px solid #4a5568;
            padding-bottom: 15px;
        }
        .course-info p {
            line-height: 1.8;
            color: #e2e8f0;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>

    <div class="top-nav">
        <a href="dashboard.php">← Back to My Learning Library</a>
        <span class="user-badge">Logged in as: <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></span>
    </div>

    <div class="video-container">
        <div class="iframe-wrapper">
            <iframe src="<?php echo htmlspecialchars($video_url); ?>" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
        </div>
    </div>

    <div class="course-info">
        <h1><?php echo htmlspecialchars($course['title']); ?></h1>
        <p><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
    </div>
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
        <div class="whatsapp-tooltip">💬 Ask a doubt!</div>
        <a href="https://wa.me/917990712123?text=Hello%20Kaushal%20Classes!%20I%20have%20a%20doubt%20about%20the%20course." target="_blank" class="whatsapp-btn" title="Chat on WhatsApp">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </a>
    </div>

</body>
</html>