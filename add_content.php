<?php
include 'db.php';

// Form submit hone par processing
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["content_file"])) {
    $course_id = $_POST['course_id'];
    $content_title = $_POST['content_title'];
    $content_type = $_POST['content_type'];
    
    // File upload settings
    $target_dir = "uploads/" . $content_type . "s/"; // e.g., uploads/videos/ or uploads/pdfs/
    $file_name = basename($_FILES["content_file"]["name"]);
    
    // File ke naam me space hata kar underscore lagana taaki error na aaye
    $file_name = str_replace(" ", "_", $file_name); 
    $target_file = $target_dir . time() . "_" . $file_name;
    
    $file_extension = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Basic security check (Allow only MP4 for videos, PDF for notes)
    $uploadOk = 1;
    if ($content_type == 'video' && $file_extension != "mp4") {
        $error_message = "Sorry, only MP4 files are allowed for videos.";
        $uploadOk = 0;
    } elseif ($content_type == 'pdf' && $file_extension != "pdf") {
        $error_message = "Sorry, only PDF files are allowed for notes.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        // File ko folder me move karna
        if (move_uploaded_file($_FILES["content_file"]["tmp_name"], $target_file)) {
            // Database me file ka rasta (URL/Path) save karna
            $sql = "INSERT INTO course_content (course_id, content_type, file_url) VALUES ('$course_id', '$content_type', '$target_file')";
            
            if ($conn->query($sql) === TRUE) {
                $success_message = "File uploaded and added to course successfully!";
            } else {
                $error_message = "Database Error: " . $conn->error;
            }
        } else {
            $error_message = "Sorry, there was an error uploading your file.";
        }
    }
}

// Courses list nikalna dropdown ke liye
$courses_result = $conn->query("SELECT id, title FROM courses");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Upload Video / PDF</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f4; padding: 50px; }
        .admin-form { background: #fff; padding: 30px; border-radius: 10px; max-width: 500px; margin: auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        .btn { background: #0a192f; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; margin-top: 10px;}
        .btn:hover { background: #ff6b6b; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="admin-form">
    <h2>Upload Study Material</h2>
    
    <?php 
    if(isset($success_message)) echo "<div class='alert success'>$success_message</div>"; 
    if(isset($error_message)) echo "<div class='alert error'>$error_message</div>"; 
    ?>

    <!-- enctype="multipart/form-data" zaroori hai file upload ke liye -->
    <form method="POST" action="" enctype="multipart/form-data">
        
        <label>Select Course:</label>
        <select name="course_id" required>
            <option value="">-- Choose a Course --</option>
            <option value="test">Mock Test Link / PDF</option>
            <?php while($row = $courses_result->fetch_assoc()) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['title']; ?></option>
            <?php } ?>
        </select>

        <label>Content Title:</label>
        <input type="text" name="content_title" required placeholder="e.g. Union & its Territory">

        <label>Content Type:</label>
        <select name="content_type" required>
            <option value="video">Video Lecture (MP4)</option>
            <option value="pdf">Study Notes (PDF)</option>
        </select>

        <label>Choose File:</label>
        <input type="file" name="content_file" required>
        
        <button type="submit" class="btn">Upload Content</button>
    </form>
</div>

</body>
</html>