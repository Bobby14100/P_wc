<?php
session_start();
include 'db.php';

if (!isset($_SESSION['verify_email'])) {
    header("Location: register.php");
    exit();
}

$email = $_SESSION['verify_email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_otp = $_POST['otp'];
    
    $query = $conn->query("SELECT * FROM users WHERE email='$email' AND otp_code='$entered_otp'");
    
    if ($query->num_rows > 0) {
        $conn->query("UPDATE users SET is_verified = 1, otp_code = NULL WHERE email='$email'");
        unset($_SESSION['verify_email']);
        echo "<script>alert('Account Verified Successfully! Please Login.'); window.location.href='login.php';</script>";
        exit();
    } else {
        $error_message = "Invalid OTP. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP - Punjab Warrior Classes</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #0a192f; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .auth-box { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 400px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; text-align: center; font-size: 20px; letter-spacing: 5px; }
        .btn { width: 100%; background: #3b82f6; color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="auth-box">
        <h2>Verify Account</h2>
        <p style="color: #666; font-size: 14px;">Enter the 6-digit OTP shown in the popup alert.</p>
        <?php if(isset($error_message)) echo "<p style='color:red;'>$error_message</p>"; ?>
        <form method="POST" action="">
            <input type="text" name="otp" required maxlength="6" placeholder="------">
            <button type="submit" class="btn">Verify Account</button>
        </form>
    </div>
</body>
</html>