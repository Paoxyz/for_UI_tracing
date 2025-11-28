<?php
session_start();
include 'db_connect.php';

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Validate quiz_id
if (!isset($_GET['quiz_id'])) {
    die("Quiz not found.");
}

$quiz_id = intval($_GET['quiz_id']);

// Fetch quiz details
$quiz_query = $conn->prepare("SELECT * FROM quizzes WHERE id = ?");
$quiz_query->bind_param("i", $quiz_id);
$quiz_query->execute();
$quiz = $quiz_query->get_result()->fetch_assoc();

if (!$quiz) {
    die("Quiz not found.");
}

$score_message = "";

// When form is submitted (quiz answered)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score = 0;
    $total = 0;

    // Fetch correct answers
    $question_query = $conn->prepare("SELECT question_id, correct_answer FROM quiz_questions WHERE quiz_id = ?");
    $question_query->bind_param("i", $quiz_id);
    $question_query->execute();
    $questions = $question_query->get_result();

    while ($q = $questions->fetch_assoc()) {
        $total++;
        $qid = $q['question_id'];
        $correct = strtoupper(trim($q['correct_answer']));
        $answer = isset($_POST["q$qid"]) ? strtoupper(trim($_POST["q$qid"])) : '';

        if ($answer === $correct) {
            $score++;
        }
    }

    $percentage = ($total > 0) ? ($score / $total) * 100 : 0;

    // Save quiz result
    $save = $conn->prepare("INSERT INTO quiz_results (student_id, quiz_id, score, total_questions) VALUES (?, ?, ?, ?)");
    $save->bind_param("sidd", $student_id, $quiz_id, $percentage, $total);
    $save->execute();

    // Show result message
    $score_message = "
    <div class='score-box'>
        <h2>✅ Quiz Completed!</h2>
        <p>You scored <b>$score</b> out of <b>$total</b> (<b>" . round($percentage, 2) . "%</b>)</p>
        <button onclick='retakeQuiz()' class='submit-btn'>Retake Quiz</button>
        <button onclick='window.location.href=\"studentQuizList.php\"' class='submit-btn' style='background:#fff;color:#800000;'>Back to Quizzes</button>
    </div>
    <script>
        function retakeQuiz() {
            window.location.href = 'studentTakeQuiz.php?quiz_id=$quiz_id&retry=1';
        }
    </script>";
}

// If user clicks retake
if (isset($_GET['retry'])) {
    $score_message = ""; // clear score message
}

// Fetch quiz questions
$questions_query = $conn->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ?");
$questions_query->bind_param("i", $quiz_id);
$questions_query->execute();
$questions = $questions_query->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($quiz['title']); ?> - Take Quiz</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, rgba(128,0,0,0.95), rgba(178,34,34,0.9)),
                url('trade.jpg') no-repeat center center/cover;
    background-attachment: fixed;
    color: #fff;
    padding: 40px;
}
.container {
    max-width: 800px;
    margin: auto;
    background: rgba(255,255,255,0.12);
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 0 10px rgba(0,0,0,0.4);
    backdrop-filter: blur(8px);
}
h1 {
    text-align: center;
    margin-bottom: 10px;
}
p {
    text-align: center;
    color: #ddd;
}
.question {
    margin: 25px 0;
    background: rgba(255,255,255,0.15);
    padding: 15px;
    border-radius: 10px;
}
.options label {
    display: block;
    margin: 6px 0;
    cursor: pointer;
}
input[type="radio"] {
    margin-right: 8px;
}
.submit-btn {
    display: inline-block;
    padding: 12px 20px;
    background: #fff;
    color: #800000;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    margin: 10px 5px;
    transition: 0.3s;
    text-decoration: none;
}
.submit-btn:hover {
    transform: scale(1.05);
    background: #f5f5f5;
}
.score-box {
    text-align: center;
    background: rgba(255,255,255,0.2);
    padding: 25px;
    border-radius: 12px;
    margin-top: 20px;
}
</style>
</head>
<body>
<div class="container">
    <h1><?php echo htmlspecialchars($quiz['title']); ?></h1>
    <p>Subject: <?php echo htmlspecialchars($quiz['subject']); ?></p>
    <hr style="margin: 20px 0; border: 1px solid rgba(255,255,255,0.2);">

    <?php if ($score_message): ?>
        <?php echo $score_message; ?>
    <?php elseif ($questions->num_rows > 0): ?>
        <form method="POST">
            <?php 
            $num = 1;
            while ($q = $questions->fetch_assoc()): ?>
                <div class="question">
                    <h3><?php echo $num++ . ". " . htmlspecialchars($q['question_text']); ?></h3>
                    <div class="options">
                        <label><input type="radio" name="q<?php echo $q['question_id']; ?>" value="A"> <?php echo htmlspecialchars($q['option_a']); ?></label>
                        <label><input type="radio" name="q<?php echo $q['question_id']; ?>" value="B"> <?php echo htmlspecialchars($q['option_b']); ?></label>
                        <label><input type="radio" name="q<?php echo $q['question_id']; ?>" value="C"> <?php echo htmlspecialchars($q['option_c']); ?></label>
                        <label><input type="radio" name="q<?php echo $q['question_id']; ?>" value="D"> <?php echo htmlspecialchars($q['option_d']); ?></label>
                    </div>
                </div>
            <?php endwhile; ?>
            <button type="submit" class="submit-btn">Submit Quiz</button>
            <button type="button" onclick="window.location.href='studentQuizList.php'" class="submit-btn" style="background:#fff;color:#800000;">Back to Quizzes</button>
        </form>
    <?php else: ?>
        <p>No questions found for this quiz.</p>
        <button onclick="window.location.href='studentQuizList.php'" class="submit-btn" style="background:#fff;color:#800000;">Back to Quizzes</button>
    <?php endif; ?>
</div>
</body>
</html>
