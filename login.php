<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // --- ADMIN LOGIN LOGIC (Hardcoded Secure System) ---
    if ($email === 'bobbysunn134@gmail.com' && $password === 'Bobby134@$') {
        $_SESSION['user_role'] = 'admin';
        $_SESSION['user_name'] = 'Admin Bobby';
        header("Location: admin_dashboard.php");
        exit();
    }

    // --- STUDENT LOGIN LOGIC ---
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Sabse pehle check karein ki account verify hua hai ya nahi
        if ($user['is_verified'] == 0) {
            $error_message = "Your account is not verified. Please register again to get OTP.";
        } 
        // Phir password check karein
        elseif (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = 'student';
            
            // Student ko dashboard ya index par bhej dein
            header("Location: index.php");
            exit();
        } else {
            $error_message = "Incorrect password!";
        }
    } else {
        // Agar Admin logic fail hua aur Database me bhi account nahi hai
        $error_message = "No account found with this email!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Punjab Warrior Classes</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #0a192f; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .auth-box { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 400px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn { width: 100%; background: #ff6b6b; color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .link { display: block; margin-top: 15px; color: #0a192f; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="auth-box">
        <h2>Welcome Back</h2>
        <?php if(isset($error_message)) echo "<p style='color:red; font-size:14px;'>$error_message</p>"; ?>
        <form method="POST" action="">
            <input type="email" name="email" required placeholder="Email Address">
            <input type="password" name="password" required placeholder="Password">
            <button type="submit" class="btn">Secure Login</button>
        </form>
        <a href="register.php" class="link">New Student? Create Account</a>
    </div>
</body>
</html>