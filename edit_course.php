<?php
session_start();
include 'db.php';

// Course ID check karna URL se
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = $conn->query("SELECT * FROM courses WHERE id = '$id'");
    $course = $query->fetch_assoc();
}

// Form submit hone par update query chalana
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['course_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $sql = "UPDATE courses SET title='$title', description='$description', price='$price' WHERE id='$id'";

    if ($conn->query(query: $sql) === TRUE) {
        echo "<script>alert('Course Updated Successfully!'); window.location.href='manage_courses.php';</script>";
    } else {
        $error = "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course - Admin Panel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-box { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 500px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        h2 { color: #0a192f; margin-bottom: 20px; text-align: center; }
        label { font-weight: bold; font-size: 14px; color: #333; display: block; margin-top: 10px; }
        input, textarea { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        textarea { height: 100px; resize: vertical; }
        .btn { width: 100%; background: #ff6b6b; color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 16px; margin-top: 20px; }
        .btn:hover { background: #e05555; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #0a192f; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

    <div class="form-box">
        <h2>Edit Course Details</h2>
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        
        <form method="POST" action="">
            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
            
            <label>Course Title</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($course['title']); ?>" required>
            
            <label>Description</label>
            <textarea name="description" required><?php echo htmlspecialchars($course['description']); ?></textarea>
            
            <label>Price (₹)</label>
            <input type="number" name="price" value="<?php echo $course['price']; ?>" required>
            
            <button type="submit" class="btn">Update Course</button>
        </form>
        
        <a href="manage_courses.php" class="back-link">← Back to Manage Courses</a>
    </div>

</body>
</html>