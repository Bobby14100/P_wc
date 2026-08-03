<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_id = $_POST['course_id'];
    $title = $_POST['content_title'];
    $live_url = $_POST['live_url']; // e.g., YouTube embed link ya Zoom link
    
    // Live link database me insert karna
    $sql = "INSERT INTO course_content (course_id, content_type, file_url) VALUES ('$course_id', 'live_link', '$live_url')";
    
    if ($conn->query($sql) === TRUE) {
        $success_message = "Live class scheduled successfully!";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

$courses_result = $conn->query("SELECT id, title FROM courses");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Schedule Live Class</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f4; padding: 50px; }
        .admin-form { background: #fff; padding: 30px; border-radius: 10px; max-width: 500px; margin: auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-top: 4px solid #ff6b6b; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        .btn { background: #0a192f; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; margin-top: 10px; }
        .btn:hover { background: #ff6b6b; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .success { background-color: #d4edda; color: #155724; }
    </style>
</head>
<body>

<div class="admin-form">
    <h2>🔴 Schedule Live Class</h2>
    
    <?php if(isset($success_message)) echo "<div class='alert success'>$success_message</div>"; ?>

    <form method="POST" action="">
        <label>Select Course:</label>
        <select name="course_id" required>
            <option value="">-- Choose a Course --</option>
            <?php while($row = $courses_result->fetch_assoc()) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['title']; ?></option>
            <?php } ?>
        </select>

        <label>Class Topic:</label>
        <!-- Ek realistic example topic -->
        <input type="text" name="content_title" required placeholder="e.g. Quantitative Aptitude - Doubt Session">

        <label>Live Embed URL / Link:</label>
        <input type="url" name="live_url" required placeholder="https://www.youtube.com/embed/your_live_video_id">
        
        <button type="submit" class="btn">Go Live</button>
    </form>
</div>

</body>
</html>