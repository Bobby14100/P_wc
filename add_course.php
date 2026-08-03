<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$success_msg = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $course_type = ($price == 0) ? 'free' : 'paid';

    // Thumbnail Image Upload Logic
    $thumbnail = "";
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        $file_name = $_FILES['thumbnail']['name'];
        $file_tmp = $_FILES['thumbnail']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_ext)) {
            // Ensure uploads directory exists
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            $new_file_name = "course_" . time() . "_" . rand(1000, 9999) . "." . $file_ext;
            $upload_path = "uploads/" . $new_file_name;

            if (move_uploaded_file($file_tmp, $upload_path)) {
                $thumbnail = $upload_path;
            }
        }
    }

    // Check if table has thumbnail column, if not insert accordingly or update table structure safely
    $sql = "INSERT INTO courses (title, description, price, course_type, thumbnail) VALUES ('$title', '$description', '$price', '$course_type', '$thumbnail')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Course Launched Successfully with Thumbnail!'); window.location.href='admin_dashboard.php';</script>";
        exit();
    } else {
        // Fallback if thumbnail column doesn't exist in database yet
        $sql_fallback = "INSERT INTO courses (title, description, price, course_type) VALUES ('$title', '$description', '$price', '$course_type')";
        if ($conn->query($sql_fallback) === TRUE) {
            echo "<script>alert('Course Launched Successfully!'); window.location.href='admin_dashboard.php';</script>";
            exit();
        } else {
            $error_msg = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Launch New Course - Admin Panel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: linear-gradient(135deg, #0a192f 0%, #1e3a8a 100%); color: #333; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 30px 20px; }
        
        .main-container { width: 100%; max-width: 650px; background: white; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.25); overflow: hidden; animation: fadeInUp 0.8s ease; }
        
        .form-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 35px; text-align: center; }
        .form-header h2 { font-size: 28px; margin-bottom: 8px; font-weight: 700; letter-spacing: 0.5px; }
        .form-header p { font-size: 14px; color: #d1fae5; }

        .form-body { padding: 40px; }
        
        .input-group { margin-bottom: 22px; }
        label { font-weight: 700; display: block; margin-bottom: 8px; color: #1e293b; font-size: 14px; }
        input[type="text"], input[type="number"], textarea, input[type="file"] { width: 100%; padding: 14px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 15px; transition: all 0.3s ease; outline: none; background: #f8fafc; }
        
        input:focus, textarea:focus { border-color: #10b981; background: white; box-shadow: 0 0 0 4px rgba(16,185,129,0.15); }
        
        .file-upload-box { border: 2px dashed #cbd5e1; padding: 20px; border-radius: 10px; text-align: center; background: #f8fafc; cursor: pointer; transition: 0.3s; }
        .file-upload-box:hover { border-color: #10b981; background: #f0fdf4; }
        
        .btn-submit { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; padding: 16px; border-radius: 12px; font-weight: bold; cursor: pointer; width: 100%; font-size: 18px; transition: 0.3s; box-shadow: 0 6px 20px rgba(16,185,129,0.4); margin-top: 15px; }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(16,185,129,0.6); }

        .back-link { display: block; text-align: center; margin-top: 20px; color: #64748b; text-decoration: none; font-weight: 600; transition: 0.2s; }
        .back-link:hover { color: #0a192f; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="main-container">
        <div class="form-header">
            <h2>🚀 Launch New Professional Course</h2>
            <p>Fill in the details and upload a stunning thumbnail for your students</p>
        </div>

        <div class="form-body">
            <?php if(!empty($error_msg)) echo "<p style='color:red; margin-bottom:15px; text-align:center;'>$error_msg</p>"; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                
                <div class="input-group">
                    <label>Course Title</label>
                    <input type="text" name="title" required placeholder="e.g. Advanced Quantitative Aptitude / Punjab GK 2026">
                </div>

                <div class="input-group">
                    <label>Course Description</label>
                    <textarea name="description" rows="4" required placeholder="Write a brief overview of what students will learn in this batch..."></textarea>
                </div>

                <div class="input-group">
                    <label>Course Price (₹)</label>
                    <input type="number" step="0.01" name="price" required placeholder="Enter 0 for Free Batch, or amount like 299 for Paid">
                </div>

                <div class="input-group">
                    <label>Course Thumbnail (JPG, PNG, WEBP format)</label>
                    <div class="file-upload-box">
                        <input type="file" name="thumbnail" accept=".jpg, .jpeg, .png, .webp" required style="border: none; background: transparent; padding: 0; cursor: pointer;">
                        <p style="font-size: 12px; color: #64748b; margin-top: 5px;">Recommended size: 800x450 pixels</p>
                    </div>
                </div>

                <button type="submit" class="btn-submit">✨ Launch Course Now</button>
            </form>

            <a href="admin_dashboard.php" class="back-link">← Back to Admin Dashboard</a>
        </div>
    </div>

</body>
</html>