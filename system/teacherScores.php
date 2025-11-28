<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['teacher_name'])) {
    header("Location: teacherLogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];

// Fetch quiz scores joined with student names and quiz titles
$query = "
SELECT s.full_name AS student_name, q.title AS quiz_title, sc.score, sc.total_score, sc.date_taken
FROM scores sc
JOIN students s ON sc.student_id = s.id
JOIN quizzes q ON sc.quiz_id = q.id
ORDER BY sc.date_taken DESC
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Scores | ZPPSU OLS</title>
<style>
/* === GLOBAL === */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body {
    height: 100vh;
    display: flex;
    background: linear-gradient(rgba(128,0,0,0.85), rgba(178,34,34,0.9)), url('trade.jpg') no-repeat center/cover;
    color: #fff;
}

/* === SIDEBAR === */
.sidebar {
    width: 260px;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(10px);
    padding: 25px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 3px 0 10px rgba(0,0,0,0.3);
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
    transform: translateX(5px);
}
.nav-links a.active {
    background: #fff;
    color: #800000;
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
}

/* === MAIN CONTENT === */
.main {
    flex: 1;
    padding: 40px;
    overflow-y: auto;
}
.main h1 {
    font-size: 2em;
    color: #FFD700;
    margin-bottom: 20px;
    text-align: center;
}

/* === TABLE === */
table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    overflow: hidden;
}
th, td {
    padding: 12px 15px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}
th {
    background: rgba(255,255,255,0.25);
    color: #fff;
    font-weight: bold;
}
tr:hover {
    background: rgba(255,255,255,0.15);
    transition: 0.2s;
}

/* === BACK BUTTON === */
.back-btn {
    margin-top: 25px;
    display: inline-block;
    background: #FFD700;
    color: #800000;
    border: none;
    padding: 10px 25px;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
.back-btn:hover {
    background: #fff;
}
</style>
</head>
<body>
    <div class="sidebar">
        <div>
            <h2>👨‍🏫 Teacher Panel</h2>
            <div class="nav-links">
                <a href="teacherDashboard.php">🏠 Dashboard</a>
                <a href="teacherQuiz.php">📝 Create Quiz</a>
                <a href="teacherScores.php" class="active">📊 Scores</a>
                <a href="teacherStudents.php">👨‍🎓 Manage Students</a>
                <a href="teacherReports.php">📋 Reports</a>
                <a href="teacherAnnouncements.php">📢 Announcements</a>
            </div>
        </div>
        <form action="logout.php" method="POST">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        <h1>📊 Student Quiz Scores</h1>
        <table>
            <tr>
                <th>Student Name</th>
                <th>Quiz Title</th>
                <th>Score</th>
                <th>Total</th>
                <th>Date Taken</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['student_name']); ?></td>
                <td><?= htmlspecialchars($row['quiz_title']); ?></td>
                <td><?= htmlspecialchars($row['score']); ?></td>
                <td><?= htmlspecialchars($row['total_score']); ?></td>
                <td><?= htmlspecialchars($row['date_taken']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <button class="back-btn" onclick="window.location.href='teacherDashboard.php'">⬅ Back to Dashboard</button>
    </div>
</body>
</html>
