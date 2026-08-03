<?php
session_start();

// Security Check: Agar user admin nahi hai to use login page par bhej do
/*
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Punjab Warrior Classes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; height: 100vh; background-color: #f4f7f6; color: #333; }
        
        /* Sidebar */
        .sidebar { width: 250px; background: #0a192f; color: white; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { color: #ff6b6b; font-size: 22px; }
        
        .menu { display: flex; flex-direction: column; padding: 20px 0; flex: 1; }
        .menu a { padding: 15px 25px; color: #a0aec0; text-decoration: none; display: block; border-left: 4px solid transparent; transition: 0.3s; font-size: 16px; }
        .menu a:hover, .menu a.active { background: rgba(255,255,255,0.05); color: white; border-left-color: #ff6b6b; }
        
        .logout { margin-top: auto; padding: 15px 25px; background: #ef4444; color: white; text-align: center; text-decoration: none; font-weight: bold; }
        .logout:hover { background: #dc2626; }

        /* Main Content */
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        
        /* Cards Grid */
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; transition: 0.3s; text-decoration: none; color: inherit; border-top: 4px solid transparent; display: block; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px rgba(0,0,0,0.1); border-top-color: #ff6b6b; }
        .card h3 { margin-bottom: 10px; color: #0a192f; }
        .card p { color: #666; font-size: 14px; }
        .card-icon { font-size: 40px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>⚙️ Admin Control</h2>
            <p style="font-size: 12px; margin-top: 5px; color: #a0aec0;">Punjab Warrior Classes</p>
        </div>
        
        <div class="menu">
            <a href="admin_dashboard.php" class="active">🏠 Dashboard</a>
            <a href="add_course.php">Add Course</a>
            <a href="manage_courses.php">🛠️ Manage Courses</a>
            <a href="add_content.php">📄 Upload PDF/Video</a>
            <a href="add_test.php">📝 Create Mock Test</a>
            <a href="add_live.php">🔴 Schedule Live Class</a>
            <a href="whiteboard.php" target="_blank" style="color: #ff6b6b; font-weight: bold;">✍️ Open Pro Board</a>
        </div>
        
        <a href="login.php" class="logout">Log Out</a>
    </div>

    <!-- Main Workspace -->
    <div class="main-content">
        <div class="header">
            <h1>Welcome, Admin</h1>
            <p><?php echo date("l, jS F Y"); ?></p>
        </div>

        <div class="grid">
            <a href="whiteboard.php" target="_blank" class="card" style="border-top-color: #3b82f6;">
                <div class="card-icon">✍️</div>
                <h3>Start Teaching</h3>
                <p>Launch the interactive digital whiteboard</p>
            </a>

            <!-- Yahan pehle admin_upload.php tha, ab ise add_course.php kar diya hai -->
            <a href="add_course.php" class="card">
                <div class="card-icon">📚</div>
                <h3>New Course</h3>
                <p>Create a new course package & set price</p>
            </a>

            <a href="add_content.php" class="card">
                <div class="card-icon">🎥</div>
                <h3>Upload Material</h3>
                <p>Add Videos (MP4) and Study Notes (PDF)</p>
            </a>

            <a href="add_test.php" class="card">
                <div class="card-icon">📝</div>
                <h3>Mock Tests</h3>
                <p>Add multiple choice questions for students</p>
            </a>
            
            <a href="add_live.php" class="card">
                <div class="card-icon">🔴</div>
                <h3>Live Classes</h3>
                <p>Embed YouTube Live or Zoom links</p>
            </a>
        </div>
    </div>

</body>
</html>