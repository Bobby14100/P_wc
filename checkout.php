<?php
session_start();
include 'db.php';

// Check karna ki user logged in hai ya nahi
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$student_name = $_SESSION['user_name'];

// URL se course_id lena
if(isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];
    
    // Course ki details (Price, Title) nikalna
    $query = $conn->query("SELECT * FROM courses WHERE id = '$course_id'");
    $course = $query->fetch_assoc();
    
    // Razorpay amount hamesha paise (paisa) me leta hai, isliye 100 se multiply kiya
    $amount_in_paise = $course['price'] * 100;
} else {
    die("Course not selected!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Punjab Warrior Classes</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .checkout-card { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; }
        .price-tag { font-size: 30px; color: #ff6b6b; font-weight: bold; margin: 20px 0; }
        .pay-btn { background: #0a192f; color: white; border: none; padding: 15px; border-radius: 5px; cursor: pointer; font-size: 18px; width: 100%; transition: 0.3s; }
        .pay-btn:hover { background: #ff6b6b; }
    </style>
</head>
<body>

    <div class="checkout-card">
        <h2>Order Summary</h2>
        <h3 style="color: #333; margin-top: 10px;"><?php echo $course['title']; ?></h3>
        
        <p style="color: #666; font-size: 14px; margin-top: 10px;">Full access to video lectures and PDF study notes.</p>
        
        <div class="price-tag">₹<?php echo $course['price']; ?></div>
        
        <!-- Payment Button -->
        <button id="rzp-button1" class="pay-btn">Pay securely with Razorpay</button>
    </div>

    <!-- Razorpay Checkout Script -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
    var options = {
        "key": "rzp_test_YAHAN_APNI_TEST_KEY_PASTE_KAREIN", // Yahan apni test key dalein
        "amount": "<?php echo $amount_in_paise; ?>", 
        "currency": "INR",
        "name": "Punjab Warrior Classes",
        "description": "Purchase: <?php echo $course['title']; ?>",
        "image": "logo.png", 
        "handler": function (response) {
            window.location.href = "payment_success.php?course_id=<?php echo $course_id; ?>&payment_id=" + response.razorpay_payment_id;
        },
        "prefill": {
            "name": "<?php echo $student_name; ?>",
            "email": "student@example.com",
            "contact": "9999999999"
        },
        "theme": {
            "color": "#0a192f"
        }
    };
    
    var rzp1 = new Razorpay(options);
    
    document.getElementById('rzp-button1').onclick = function(e){
        rzp1.open();
        e.preventDefault();
    }
    </script>
</body>
</html>