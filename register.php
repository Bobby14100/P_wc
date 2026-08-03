<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // 6 digit random OTP generate karna
    $otp = rand(100000, 999999);

    $check_user = $conn->query("SELECT * FROM users WHERE email='$email' OR mobile='$mobile'");
    
    if ($check_user->num_rows > 0) {
        $error_message = "Email or Mobile already registered!";
    } else {
        $sql = "INSERT INTO users (name, email, mobile, password, is_verified, otp_code, role) 
                VALUES ('$name', '$email', '$mobile', '$password', 0, '$otp', 'student')";
        
        if ($conn->query($sql) === TRUE) {
            $_SESSION['verify_email'] = $email;
            echo "<script>alert('Your Testing OTP is: $otp'); window.location.href='verify.php';</script>";
            exit();
        } else {
            $error_message = "Database Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Punjab Warrior Classes</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #0a192f; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .auth-box { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 400px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn { width: 100%; background: #ff6b6b; color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 16px; margin-top: 10px; }
        .btn:hover { background: #e05555; }
    </style>
</head>
<body>
    <div class="auth-box">
        <h2>Student Registration</h2>
        <?php if(isset($error_message)) echo "<p style='color:red; font-size:14px;'>$error_message</p>"; ?>
        <form method="POST" action="">
            <input type="text" name="name" required placeholder="Full Name">
            <input type="email" name="email" required placeholder="Email ID">
            <input type="tel" name="mobile" required placeholder="Mobile Number">
            <input type="password" name="password" required placeholder="Create Password">
            <button type="submit" class="btn">Register & Get OTP</button>
        </form>
    </div>
</body>
</html>