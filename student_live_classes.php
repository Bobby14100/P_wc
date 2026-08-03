<?php
session_start();
include 'db.php';

// Security: Check if logged in and is a student
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') { 
    header("Location: login.php"); 
    exit(); 
}

$student_id = $_SESSION['user_id'];

// SQL: Get live links ONLY for courses this specific student has purchased
$sql = "SELECT c.title as course_title, cc.content_title, cc.file_url 
        FROM course_content cc
        JOIN courses c ON cc.course_id = c.id
        JOIN orders o ON c.id = o.course_id
        WHERE o.student_id = '$student_id' AND o.payment_status = 'completed' AND cc.content_type = 'live_link'
        ORDER BY cc.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Live Classes - Punjab Warrior Classes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; height: 100vh; background: #0a192f; color: white; overflow: hidden; }
        
        /* Sidebar (Same as Student Dashboard for consistency) */
        .student-sidebar { width: 260px; background: rgba(255,255,255,0.03); border-right: 1px solid rgba(255,255,255,0.05); padding: 20px 0; display: flex; flex-direction: column; backdrop-filter: blur(10px); z-index: 10; }
        .student-profile { text-align: center; margin-bottom: 30px; padding: 0 20px; }
        .avatar { width: 80px; height: 80px; background: #ff6b6b; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: bold; color: white; border: 3px solid white; box-shadow: 0 0 15px rgba(255, 107, 107, 0.5); }
        .menu-btn { padding: 15px 25px; color: #a0aec0; text-decoration: none; display: flex; align-items: center; gap: 15px; border-left: 4px solid transparent; transition: 0.3s; cursor: pointer; }
        .menu-btn:hover, .active { background: rgba(255, 107, 107, 0.1); color: #ff6b6b; border-left: 4px solid #ff6b6b; }
        
        /* Main Content Area */
        .workspace { flex: 1; padding: 40px; overflow-y: auto; position: relative; animation: slideIn 0.8s ease-out; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: translateX(0); } }
        
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px; }
        .page-header h1 { font-size: 28px; letter-spacing: 1px; display: flex; align-items: center; gap: 15px; }
        
        /* Pulsing Animation for Live indicator */
        .live-dot { width: 15px; height: 15px; background-color: #ff3333; border-radius: 50%; display: inline-block; box-shadow: 0 0 0 0 rgba(255, 51, 51, 0.7); animation: pulse 1.5s infinite; }
        @keyframes pulse { 
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 51, 51, 0.7); } 
            70% { transform: scale(1); box-shadow: 0 0 0 15px rgba(255, 51, 51, 0); } 
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 51, 51, 0); } 
        }

        /* Live Class Grid */
        .live-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; }
        .live-card { background: linear-gradient(145deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02)); padding: 25px; border-radius: 15px; border: 1px solid rgba(255,107,107,0.3); transition: 0.4s; cursor: pointer; position: relative; overflow: hidden; }
        .live-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(255,107,107,0.15); border-color: #ff6b6b; }
        
        .course-tag { background: rgba(255,255,255,0.1); color: #cbd5e1; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; margin-bottom: 15px; }
        .live-card h3 { font-size: 22px; margin-bottom: 15px; color: white; }
        
        .join-btn { width: 100%; background: #ff6b6b; color: white; padding: 12px; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; display: flex; justify-content: center; align-items: center; gap: 10px; text-decoration: none; }
        .join-btn:hover { background: #e05555; }
        
        .empty-state { text-align: center; padding: 60px 20px; color: #a0aec0; background: rgba(255,255,255,0.02); border-radius: 15px; border: 1px dashed rgba(255,255,255,0.1); }
    </style>
</head>
<body>

    <div class="student-sidebar">
        <div class="student-profile">
            <div class="avatar"><?php echo substr($_SESSION['user_name'], 0, 1); ?></div>
            <h3><?php echo $_SESSION['user_name']; ?></h3>
            <p style="color: #ff6b6b; font-size: 13px;">Premium Member</p>
        </div>
        
        <a href="student_dashboard.php" class="menu-btn">📚 My Enrolled Courses</a>
        <a href="#" class="menu-btn">📝 Mock Test Series</a>
        <a href="student_live_classes.php" class="menu-btn active"><span class="live-dot" style="width:10px; height:10px;"></span> Upcoming Live Classes</a>
        <a href="#" class="menu-btn">📄 Revision Notes & PDFs</a>
        <a href="#" class="menu-btn">📊 My Performance</a>
        <a href="logout.php" class="menu-btn" style="margin-top: auto;">🚪 Logout</a>
    </div>

    <div class="workspace">
        <div class="page-header">
            <h1><span class="live-dot"></span> Live Sessions & Broadcasts</h1>
            <p style="color: #a0aec0;">Join your scheduled classes in real-time</p>
        </div>
        
        <div class="live-grid">
            <?php 
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) { 
            ?>
                <!-- Dynamic Card fetching from database -->
                <div class="live-card">
                    <div class="course-tag"><?php echo htmlspecialchars($row['course_title']); ?></div>
                    <h3><?php echo htmlspecialchars($row['content_title']); ?></h3>
                    <p style="color: #a0aec0; font-size: 14px; margin-bottom: 25px;">Ensure you have a stable internet connection before joining the stream.</p>
                    
                    <!-- Direct link to the embedded live viewer -->
                    <a href="<?php echo htmlspecialchars($row['file_url']); ?>" target="_blank" class="join-btn">
                        ▶ Join Live Class Now
                    </a>
                </div>
            <?php 
                }
            } else {
            ?>
                <!-- Show this if no live links exist yet -->
                <div style="grid-column: 1 / -1;">
                    <div class="empty-state">
                        <div class="live-dot" style="background-color: #a0aec0; animation: none; margin-bottom: 20px; width: 20px; height: 20px;"></div>
                        <h2>No Live Classes Scheduled</h2>
                        <p style="margin-top: 10px;">Whenever the admin schedules a live session for your purchased courses (like Indian Polity or Child Development and Pedagogy), it will appear here.</p>
                    </div>
                </div>
            <?php } ?>
            
            <!-- Placeholder Card for Demonstration (Even if DB is empty) -->
            <?php if ($result->num_rows == 0) { ?>
            <div class="live-card">
                <div class="course-tag">Indian Polity</div>
                <h3>Union & its Territory - Doubt Session</h3>
                <p style="color: #a0aec0; font-size: 14px; margin-bottom: 25px;">Ensure you have a stable internet connection before joining the stream.</p>
                <button class="join-btn" onclick="alert('This is a demo card. Upload a live link from Admin Panel to see real ones!')">▶ Join Live Class Now</button>
            </div>
            <?php } ?>
            
        </div>
    </div>

</body>
</html>