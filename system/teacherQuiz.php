<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['teacher_name'])) {
    header("Location: teacherLogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];

// Handle quiz creation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $teacher_id = $_SESSION['teacher_id'] ?? 1; // default placeholder

    // Insert into quizzes
    $conn->query("INSERT INTO quizzes (teacher_id, title, description) VALUES ('$teacher_id', '$title', '$description')");
    $quiz_id = $conn->insert_id;

    // Insert each question
    foreach ($_POST['questions'] as $q) {
        $question = mysqli_real_escape_string($conn, $q['question']);
        $a = mysqli_real_escape_string($conn, $q['a']);
        $b = mysqli_real_escape_string($conn, $q['b']);
        $c = mysqli_real_escape_string($conn, $q['c']);
        $d = mysqli_real_escape_string($conn, $q['d']);
        $correct = mysqli_real_escape_string($conn, $q['correct']);

        $conn->query("INSERT INTO quiz_questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_option)
                      VALUES ('$quiz_id', '$question', '$a', '$b', '$c', '$d', '$correct')");
    }

    echo "<script>alert('Quiz created successfully!'); window.location.href='teacherDashboard.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Quiz | Teacher Panel</title>
<style>
* {
    margin: 0; padding: 0; box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body {
    display: flex;
    min-height: 100vh;
    background: linear-gradient(rgba(128,0,0,0.9), rgba(178,34,34,0.9)), url('trade.jpg') no-repeat center center/cover;
    color: #fff;
}

/* SIDEBAR */
.sidebar {
    width: 270px;
    background: rgba(0,0,0,0.65);
    backdrop-filter: blur(12px);
    padding: 25px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 3px 0 10px rgba(0,0,0,0.4);
}
.sidebar h2 {
    text-align: center;
    color: #fff;
    margin-bottom: 30px;
}
.nav-links a {
    display: block;
    padding: 12px;
    color: #fff;
    text-decoration: none;
    border-radius: 10px;
    margin: 8px 0;
    transition: 0.3s;
}
.nav-links a:hover {
    background: #fff;
    color: #800000;
    transform: translateX(6px);
}
.logout-btn {
    background: #fff;
    color: #800000;
    border: none;
    width: 100%;
    padding: 10px;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
.logout-btn:hover {
    background: #f5f5f5;
    transform: translateY(-3px);
}

/* MAIN CONTENT */
.main {
    flex: 1;
    padding: 40px;
    overflow-y: auto;
}
.container {
    max-width: 900px;
    margin: 0 auto;
    background: rgba(255,255,255,0.1);
    border: 2px solid rgba(255,255,255,0.2);
    border-radius: 20px;
    padding: 40px;
    backdrop-filter: blur(10px);
}
h1 {
    text-align: center;
    color: #FFD700;
    margin-bottom: 25px;
}
label {
    font-weight: 600;
}
input, textarea, select {
    width: 100%;
    margin-top: 5px;
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 10px;
    border: none;
    background: rgba(255,255,255,0.2);
    color: #fff;
}
button {
    background: #fff;
    color: #800000;
    font-weight: bold;
    border: none;
    padding: 12px 25px;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: #f5f5f5;
    transform: translateY(-3px);
}
.add-question {
    background: #FFD700;
    color: #800000;
    font-weight: bold;
}
.question-box {
    background: rgba(255,255,255,0.15);
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 20px;
}
</style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div>
            <h2>👨‍🏫 Teacher Panel</h2>
            <div class="nav-links">
                <a href="teacherDashboard.php">🏠 Dashboard</a>
                <a href="teacherQuiz.php">📝 Create Quiz</a>
                <a href="teacherScores.php">📊 Scores</a>
                <a href="teacherStudents.php">👨‍🎓 Manage Students</a>
                <a href="teacherReports.php">📋 Reports</a>
                <a href="teacherAnnouncements.php">📢 Announcements</a>
            </div>
        </div>
        <form action="logout.php" method="POST">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <!-- MAIN -->
    <div class="main">
        <div class="container">
            <h1>📝 Create New Quiz</h1>
            <form method="POST">
                <label>Quiz Title:</label>
                <input type="text" name="title" required>

                <label>Description:</label>
                <textarea name="description" rows="3" required></textarea>

                <div id="questions">
                    <div class="question-box">
                        <label>Question:</label>
                        <input type="text" name="questions[0][question]" required>

                        <label>Option A:</label>
                        <input type="text" name="questions[0][a]" required>

                        <label>Option B:</label>
                        <input type="text" name="questions[0][b]" required>

                        <label>Option C:</label>
                        <input type="text" name="questions[0][c]" required>

                        <label>Option D:</label>
                        <input type="text" name="questions[0][d]" required>

                        <label>Correct Answer:</label>
                        <select name="questions[0][correct]" required>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                </div>

                <button type="button" class="add-question" onclick="addQuestion()">+ Add Another Question</button>
                <br><br>
                <button type="submit">Create Quiz</button>
            </form>
        </div>
    </div>

<script>
let questionCount = 1;
function addQuestion() {
    const container = document.getElementById('questions');
    const div = document.createElement('div');
    div.classList.add('question-box');
    div.innerHTML = `
        <label>Question:</label>
        <input type="text" name="questions[${questionCount}][question]" required>

        <label>Option A:</label>
        <input type="text" name="questions[${questionCount}][a]" required>

        <label>Option B:</label>
        <input type="text" name="questions[${questionCount}][b]" required>

        <label>Option C:</label>
        <input type="text" name="questions[${questionCount}][c]" required>

        <label>Option D:</label>
        <input type="text" name="questions[${questionCount}][d]" required>

        <label>Correct Answer:</label>
        <select name="questions[${questionCount}][correct]" required>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
        </select>
    `;
    container.appendChild(div);
    questionCount++;
}
</script>

</body>
</html>
