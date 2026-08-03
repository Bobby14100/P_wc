<?php
session_start();
include 'db.php';

// Check if logged in and is a student
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') { 
    header("Location: login.php"); 
    exit(); 
}

$student_id = $_SESSION['user_id'];

// Database se student ke kharide hue courses ke mock tests nikalna
$sql = "SELECT c.title as course_title, cc.content_title, cc.file_url 
        FROM course_content cc
        JOIN courses c ON cc.course_id = c.id
        JOIN orders o ON c.id = o.course_id
        WHERE o.student_id = '$student_id' AND o.payment_status = 'completed' AND cc.content_type = 'test'
        ORDER BY cc.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mock Test Series - Punjab Warrior Classes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; height: 100vh; background: #0a192f; color: white; overflow: hidden; }
        
        /* Premium Sidebar (Consistent with other pages) */
        .student-sidebar { width: 260px; background: rgba(255,255,255,0.03); border-right: 1px solid rgba(255,255,255,0.05); padding: 20px 0; display: flex; flex-direction: column; backdrop-filter: blur(10px); z-index: 10; }
        .student-profile { text-align: center; margin-bottom: 30px; padding: 0 20px; }
        .avatar { width: 80px; height: 80px; background: #ff6b6b; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: bold; color: white; border: 3px solid white; }
        .menu-btn { padding: 15px 25px; color: #a0aec0; text-decoration: none; display: flex; align-items: center; gap: 15px; border-left: 4px solid transparent; transition: 0.3s; cursor: pointer; }
        .menu-btn:hover, .active { background: rgba(255, 107, 107, 0.1); color: #ff6b6b; border-left: 4px solid #ff6b6b; }
        
        /* Workspace & Animations */
        .workspace { flex: 1; padding: 40px; overflow-y: auto; animation: scaleUp 0.6s ease-out; }
        @keyframes scaleUp { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        
        .page-header { border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px; margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center; }
        .page-header h1 { font-size: 28px; letter-spacing: 1px; color: white; }
        .page-header p { color: #a0aec0; margin-top: 5px; }
        
        /* Stats Box */
        .stats-box { background: rgba(255,107,107,0.1); border: 1px solid #ff6b6b; padding: 10px 20px; border-radius: 8px; color: #ff6b6b; font-weight: bold; }

        /* Test Grid */
        .test-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; }
        
        .test-card { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 25px; transition: 0.4s; position: relative; display: flex; flex-direction: column; }
        .test-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.4); border-color: #ff6b6b; background: rgba(255,255,255,0.06); }
        
        .course-badge { background: rgba(255,255,255,0.1); color: #cbd5e1; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; margin-bottom: 15px; align-self: flex-start; }
        .test-title { font-size: 20px; margin-bottom: 10px; color: white; }
        .test-details { color: #a0aec0; font-size: 14px; margin-bottom: 25px; line-height: 1.6; flex: 1; display: flex; justify-content: space-between; border-top: 1px dashed rgba(255,255,255,0.1); padding-top: 15px; margin-top: 10px; }
        
        .attempt-btn { width: 100%; background: #0a192f; color: white; border: 1px solid #ff6b6b; padding: 12px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; text-align: center; text-decoration: none; display: inline-block; }
        .attempt-btn:hover { background: #ff6b6b; color: white; }
        
        .empty-state { text-align: center; padding: 60px 20px; color: #a0aec0; background: rgba(255,255,255,0.02); border-radius: 15px; border: 1px dashed rgba(255,255,255,0.1); grid-column: 1 / -1; }
    </style>
</head>
<body>

    <div class="student-sidebar">
        <div class="student-profile">
            <div class="avatar"><?php echo substr($_SESSION['user_name'], 0, 1); ?></div>
            <h3><?php echo $_SESSION['user_name']; ?></h3>
            <p style="color: #ff6b6b; font-size: 13px;">Premium Member</p>
        </div>
        
        <a href="student_dashboard.php" class="menu-btn">🏠 Dashboard Home</a>
        <a href="my_courses.php" class="menu-btn">📚 My Enrolled Courses</a>
        <a href="student_tests.php" class="menu-btn active">📝 Mock Test Series</a>
        <a href="student_live_classes.php" class="menu-btn">🔴 Upcoming Live Classes</a>
        <a href="logout.php" class="menu-btn" style="margin-top: auto;">🚪 Logout</a>
    </div>

    <div class="workspace">
        <div class="page-header">
            <div>
                <h1>📝 Assessment & Mock Tests</h1>
                <p>Evaluate your preparation with premium sectional and full-length tests.</p>
            </div>
            <div class="stats-box">
                Active Tests: <?php echo $result->num_rows; ?>
            </div>
        </div>
        
        <div class="test-grid">
            <?php 
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) { 
            ?>
                <div class="test-card">
                    <div class="course-badge"><?php echo htmlspecialchars($row['course_title']); ?></div>
                    <h3 class="test-title"><?php echo htmlspecialchars($row['content_title']); ?></h3>
                    
                    <div class="test-details">
                        <span>⏳ Time: 60 Mins</span>
                        <span>🎯 Marks: 100</span>
                    </div>
                    
                    <!-- File URL can be a link to a Google Form Quiz, a custom quiz page, or a Test PDF -->
                    <a href="<?php echo htmlspecialchars($row['file_url']); ?>" target="_blank" class="attempt-btn">
                        Start Mock Test ➔
                    </a>
                </div>
            <?php 
                }
            } else {
            ?>
                <!-- Example/Placeholder Card if no tests are uploaded yet -->
                <div class="empty-state">
                    <h2 style="color: white; margin-bottom: 10px;">No tests available right now.</h2>
                    <p>When the admin uploads evaluation tests (e.g., Child Development and Pedagogy Mock Test), they will appear here.</p>
                </div>
                
                <!-- Demo Test Card -->
                <div class="test-card" style="opacity: 0.5;">
                    <div class="course-badge">Teaching Cadre Preparation</div>
                    <h3 class="test-title">Child Development and Pedagogy - Sectional 1</h3>
                    <div class="test-details">
                        <span>⏳ Time: 30 Mins</span>
                        <span>🎯 Marks: 50</span>
                    </div>
                    <button class="attempt-btn" disabled style="cursor: not-allowed;">Test Locked</button>
                </div>
            <?php } ?>
        </div>
    </div>

</body>
</html>