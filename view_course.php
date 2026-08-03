<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? $_GET['course_id'] : 0;

$course_query = $conn->query("SELECT * FROM courses WHERE id = '$course_id'");
if (!$course_query || $course_query->num_rows == 0) {
    die("Course not found!");
}
$course = $course_query->fetch_assoc();

$is_free = ($course['price'] == 0 || (isset($course['course_type']) && $course['course_type'] == 'free'));
$is_admin = (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin');

$is_purchased = false;
$check_access = $conn->query("SHOW TABLES LIKE 'student_purchases'");
if ($check_access && $check_access->num_rows > 0) {
    $purchased_query = $conn->query("SELECT * FROM student_purchases WHERE student_id = '$student_id' AND course_id = '$course_id'");
    if ($purchased_query && $purchased_query->num_rows > 0) {
        $is_purchased = true;
    }
}

if (!$is_free && !$is_admin && !$is_purchased) {
    header("Location: checkout.php?course_id=$course_id");
    exit();
}

$videos_query = $conn->query("SELECT * FROM course_contents WHERE course_id = '$course_id' AND type = 'video' ORDER BY id ASC");
$notes_query = $conn->query("SELECT * FROM course_contents WHERE course_id = '$course_id' AND type != 'video' ORDER BY id ASC");
$tests_query = $conn->query("SELECT * FROM tests WHERE course_id = '$course_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($course['title']); ?> - Professional Learning Hub</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f1f5f9; display: flex; flex-direction: column; height: 100vh; overflow: hidden; }
        
        .top-navbar { background: linear-gradient(135deg, #0a192f 0%, #0a192f 100%); color: white; padding: 12px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .logo-area { display: flex; align-items: center; gap: 12px; font-size: 18px; font-weight: bold; color: white; text-decoration: none; }
        
        .workspace { display: flex; flex: 1; overflow: hidden; }
        
        .sidebar { width: 340px; background: white; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; overflow-y: auto; }
        .sidebar-header { padding: 18px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; font-weight: bold; color: #1e293b; font-size: 15px; }
        
        .folder-group { padding: 12px 15px; border-bottom: 1px solid #f1f5f9; }
        .folder-name { font-size: 13px; font-weight: 700; color: #475569; display: flex; align-items: center; gap: 8px; margin-bottom: 8px; text-transform: uppercase; }
        
        .tree-item { background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 14px; border-radius: 8px; margin-bottom: 6px; text-decoration: none; display: flex; align-items: center; gap: 10px; transition: 0.2s; }
        .tree-item:hover { background: #e0e7ff; border-color: #818cf8; }
        .item-icon { font-size: 15px; }
        .item-title { font-size: 13px; font-weight: 600; color: #334155; flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .test-tree-item { background: #ecfdf5; border-color: #a7f3d0; }
        .test-tree-item:hover { background: #d1fae5; }

        .center-content { flex: 1; padding: 30px; display: flex; flex-direction: column; justify-content: center; align-items: center; background: #f8fafc; text-align: center; }
        .welcome-box { background: white; padding: 50px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 600px; border: 1px solid #e2e8f0; }
        .welcome-box h2 { font-size: 26px; color: #0a192f; margin-bottom: 15px; }
        .welcome-box p { color: #64748b; font-size: 15px; margin-bottom: 25px; line-height: 1.6; }
        .back-home-btn { background: #0a192f; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px; font-weight: 600; font-size: 14px; display: inline-block; transition: 0.2s; }
        .back-home-btn:hover { background: #0a192f; }
    </style>
</head>
<body>

    <div class="top-navbar">
        <a href="index.php" class="logo-area">
            <span>🎓</span> Punjab Warrior Classes
        </a>
        <div style="font-size: 14px; font-weight: 600; background: rgba(255,255,255,0.2); padding: 6px 15px; border-radius: 20px;">
            <?php echo htmlspecialchars($course['title']); ?>
        </div>
    </div>

    <div class="workspace">
        
        <div class="sidebar">
            <div class="sidebar-header">
                <span>Course Content</span>
                <span>📂</span>
            </div>

            <!-- Videos -->
            <div class="folder-group">
                <div class="folder-name">📁 Video Lectures</div>
                <?php 
                if ($videos_query && $videos_query->num_rows > 0) { 
                    while($vid = $videos_query->fetch_assoc()) { 
                ?>
                    <a href="view_item.php?content_id=<?php echo $vid['id']; ?>" class="tree-item" target="_blank">
                        <span class="item-icon">▶️</span>
                        <span class="item-title"><?php echo htmlspecialchars($vid['title']); ?></span>
                    </a>
                <?php } } else { ?>
                    <p style="font-size: 12px; color: #94a3b8; padding-left: 5px;">No videos uploaded.</p>
                <?php } ?>
            </div>

            <!-- PDFs / Notes -->
            <div class="folder-group">
                <div class="folder-name">📁 Study Notes & PDFs</div>
                <?php 
                if ($notes_query && $notes_query->num_rows > 0) { 
                    while($note = $notes_query->fetch_assoc()) { 
                ?>
                    <a href="view_item.php?content_id=<?php echo $note['id']; ?>" class="tree-item" target="_blank">
                        <span class="item-icon">📄</span>
                        <span class="item-title"><?php echo htmlspecialchars($note['title']); ?></span>
                    </a>
                <?php } } else { ?>
                    <p style="font-size: 12px; color: #94a3b8; padding-left: 5px;">No PDFs available.</p>
                <?php } ?>
            </div>

            <!-- Tests -->
            <div class="folder-group" style="border-bottom: none;">
                <div class="folder-name" style="color: #059669;">📝 Practice Tests & Quizzes</div>
                <?php 
                if ($tests_query && $tests_query->num_rows > 0) { 
                    while($t = $tests_query->fetch_assoc()) { 
                ?>
                    <a href="take_test.php?test_id=<?php echo $t['id']; ?>" class="tree-item test-tree-item" target="_blank">
                        <span class="item-icon">✨</span>
                        <span class="item-title" style="color: #065f46;"><?php echo htmlspecialchars($t['title']); ?></span>
                    </a>
                <?php } } else { ?>
                    <p style="font-size: 12px; color: #94a3b8; padding-left: 5px;">No tests added.</p>
                <?php } ?>
            </div>
        </div>

        <div class="center-content">
            <div class="welcome-box">
                <h2>Welcome to <?php echo htmlspecialchars($course['title']); ?>! 🎉</h2>
                <p>Left sidebar se kisi bhi Video, PDF ya Study Material par click karein. Wo ek naye full-screen page par open hogi jahan aap apni marzi se full screen view ka anand le sakte hain.</p>
                <a href="index.php" class="back-home-btn">← Back to Home Dashboard</a>
            </div>
        </div>

    </div>

</body>
</html>