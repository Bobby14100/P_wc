<?php
session_start();
include 'db.php';

// Security: Sirf admin is page ko dekh sakta hai
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') { 
    header("Location: login.php"); 
    exit(); 
}

// Database se sabhi students ko fetch karna
$sql = "SELECT * FROM users WHERE role='student' ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students - Punjab Warrior Classes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; height: 100vh; background: #f0f4f8; overflow: hidden; }
        
        /* Same Sidebar as Admin Dashboard */
        .sidebar { width: 250px; background: #0a192f; color: white; display: flex; flex-direction: column; padding: 20px 0; z-index: 100; box-shadow: 4px 0 15px rgba(0,0,0,0.1); }
        .sidebar-brand { font-size: 20px; font-weight: bold; text-align: center; color: #ff6b6b; margin-bottom: 30px; letter-spacing: 1px; line-height: 1.4; }
        .menu-item { padding: 15px 25px; margin: 5px 15px; border-radius: 8px; cursor: pointer; transition: 0.3s; color: #cbd5e1; font-weight: 500; text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .menu-item:hover, .active { background: #ff6b6b; color: white; transform: translateX(5px); }
        
        /* Main Content */
        .main-content { flex: 1; padding: 40px; overflow-y: auto; animation: fadeIn 0.8s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { color: #0a192f; font-size: 28px; }
        
        /* Data Table Styling */
        .table-container { background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #0a192f; color: white; padding: 18px 20px; font-weight: 600; text-transform: uppercase; font-size: 14px; letter-spacing: 0.5px; }
        td { padding: 15px 20px; border-bottom: 1px solid #f1f5f9; color: #475569; transition: 0.3s; }
        tr:hover td { background: #f8fafc; color: #0a192f; }
        tr:last-child td { border-bottom: none; }
        
        /* Action Buttons */
        .action-btn { padding: 8px 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: bold; transition: 0.3s; color: white; }
        .btn-view { background: #3b82f6; }
        .btn-view:hover { background: #2563eb; transform: scale(1.05); }
        .btn-delete { background: #ef4444; margin-left: 5px; }
        .btn-delete:hover { background: #dc2626; transform: scale(1.05); }
        
        /* Empty State */
        .empty-state { text-align: center; padding: 50px; color: #64748b; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand">Punjab Warrior Classes<br><span style="font-size: 14px; color: #cbd5e1;">Admin Panel</span></div>
        <a href="admin_dashboard.php" class="menu-item">📊 Dashboard</a>
        <a href="manage_students.php" class="menu-item active">👨‍🎓 Student DB</a>
        <a href="admin_upload.php" class="menu-item">📚 Upload Course</a>
        <a href="logout.php" class="menu-item" style="margin-top: auto;">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Student Database</h1>
            <div style="background: white; padding: 10px 20px; border-radius: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); color: #64748b; font-weight: bold;">
                Total Students: <?php echo $result->num_rows; ?>
            </div>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email Address</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) { 
                    ?>
                        <tr>
                            <td style="font-weight: bold; color: #0a192f;">#<?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td>
                                <!-- Visual badge for active status -->
                                <span style="background: #dcfce3; color: #166534; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold;">Active</span>
                            </td>
                            <td>
                                <button class="action-btn btn-view" onclick="alert('Viewing records for <?php echo $row['name']; ?>')">View Details</button>
                                <button class="action-btn btn-delete" onclick="confirm('Are you sure you want to remove this student?')">Remove</button>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5'><div class='empty-state'><h3>No students registered yet.</h3><p>Share your platform link to get started.</p></div></td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>