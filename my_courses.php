<?php
session_start();
include 'db.php';

// Check if logged in and is a student
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') { 
    header("Location: login.php"); 
    exit(); 
}

$student_id = $_SESSION['user_id'];

// Database se sirf wo courses nikalna jo is student ne kharide hain
$sql = "SELECT c.id, c.title, c.description, c.price 
        FROM orders o 
        JOIN courses c ON o.course_id = c.id 
        WHERE o.student_id = '$student_id' AND o.payment_status = 'completed'
        ORDER BY o.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Courses - Punjab Warrior Classes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; height: 100vh; background: #0a192f; color: white; overflow: hidden; }
        
        /* Sidebar Navigation */
        .student-sidebar { width: 260px; background: rgba(255,255,255,0.03); border-right: 1px solid rgba(255,255,255,0.05); padding: 20px 0; display: flex; flex-direction: column; backdrop-filter: blur(10px); z-index: 10; }
        .student-profile { text-align: center; margin-bottom: 30px; padding: 0 20px; }
        .avatar { width: 80px; height: 80px; background: #ff6b6b; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: bold; color: white; border: 3px solid white; }
        .menu-btn { padding: 15px 25px; color: #a0aec0; text-decoration: none; display: flex; align-items: center; gap: 15px; border-left: 4px solid transparent; transition: 0.3s; cursor: pointer; }
        .menu-btn:hover, .active { background: rgba(255, 107, 107, 0.1); color: #ff6b6b; border-left: 4px solid #ff6b6b; }
        
        /* Main Content */
        .workspace { flex: 1; padding: 40px; overflow-y: auto; animation: fadeIn 0.8s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        .page-header { border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px; margin-bottom: 40px; }
        .page-header h1 { font-size: 28px; letter-spacing: 1px; color: white; }
        .page-header p { color: #a0aec0; margin-top: 5px; }

        /* Course Grid */
        .course-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .course-card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 15px; padding: 25px; transition: 0.4s; position: relative; overflow: hidden; display: flex; flex-direction: column; }
        .course-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.3); border-color: #ff6b6b; }
        
        .course-title { font-size: 22px; margin-bottom: 10px; color: white; }
        .course-desc { color: #a0aec0; font-size: 14px; margin-bottom: 25px; line-height: 1.6; flex: 1; }
        
        .study-btn { width: 100%; background: transparent; color: #ff6b6b; border: 2px solid #ff6b6b; padding: 12px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; text-align: center; text-decoration: none; }
        .study-btn:hover { background: #ff6b6b; color: white; }
        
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
        <a href="my_courses.php" class="menu-btn active">📚 My Enrolled Courses</a>
        <a href="#" class="menu-btn">📝 Mock Test Series</a>
        <a href="student_live_classes.php" class="menu-btn">🔴 Upcoming Live Classes</a>
        <a href="logout.php" class="menu-btn" style="margin-top: auto;">🚪 Logout</a>
    </div>

    <div class="workspace">
        <div class="page-header">
            <h1>📚 My Learning Library</h1>
            <p>Access your video lectures, shortcut charts, and study notes.</p>
        </div>
        
        <div class="course-grid">
            <?php 
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) { 
            ?>
                <div class="course-card">
                    <h3 class="course-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p class="course-desc"><?php echo htmlspecialchars($row['description']); ?></p>
                    
                    <!-- Ye button student ko view_course.php par bhejega jahan wo video/pdf dekh sakta hai -->
                    <a href="view_course.php?course_id=<?php echo $row['id']; ?>" class="study-btn">
                        Open Study Material ➔
                    </a>
                </div>
            <?php 
                }
            } else {
            ?>
                <div class="empty-state">
                    <h2 style="color: white; margin-bottom: 10px;">You haven't enrolled in any courses yet.</h2>
                    <p>Go to the main page to purchase courses like Indian Polity - Union & its Territory or Quantitative Aptitude.</p>
                    <a href="index.php" class="study-btn" style="display: inline-block; width: auto; margin-top: 20px; padding: 12px 30px;">Explore Courses</a>
                </div>
            <?php } ?>
        </div>
    </div>

</body>
</html>