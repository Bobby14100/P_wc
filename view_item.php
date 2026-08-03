<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$content_id = isset($_GET['content_id']) ? $_GET['content_id'] : 0;
$query = $conn->query("SELECT * FROM course_contents WHERE id = '$content_id'");

if (!$query || $query->num_rows == 0) {
    die("<h2 style='text-align:center; margin-top:50px; font-family:sans-serif;'>Content not found!</h2>");
}

$content = $query->fetch_assoc();
$course_id = $content['course_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($content['title']); ?> - Full View</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #0a192f; color: white; display: flex; flex-direction: column; height: 100vh; overflow: hidden; }
        
        .header { background: #1e293b; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .title { font-size: 18px; font-weight: bold; color: #38bdf8; }
        .back-btn { background: #ef4444; color: white; text-decoration: none; padding: 8px 18px; border-radius: 8px; font-weight: 600; font-size: 14px; transition: 0.2s; }
        .back-btn:hover { background: #dc2626; }

        .viewer-container { flex: 1; display: flex; justify-content: center; align-items: center; padding: 20px; background: #000; position: relative; }
        
        video, iframe { width: 100%; height: 100%; max-height: calc(100vh - 80px); border: none; outline: none; }
        embed { width: 100%; height: 100%; max-height: calc(100vh - 80px); border: none; }
        img { max-width: 100%; max-height: calc(100vh - 80px); object-fit: contain; }
    </style>
</head>
<body>

    <div class="header">
        <div class="title">📄 <?php echo htmlspecialchars($content['title']); ?></div>
        <a href="view_course.php?course_id=<?php echo $course_id; ?>" class="back-btn">← Back to Course</a>
    </div>

    <div class="viewer-container">
        <?php 
        $url = $content['content_url'];
        $type = $content['type'];

        if ($type == 'video') {
            if (strpos($url, 'uploads/') === 0) {
                echo '<video controls controlsList="nodownload" autoplay><source src="' . htmlspecialchars($url) . '" type="video/mp4">Your browser does not support the video tag.</video>';
            } else {
                if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
                    if (strpos($url, 'embed/') === false) {
                        $url = str_replace('watch?v=', 'embed/', $url);
                    }
                }
                echo '<iframe src="' . htmlspecialchars($url) . '" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>';
            }
        } elseif ($type == 'pdf' || strtolower(pathinfo($url, PATHINFO_EXTENSION)) == 'pdf') {
            echo '<embed src="' . htmlspecialchars($url) . '" type="application/pdf">';
        } else {
            echo '<img src="' . htmlspecialchars($url) . '" alt="Content Image">';
        }
        ?>
    </div>

</body>
</html>