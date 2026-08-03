<?php
session_start();
include 'db.php';

// Check karna ki user student hai ya nahi
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$student_name = $_SESSION['user_name'];

// 1. Student ke enrolled/purchased courses fetch karna (Free courses + Purchased courses)
$enrolled_courses = $conn->query("
    SELECT c.* FROM courses c 
    WHERE c.course_type = 'free' 
    UNION 
    SELECT c.* FROM courses c 
    JOIN student_purchases sp ON c.id = sp.course_id 
    WHERE sp.student_id = '$student_id'
");

// 2. Available Mock Tests fetch karna
$tests = $conn->query("SELECT * FROM tests ORDER BY id DESC");

// 3. Live classes fetch karna jo student ke purchased courses se related hain
$live_classes = $conn->query("
    SELECT c.title as course_title, cc.title as live_title, cc.content_url 
    FROM course_contents cc
    JOIN courses c ON cc.course_id = c.id
    WHERE (c.course_type = 'free' OR c.id IN (SELECT course_id FROM student_purchases WHERE student_id = '$student_id')) 
    AND cc.type = 'video'
    ORDER BY cc.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - Punjab Warrior Classes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f7f6; display: flex; height: 100vh; overflow: hidden; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: #0a192f; color: white; display: flex; flex-direction: column; }
        .sidebar-header { padding: 25px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { color: #ff6b6b; font-size: 18px; }
        .menu { display: flex; flex-direction: column; padding: 20px 0; flex: 1; }
        .menu a { padding: 15px 25px; color: #a0aec0; text-decoration: none; display: block; border-left: 4px solid transparent; transition: 0.3s; font-size: 15px; }
        .menu a:hover, .menu a.active { background: rgba(255,255,255,0.05); color: white; border-left-color: #ff6b6b; }

        /* Main Content Workspace */
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        h1 { color: #0a192f; margin-bottom: 5px; }
        .welcome-text { color: #666; margin-bottom: 30px; }
        
        .section-title { font-size: 20px; color: #0a192f; margin: 30px 0 15px 0; border-bottom: 2px solid #ff6b6b; display: inline-block; padding-bottom: 3px; }
        
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between; border-top: 3px solid #0a192f; }
        .card h3 { color: #0a192f; margin-bottom: 10px; font-size: 18px; }
        .card p { color: #666; font-size: 14px; margin-bottom: 15px; }
        
        .btn { background: #0a192f; color: white; text-align: center; padding: 10px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.3s; display: block; }
        .btn:hover { background: #ff6b6b; }
        .btn-test { background: #10b981; }
        .btn-test:hover { background: #059669; }
        .btn-live { background: #ef4444; }
        .btn-live:hover { background: #dc2626; }
        
        .empty-msg { color: #666; font-size: 14px; background: white; padding: 15px; border-radius: 8px; border: 1px dashed #cbd5e1; }
    </style>
</head>
<body>

    <!-- Unified Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>🛡️ Student Dashboard</h2>
        </div>
        <div class="menu">
            <a href="student_dashboard.php" class="active">📊 Overview & Courses</a>
            <a href="index.php">🏠 Browse All Courses</a>
            <a href="logout.php" style="color: #ef4444; margin-top: auto;">🚪 Logout</a>
        </div>
    </div>

    <!-- Main Workspace -->
    <div class="main-content">
        <h1>Welcome Back, <?php echo htmlspecialchars($student_name); ?>!</h1>
        <p class="welcome-text">Here is everything you need for your exam preparation in one place.</p>

        <!-- Section 1: Enrolled / Free Courses -->
        <h2 class="section-title">📚 My Enrolled & Free Courses</h2>
        <div class="grid">
            <?php if ($enrolled_courses && $enrolled_courses->num_rows > 0) { 
                while($course = $enrolled_courses->fetch_assoc()) { ?>
                <div class="card">
                    <div>
                        <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($course['description'], 0, 70)); ?>...</p>
                    </div>
                    <a href="view_course.php?course_id=<?php echo $course['id']; ?>" class="btn">Continue Learning</a>
                </div>
            <?php } } else { ?>
                <div class="empty-msg">You haven't enrolled in any courses yet. <a href="index.php" style="color: #ff6b6b; font-weight: bold;">Browse Courses</a></div>
            <?php } ?>
        </div>

        <!-- Section 2: Mock Tests -->
        <h2 class="section-title">📝 Practice Mock Tests</h2>
        <div class="grid">
            <?php if ($tests && $tests->num_rows > 0) { 
                while($test = $tests->fetch_assoc()) { ?>
                <div class="card" style="border-top-color: #10b981;">
                    <div>
                        <h3><?php echo htmlspecialchars($test['title']); ?></h3>
                        <p>Test your knowledge and get instant scores.</p>
                    </div>
                    <a href="take_test.php?test_id=<?php echo $test['id']; ?>" class="btn btn-test">Start Test Now</a>
                </div>
            <?php } } else { ?>
                <div class="empty-msg">No mock tests available right now. Check back soon!</div>
            <?php } ?>
        </div>

        <!-- Section 3: Live Classes / Video Updates -->
        <h2 class="section-title">🔴 Live Sessions & Lectures</h2>
        <div class="grid">
            <?php if ($live_classes && $live_classes->num_rows > 0) { 
                while($live = $live_classes->fetch_assoc()) { ?>
                <div class="card" style="border-top-color: #ef4444;">
                    <div>
                        <span style="font-size: 11px; background: #fee2e2; color: #b91c1c; padding: 2px 8px; border-radius: 4px; font-weight: bold;"><?php echo htmlspecialchars($live['course_title']); ?></span>
                        <h3 style="margin-top: 8px;"><?php echo htmlspecialchars($live['live_title']); ?></h3>
                    </div>
                    <a href="<?php echo htmlspecialchars($live['content_url']); ?>" target="_blank" class="btn btn-live">Watch Session</a>
                </div>
            <?php } } else { ?>
                <div class="empty-msg">No active live sessions right now.</div>
            <?php } ?>
        </div>
    </div>

</body>
</html>