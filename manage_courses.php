<?php
session_start();
include 'db.php';

// Course Delete Logic
if (isset($_GET['delete_id'])) {
    $del_id = $_GET['delete_id'];
    $conn->query("DELETE FROM courses WHERE id = '$del_id'");
    echo "<script>alert('Course Deleted Successfully!'); window.location.href='manage_courses.php';</script>";
}

// Saare courses fetch karna
$result = $conn->query("SELECT * FROM courses ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Courses - Admin Panel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f7f6; display: flex; height: 100vh; }
        
        /* Sidebar styling */
        .sidebar { width: 250px; background: #0a192f; color: white; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { color: #ff6b6b; font-size: 20px; }
        .menu { display: flex; flex-direction: column; padding: 20px 0; flex: 1; }
        .menu a { padding: 15px 25px; color: #a0aec0; text-decoration: none; display: block; border-left: 4px solid transparent; transition: 0.3s; }
        .menu a:hover, .menu a.active { background: rgba(255,255,255,0.05); color: white; border-left-color: #ff6b6b; }

        /* Content Area */
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        h2 { color: #0a192f; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #0a192f; color: white; }
        
        .btn-edit { background: #3b82f6; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; margin-right: 5px; }
        .btn-delete { background: #ef4444; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn-edit:hover { background: #2563eb; }
        .btn-delete:hover { background: #dc2626; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>⚙️ Admin Control</h2>
        </div>
        <div class="menu">
            <a href="admin_dashboard.php">🏠 Dashboard</a>
            <a href="admin_upload.php">📦 Add New Course</a>
            <a href="manage_courses.php" class="active">🛠️ Manage Courses</a>
            <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
        </div>
    </div>

    <!-- Main Workspace -->
    <div class="main-content">
        <h2>Manage Uploaded Courses</h2>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Title</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0) { 
                    while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td>₹<?php echo $row['price']; ?></td>
                        <td>
                            <a href="edit_course.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                            <a href="manage_courses.php?delete_id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this course?');">Delete</a>
                        </td>
                    </tr>
                <?php } } else { ?>
                    <tr><td colspan="4" style="text-align: center; color: #666;">No courses found!</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>