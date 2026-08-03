<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$test_id = isset($_GET['test_id']) ? $_GET['test_id'] : 0;
$test_query = $conn->query("SELECT * FROM tests WHERE id = '$test_id'");
$test = $test_query ? $test_query->fetch_assoc() : null;

$questions_result = $conn->query("SELECT * FROM questions WHERE test_id = '$test_id'");
$questions = [];
if ($questions_result) {
    while($q = $questions_result->fetch_assoc()) {
        $questions[] = $q;
    }
}
$total_questions = count($questions);

$score = null;
$user_answers = [];
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['answers'])) {
    $score = 0;
    $user_answers = $_POST['answers'];
    
    foreach ($questions as $q) {
        $q_id = $q['id'];
        $correct = isset($q['correct_opt']) ? $q['correct_opt'] : (isset($q['correct']) ? $q['correct'] : '');
        if (isset($user_answers[$q_id]) && $correct == $user_answers[$q_id]) {
            $score++;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $test ? htmlspecialchars($test['title']) : 'Online Test'; ?> - TCS Exam Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f0f4f8; height: 100vh; display: flex; flex-direction: column; overflow: hidden; }
        
        .exam-header { background: #0a192f; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #ff6b6b; }
        .exam-title { font-size: 20px; font-weight: bold; color: #ff6b6b; }
        .timer-box { background: rgba(255,255,255,0.1); padding: 8px 20px; border-radius: 8px; font-size: 18px; font-weight: bold; color: #facc15; border: 1px solid rgba(255,255,255,0.2); }

        .exam-body { display: flex; flex: 1; overflow: hidden; }
        
        .question-panel { flex: 1; padding: 30px; overflow-y: auto; background: white; border-right: 1px solid #e2e8f0; }
        .q-number { font-size: 18px; font-weight: bold; color: #0a192f; margin-bottom: 15px; }
        .q-text { font-size: 16px; color: #334155; margin-bottom: 25px; line-height: 1.6; }
        .options-group label { display: block; padding: 12px 15px; margin-bottom: 12px; border: 1px solid #cbd5e1; border-radius: 8px; cursor: pointer; transition: 0.2s; font-size: 15px; background: #f8fafc; }
        .options-group label:hover { background: #f1f5f9; border-color: #94a3b8; }
        .options-group input { margin-right: 12px; transform: scale(1.2); }

        .palette-panel { width: 320px; background: #ffffff; padding: 25px; display: flex; flex-direction: column; box-shadow: -4px 0 15px rgba(0,0,0,0.05); }
        .palette-title { font-size: 16px; font-weight: bold; color: #0a192f; margin-bottom: 15px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px; }
        .palette-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 20px; }
        .palette-btn { width: 45px; height: 45px; border-radius: 8px; border: 1px solid #cbd5e1; background: #f8fafc; font-weight: bold; cursor: pointer; transition: 0.2s; font-size: 14px; color: #334155; display: flex; align-items: center; justify-content: center; }
        .palette-btn.answered { background: #10b981; color: white; border-color: #059669; }
        .palette-btn.active { border-color: #0a192f; box-shadow: 0 0 0 2px #0a192f; }

        .nav-footer { margin-top: auto; display: flex; gap: 10px; }
        .nav-btn { flex: 1; padding: 12px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 15px; transition: 0.3s; }
        .btn-prev { background: #64748b; color: white; }
        .btn-next { background: #3b82f6; color: white; }
        .btn-submit { background: #10b981; color: white; width: 100%; margin-top: 15px; padding: 14px; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; }

        .result-container { flex: 1; padding: 40px; overflow-y: auto; background: #f0f4f8; }
        .score-card { background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px; border-top: 5px solid #10b981; }
        .score-card h2 { color: #065f46; font-size: 32px; margin-bottom: 10px; }
        .review-card { background: white; padding: 25px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.03); border-left: 5px solid #ccc; }
        .review-card.correct { border-left-color: #10b981; }
        .review-card.incorrect { border-left-color: #ef4444; }
        .ans-tag { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 13px; font-weight: bold; margin-top: 8px; }
        .ans-correct { background: #d1fae5; color: #065f46; }
        .ans-wrong { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

    <div class="exam-header">
        <div class="exam-title">🛡️ Punjab Warrior Classes - Online Examination</div>
        <?php if ($score === null): ?>
            <div class="timer-box">⏱️ <span id="timer">30:00</span></div>
        <?php endif; ?>
    </div>

    <div class="exam-body">
        <?php if ($score !== null): ?>
            <div class="result-container">
                <div class="score-card">
                    <h2>🎉 Test Submitted Successfully!</h2>
                    <p style="font-size: 20px; color: #334155;">Your Final Score: <b><?php echo $score; ?> / <?php echo $total_questions; ?></b></p>
                    <a href="student_dashboard.php" style="display: inline-block; margin-top: 20px; background: #0a192f; color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; font-weight: bold;">Back to Dashboard</a>
                </div>

                <h3 style="margin-bottom: 20px; color: #0a192f;">Detailed Question Review & Answers:</h3>
                
                <?php 
                $idx = 1;
                foreach ($questions as $q) {
                    $q_id = $q['id'];
                    $q_text = isset($q['question']) ? $q['question'] : (isset($q['question_text']) ? $q['question_text'] : '');
                    $o1 = isset($q['opt1']) ? $q['opt1'] : (isset($q['option1']) ? $q['option1'] : '');
                    $o2 = isset($q['opt2']) ? $q['opt2'] : (isset($q['option2']) ? $q['option2'] : '');
                    $o3 = isset($q['opt3']) ? $q['opt3'] : (isset($q['option3']) ? $q['option3'] : '');
                    $o4 = isset($q['opt4']) ? $q['opt4'] : (isset($q['option4']) ? $q['option4'] : '');
                    
                    $given_ans = isset($user_answers[$q_id]) ? $user_answers[$q_id] : 'Not Answered';
                    $correct_ans = isset($q['correct_opt']) ? $q['correct_opt'] : (isset($q['correct']) ? $q['correct'] : '');
                    $is_correct = ($given_ans == $correct_ans);
                ?>
                    <div class="review-card <?php echo $is_correct ? 'correct' : 'incorrect'; ?>">
                        <p style="font-weight: bold; margin-bottom: 10px; color: #1e293b;">Q<?php echo $idx++; ?>: <?php echo htmlspecialchars($q_text); ?></p>
                        <p style="font-size: 14px; color: #64748b; margin-bottom: 5px;">A) <?php echo htmlspecialchars($o1); ?></p>
                        <p style="font-size: 14px; color: #64748b; margin-bottom: 5px;">B) <?php echo htmlspecialchars($o2); ?></p>
                        <p style="font-size: 14px; color: #64748b; margin-bottom: 5px;">C) <?php echo htmlspecialchars($o3); ?></p>
                        <p style="font-size: 14px; color: #64748b; margin-bottom: 15px;">D) <?php echo htmlspecialchars($o4); ?></p>
                        
                        <div>
                            <span class="ans-tag <?php echo $is_correct ? 'ans-correct' : 'ans-wrong'; ?>">
                                Your Answer: <?php echo strtoupper($given_ans); ?> <?php echo $is_correct ? '✔️ (Correct)' : '❌ (Incorrect)'; ?>
                            </span>
                            <?php if (!$is_correct): ?>
                                <span class="ans-tag ans-correct" style="margin-left: 10px;">
                                    Correct Answer: <?php echo strtoupper($correct_ans); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php else: ?>
            <form id="examForm" method="POST" style="display: flex; flex: 1; overflow: hidden;">
                <div class="question-panel">
                    <?php if ($total_questions > 0): ?>
                        <?php foreach ($questions as $index => $q): 
                            $q_text = isset($q['question']) ? $q['question'] : (isset($q['question_text']) ? $q['question_text'] : '');
                            $o1 = isset($q['opt1']) ? $q['opt1'] : (isset($q['option1']) ? $q['option1'] : '');
                            $o2 = isset($q['opt2']) ? $q['opt2'] : (isset($q['option2']) ? $q['option2'] : '');
                            $o3 = isset($q['opt3']) ? $q['opt3'] : (isset($q['option3']) ? $q['option3'] : '');
                            $o4 = isset($q['opt4']) ? $q['opt4'] : (isset($q['option4']) ? $q['option4'] : '');
                        ?>
                            <div class="question-slide" id="slide-<?php echo $index; ?>" style="display: <?php echo $index == 0 ? 'block' : 'none'; ?>;">
                                <div class="q-number">Question <?php echo $index + 1; ?> of <?php echo $total_questions; ?></div>
                                <div class="q-text"><?php echo htmlspecialchars($q_text); ?></div>
                                
                                <div class="options-group">
                                    <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="opt1" onchange="markAnswered(<?php echo $index; ?>)"> <?php echo htmlspecialchars($o1); ?></label>
                                    <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="opt2" onchange="markAnswered(<?php echo $index; ?>)"> <?php echo htmlspecialchars($o2); ?></label>
                                    <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="opt3" onchange="markAnswered(<?php echo $index; ?>)"> <?php echo htmlspecialchars($o3); ?></label>
                                    <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="opt4" onchange="markAnswered(<?php echo $index; ?>)"> <?php echo htmlspecialchars($o4); ?></label>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="nav-footer" style="margin-top: 40px;">
                            <button type="button" class="nav-btn btn-prev" onclick="changeSlide(-1)">◀ Previous</button>
                            <button type="button" class="nav-btn btn-next" onclick="changeSlide(1)">Next ▶</button>
                        </div>
                    <?php else: ?>
                        <p style="text-align:center; color:#666; padding: 40px;">No questions available in this test yet.</p>
                    <?php endif; ?>
                </div>

                <div class="palette-panel">
                    <div class="palette-title">Question Palette</div>
                    <div class="palette-grid">
                        <?php for ($i = 0; $i < $total_questions; $i++): ?>
                            <button type="button" class="palette-btn <?php echo $i == 0 ? 'active' : ''; ?>" id="pal-<?php echo $i; ?>" onclick="goToSlide(<?php echo $i; ?>)"><?php echo $i + 1; ?></button>
                        <?php endfor; ?>
                    </div>
                    
                    <?php if ($total_questions > 0): ?>
                        <button type="submit" class="btn-submit">Submit Test Final</button>
                    <?php endif; ?>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <script>
        <?php if ($score === null && $total_questions > 0): ?>
        let totalSeconds = 30 * 60;
        const timerElement = document.getElementById('timer');

        function updateTimer() {
            let minutes = Math.floor(totalSeconds / 60);
            let seconds = totalSeconds % 60;
            timerElement.textContent = `${minutes < 10 ? '0' : ''}${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
            
            if (totalSeconds <= 0) {
                clearInterval(timerInterval);
                alert("Time is up! Submitting your test automatically.");
                document.getElementById('examForm').submit();
            }
            totalSeconds--;
        }
        const timerInterval = setInterval(updateTimer, 1000);

        let currentSlide = 0;
        const totalSlides = <?php echo $total_questions; ?>;

        function changeSlide(direction) {
            document.getElementById(`slide-${currentSlide}`).style.display = 'none';
            document.getElementById(`pal-${currentSlide}`).classList.remove('active');
            
            currentSlide += direction;
            if (currentSlide < 0) currentSlide = 0;
            if (currentSlide >= totalSlides) currentSlide = totalSlides - 1;
            
            document.getElementById(`slide-${currentSlide}`).style.display = 'block';
            document.getElementById(`pal-${currentSlide}`).classList.add('active');
        }

        function goToSlide(index) {
            document.getElementById(`slide-${currentSlide}`).style.display = 'none';
            document.getElementById(`pal-${currentSlide}`).classList.remove('active');
            
            currentSlide = index;
            
            document.getElementById(`slide-${currentSlide}`).style.display = 'block';
            document.getElementById(`pal-${currentSlide}`).classList.add('active');
        }

        function markAnswered(index) {
            document.getElementById(`pal-${index}`).classList.add('answered');
        }
        <?php endif; ?>
    </script>
</body>
</html>