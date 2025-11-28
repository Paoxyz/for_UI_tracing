<?php
session_start();
include 'db_connect.php';

// Make sure the student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

// Fetch all quizzes (sorted by newest first)
$query = "SELECT * FROM quizzes ORDER BY date_created DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Quizzes</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, rgba(128,0,0,0.95), rgba(178,34,34,0.9)),
                url('trade.jpg') no-repeat center center/cover;
    background-attachment: fixed;
    color: #fff;
    margin: 0;
    padding: 40px;
}
.container {
    max-width: 900px;
    margin: auto;
    background: rgba(255,255,255,0.12);
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 0 10px rgba(0,0,0,0.4);
    backdrop-filter: blur(8px);
}
h1 {
    text-align: center;
    margin-bottom: 30px;
}
.quiz-card {
    background: rgba(255,255,255,0.15);
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    transition: 0.3s;
}
.quiz-card:hover {
    background: rgba(255,255,255,0.25);
    transform: translateY(-3px);
}
.quiz-title {
    font-size: 1.2em;
    font-weight: 600;
}
.quiz-desc {
    color: #ddd;
    font-size: 0.95em;
    margin-top: 8px;
}
.quiz-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 12px;
}
.take-btn {
    background: #fff;
    color: #800000;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    padding: 10px 18px;
    cursor: pointer;
    text-decoration: none;
    transition: 0.3s;
}
.take-btn:hover {
    background: #f5f5f5;
    transform: scale(1.05);
}
.back-btn {
    display: block;
    margin: 25px auto 0;
    background: #fff;
    color: #800000;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    padding: 12px 20px;
    cursor: pointer;
    text-decoration: none;
    transition: 0.3s;
    text-align: center;
}
.back-btn:hover {
    background: #f5f5f5;
    transform: scale(1.05);
}
</style>
</head>
<body>
<div class="container">
    <h1>📘 Available Quizzes</h1>
    <hr style="border: 1px solid rgba(255,255,255,0.2); margin-bottom: 25px;">

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($quiz = $result->fetch_assoc()): ?>
            <div class="quiz-card">
                <div class="quiz-title"><?php echo htmlspecialchars($quiz['title']); ?></div>
                <div class="quiz-desc"><?php echo htmlspecialchars($quiz['description'] ?? 'No description provided.'); ?></div>
                <div class="quiz-footer">
                    <small>Created on: <?php echo date("M d, Y", strtotime($quiz['date_created'])); ?></small>
                    <a href="studentTakeQuiz.php?quiz_id=<?php echo $quiz['id']; ?>" class="take-btn">Take Quiz</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center;">No quizzes available at the moment.</p>
    <?php endif; ?>

    <a href="studentDashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>
</body>
</html>
