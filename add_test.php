<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $course_id = $_POST['course_id'];

    $conn->query("INSERT INTO tests (title, course_id) VALUES ('$title', '$course_id')");
    $test_id = $conn->insert_id; 

    if (isset($_POST['question'])) {
        foreach ($_POST['question'] as $index => $q_text) {
            $opt1 = $_POST['opt1'][$index];
            $opt2 = $_POST['opt2'][$index];
            $opt3 = $_POST['opt3'][$index];
            $opt4 = $_POST['opt4'][$index];
            $correct = $_POST['correct'][$index];
            $description = $_POST['description'][$index]; // Answer Description

            // Ensure your questions table has a 'description' or 'explanation' column
            $conn->query("INSERT INTO questions (test_id, question, opt1, opt2, opt3, opt4, correct_opt, description) 
                          VALUES ('$test_id', '$q_text', '$opt1', '$opt2', '$opt3', '$opt4', '$correct', '$description')");
        }
    }

    echo "<script>alert('Mock Test Created Successfully with Descriptions!'); window.location.href='admin_dashboard.php';</script>";
}

$courses = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Dynamic Mock Test with Description - Admin Panel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: linear-gradient(135deg, #0a192f 0%, #1e3a8a 100%); color: #333; min-height: 100vh; padding: 40px 20px; }
        
        .main-container { max-width: 800px; margin: auto; background: white; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); overflow: hidden; animation: fadeInUp 0.8s ease; }
        
        .form-header { background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); color: white; padding: 30px; text-align: center; }
        .form-header h2 { font-size: 28px; margin-bottom: 8px; font-weight: 700; }
        .form-header p { font-size: 14px; color: #e0e7ff; }

        .form-body { padding: 40px; }
        
        .input-group { margin-bottom: 25px; }
        label { font-weight: 700; display: block; margin-bottom: 8px; color: #1e293b; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 14px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 15px; transition: all 0.3s ease; outline: none; background: #f8fafc; }
        input:focus, select:focus, textarea:focus { border-color: #6366f1; background: white; box-shadow: 0 0 0 4px rgba(99,102,241,0.15); }

        .question-box { background: #f8fafc; border: 2px dashed #cbd5e1; padding: 25px; border-radius: 14px; margin-top: 20px; position: relative; transition: 0.3s; }
        .question-box:hover { border-color: #6366f1; background: #ffffff; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        
        .options-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px; }
        
        .btn-add { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; padding: 12px 24px; border-radius: 10px; font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 15px rgba(16,185,129,0.3); display: inline-flex; align-items: center; gap: 8px; font-size: 15px; }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,0.5); }

        .btn-submit { background: linear-gradient(135deg, #ff6b6b 0%, #fa5252 100%); color: white; border: none; padding: 16px; border-radius: 12px; font-weight: bold; cursor: pointer; width: 100%; font-size: 18px; transition: 0.3s; box-shadow: 0 6px 20px rgba(255,107,107,0.4); margin-top: 30px; }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(255,107,107,0.6); }

        .btn-remove { background: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: bold; cursor: pointer; position: absolute; top: 15px; right: 15px; transition: 0.2s; }
        .btn-remove:hover { background: #dc2626; }

        .back-link { display: block; text-align: center; margin-top: 20px; color: #64748b; text-decoration: none; font-weight: 600; }
        .back-link:hover { color: #0a192f; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="main-container">
        <div class="form-header">
            <h2>✨ Create Mock Test with Explanations</h2>
            <p>Add questions, options, correct answers, and detailed description for students</p>
        </div>

        <div class="form-body">
            <form method="POST" action="">
                
                <div class="input-group">
                    <label>Test Title</label>
                    <input type="text" name="title" required placeholder="e.g. Indian Polity Chapter 1 Quiz">
                </div>

                <div class="input-group">
                    <label>Select Course</label>
                    <select name="course_id" required>
                        <option value="">-- Choose Course --</option>
                        <?php while($c = $courses->fetch_assoc()) { ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['title']); ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div id="questions-container">
                    <h3 style="color: #0a192f; margin-top: 30px; margin-bottom: 10px; font-size: 18px; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px;">Questions Section</h3>
                    
                    <div class="question-box" id="q-box-0">
                        <label>Question 1:</label>
                        <textarea name="question[]" rows="2" required placeholder="Type your question here..."></textarea>
                        
                        <div class="options-grid">
                            <input type="text" name="opt1[]" required placeholder="Option A">
                            <input type="text" name="opt2[]" required placeholder="Option B">
                            <input type="text" name="opt3[]" required placeholder="Option C">
                            <input type="text" name="opt4[]" required placeholder="Option D">
                        </div>

                        <div style="margin-top: 15px;">
                            <label>Correct Answer:</label>
                            <select name="correct[]" required>
                                <option value="opt1">Option A</option>
                                <option value="opt2">Option B</option>
                                <option value="opt3">Option C</option>
                                <option value="opt4">Option D</option>
                            </select>
                        </div>

                        <div style="margin-top: 15px;">
                            <label>Answer Description / Explanation (Optional):</label>
                            <textarea name="description[]" rows="2" placeholder="Write explanation or reason for the correct answer..."></textarea>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 25px; text-align: right;">
                    <button type="button" class="btn-add" onclick="addQuestion()">➕ Add Another Question</button>
                </div>

                <button type="submit" class="btn-submit">🚀 Publish Mock Test</button>
            </form>

            <a href="admin_dashboard.php" class="back-link">← Back to Admin Dashboard</a>
        </div>
    </div>

    <script>
        let questionCount = 1;

        function addQuestion() {
            questionCount++;
            const container = document.getElementById('questions-container');
            
            const box = document.createElement('div');
            box.className = 'question-box';
            box.id = `q-box-${questionCount - 1}`;
            
            box.innerHTML = `
                <button type="button" class="btn-remove" onclick="removeQuestion(${questionCount - 1})">Remove</button>
                <label>Question ${questionCount}:</label>
                <textarea name="question[]" rows="2" required placeholder="Type your question here..."></textarea>
                
                <div class="options-grid">
                    <input type="text" name="opt1[]" required placeholder="Option A">
                    <input type="text" name="opt2[]" required placeholder="Option B">
                    <input type="text" name="opt3[]" required placeholder="Option C">
                    <input type="text" name="opt4[]" required placeholder="Option D">
                </div>

                <div style="margin-top: 15px;">
                    <label>Correct Answer:</label>
                    <select name="correct[]" required>
                        <option value="opt1">Option A</option>
                        <option value="opt2">Option B</option>
                        <option value="opt3">Option C</option>
                        <option value="opt4">Option D</option>
                    </select>
                </div>

                <div style="margin-top: 15px;">
                    <label>Answer Description / Explanation (Optional):</label>
                    <textarea name="description[]" rows="2" placeholder="Write explanation or reason for the correct answer..."></textarea>
                </div>
            `;
            
            container.appendChild(box);
        }

        function removeQuestion(id) {
            const box = document.getElementById(`q-box-${id}`);
            if (box) box.remove();
        }
    </script>

</body>
</html>