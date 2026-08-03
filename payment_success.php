<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if(isset($_GET['payment_id']) && isset($_GET['course_id'])) {
    $payment_id = $_GET['payment_id'];
    $course_id = $_GET['course_id'];
    $student_id = $_SESSION['user_id'];

    // Yahan real-world me hum API ke through double-check karte hain ki payment sach me hui hai ya nahi.
    // Abhi ke liye hum seedha order create kar rahe hain.

    // Pehle check karein ki kya is user ne ye course pehle hi to nahi kharid rakha
    $check_order = $conn->query("SELECT * FROM orders WHERE student_id = '$student_id' AND course_id = '$course_id'");

    if($check_order->num_rows == 0) {
        // Naya order insert karna
        $sql = "INSERT INTO orders (student_id, course_id, payment_status) VALUES ('$student_id', '$course_id', 'completed')";
        
        if ($conn->query($sql) === TRUE) {
            $status_message = "Payment Successful! Course added to your dashboard.";
        } else {
            $status_message = "Payment received but error adding course: " . $conn->error;
        }
    } else {
        $status_message = "You already own this course!";
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Success</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #0a192f; color: white; display: flex; justify-content: center; align-items: center; height: 100vh; text-align: center; }
        .success-box { background: rgba(255,255,255,0.1); padding: 40px; border-radius: 10px; border: 1px solid #4CAF50; }
        .btn { background: #ff6b6b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="success-box">
        <h1 style="color: #4CAF50;">✅ Transaction Complete</h1>
        <p style="margin-top: 15px; font-size: 18px;"><?php echo $status_message; ?></p>
        <p style="color: #aaa; font-size: 14px; margin-top: 10px;">Payment ID: <?php echo $payment_id; ?></p>
        
        <a href="student_dashboard.php" class="btn">Go to Dashboard</a>
    </div>
</body>
</html>