<?php
session_start();

if (!isset($_SESSION['user_id']) && !isset($_SESSION['user_role'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$student_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// Courses fetch karna
$courses_query = $conn->query("SELECT * FROM courses ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punjab Warrior Classes - Ultimate Learning Hub</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f0f4f8; color: #333; overflow-x: hidden; }
        .navbar { background: linear-gradient(135deg, #0a192f 0%, #1e3a8a 100%); color: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 20px rgba(0,0,0,0.15); }
        .logo { font-size: 24px; font-weight: bold; color: #ff6b6b; text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .nav-links { display: flex; gap: 25px; align-items: center; }
        .nav-links a { color: white; text-decoration: none; font-weight: 500; transition: 0.3s; position: relative; }
        .nav-links a:hover { color: #ff6b6b; }
        .btn-logout { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); padding: 10px 24px; border-radius: 50px; font-weight: 700; color: white !important; box-shadow: 0 4px 15px rgba(239,68,68,0.4); text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .hero { background: linear-gradient(135deg, #0a192f 0%, #172554 50%, #1e1b4b 100%); color: white; padding: 90px 40px; text-align: center; }
        .hero h1 { font-size: 48px; margin-bottom: 20px; background: linear-gradient(to right, #ffffff, #93c5fd); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero p { font-size: 18px; color: #cbd5e1; margin-bottom: 30px; }
        .explore-btn { background: #ff6b6b; color: white; padding: 14px 35px; text-decoration: none; font-size: 18px; border-radius: 30px; font-weight: bold; display: inline-block; transition: 0.3s; }
        .explore-btn:hover { background: #fa5252; transform: scale(1.05); }
        .container { max-width: 1200px; margin: auto; padding: 40px 20px; }
        .section-header { display: flex; align-items: center; gap: 15px; margin: 40px 0 25px 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .section-header h2 { font-size: 26px; color: #0a192f; font-weight: 700; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; }
        
        .card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); transition: 0.4s; display: flex; flex-direction: column; border: 1px solid #e2e8f0; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 20px 35px rgba(0,0,0,0.12); }
        
        .card-img-box { width: 100%; height: 180px; background: #e2e8f0; overflow: hidden; position: relative; }
        .card-img-box img { width: 100%; height: 100%; object-fit: cover; transition: 0.4s; }
        .card:hover .card-img-box img { transform: scale(1.05); }
        
        .card-body { padding: 25px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .card-title { font-size: 20px; color: #0a192f; margin-bottom: 10px; font-weight: 700; }
        .card-desc { color: #64748b; font-size: 14px; margin-bottom: 20px; line-height: 1.6; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 15px; margin-top: auto; }
        .price { font-size: 22px; font-weight: 800; color: #ff6b6b; }
        .action-btn { background: #0a192f; color: white; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 14px; transition: 0.3s; display: inline-block; text-align: center; }
        .action-btn:hover { background: #ff6b6b; }
        .btn-green { background: #10b981; }
        .badge { background: #e0e7ff; color: #3730a3; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-block; margin-bottom: 10px; text-transform: uppercase; }
        .footer { background: #0a192f; color: #94a3b8; text-align: center; padding: 40px 20px; margin-top: 60px; border-top: 4px solid #ff6b6b; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">🛡️ Punjab Warrior Classes</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="#courses">Courses</a>
            <a href="logout.php" class="btn-logout"><span>🚪</span> Logout</a>
        </div>
    </nav>

    <header class="hero">
        <h1>Master Your Competitive Exams</h1>
        <p>Access premium video lectures, interactive study notes, and course tests instantly.</p>
        <a href="#courses" class="explore-btn">Explore All Courses 👇</a>
    </header>

    <div class="container">

        <div class="section-header" id="courses">
            <span class="section-icon">📚</span>
            <h2>Our Professional Courses</h2>
        </div>
        
        <div class="grid">
            <?php 
            if ($courses_query && $courses_query->num_rows > 0) {
                while($course = $courses_query->fetch_assoc()) { 
                    $course_id = $course['id'];
                    $is_free = ($course['price'] == 0 || (isset($course['course_type']) && $course['course_type'] == 'free'));
                    
                    // Thumbnail image path check
                    $thumbnail = (!empty($course['thumbnail']) && file_exists($course['thumbnail'])) ? $course['thumbnail'] : 'https://via.placeholder.com/600x337?text=Punjab+Warrior+Classes';
                    
                    $is_purchased = false;
                    $check_access = $conn->query("SHOW TABLES LIKE 'student_purchases'");
                    if ($check_access && $check_access->num_rows > 0) {
                        $purchased_query = $conn->query("SELECT * FROM student_purchases WHERE student_id = '$student_id' AND course_id = '$course_id'");
                        if ($purchased_query && $purchased_query->num_rows > 0) {
                            $is_purchased = true;
                        }
                    }
            ?>
                <div class="card">
                    <!-- Course Thumbnail Display -->
                    <div class="card-img-box">
                        <img src="<?php echo htmlspecialchars($thumbnail); ?>" alt="Course Thumbnail">
                    </div>

                    <div class="card-body">
                        <div>
                            <span class="badge"><?php echo $is_free ? 'Free Batch' : 'Premium Course'; ?></span>
                            <div class="card-title"><?php echo htmlspecialchars($course['title']); ?></div>
                            <div class="card-desc"><?php echo htmlspecialchars(substr($course['description'], 0, 90)) . '...'; ?></div>
                        </div>
                        
                        <div class="card-footer">
                            <div class="price">
                                <?php echo $is_free ? 'FREE' : '₹' . number_format($course['price'], 2); ?>
                            </div>
                            
                            <?php if ($is_free || $is_purchased || (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin')): ?>
                                <a href="view_course.php?course_id=<?php echo $course['id']; ?>" class="action-btn btn-green">Open Course</a>
                            <?php else: ?>
                                <a href="checkout.php?course_id=<?php echo $course['id']; ?>" class="action-btn">Enroll Now</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php 
                }
            } else {
                echo "<div style='text-align:center; grid-column:1/-1; padding:30px; background:white; border-radius:12px;'>No courses available yet.</div>";
            }
            ?>
        </div>

    </div>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Punjab Warrior Classes. All rights reserved.</p>
    </footer>

</body>
</html>