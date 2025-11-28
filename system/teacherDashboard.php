<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['teacher_name'])) {
    header("Location: teacherLogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Dashboard | ZPPSU OLS</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body {
    height: 100vh;
    background: linear-gradient(rgba(128,0,0,0.85), rgba(178,34,34,0.9)), url('trade.jpg') no-repeat center center/cover;
    display: flex;
    color: #fff;
}

/* SIDEBAR */
.sidebar {
    width: 270px;
    background: rgba(0, 0, 0, 0.65);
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

/* MAIN */
.main {
    flex: 1;
    padding: 40px;
    overflow-y: auto;
}
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.header h1 {
    font-size: 1.8em;
}
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 40px;
}
.card {
    background: rgba(255,255,255,0.12);
    border: 2px solid rgba(255,255,255,0.25);
    border-radius: 15px;
    padding: 25px;
    text-align: center;
    backdrop-filter: blur(10px);
    transition: 0.3s;
    cursor: pointer;
}
.card:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px rgba(255,255,255,0.4);
}
.card h3 {
    margin-bottom: 10px;
}
.card p {
    color: #ddd;
}
</style>
</head>
<body>
    <div class="sidebar">
        <div>
            <h2>👨‍🏫 Teacher Panel</h2>
            <div class="nav-links">
                <a href="teacherDashboard.php">🏠 Dashboard</a>
                
                <a href="teacherLessons.php">📚 Lessons & Activities</a>
                
                <a href="teacherQuiz.php">📝 Create Quiz</a>
                <a href="teacherScores.php">📊 Scores</a>
                <a href="teacherStudents.php">👨‍🎓 Manage Students</a>
                <a href="teacherReports.php">📋 Reports</a>
                <a href="teacherAnnouncements.php">📢 Announcements</a>
                <a href="teacherMessage.php">💬 Messages</a>
            </div>
        </div>
        <form action="logout.php" method="POST">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        <div class="header">
            <h1>Welcome, <?php echo htmlspecialchars($teacher_name); ?>!</h1>
            <p>ZPPSU Online Learning System</p>
        </div>

        <div class="dashboard-grid">
            
            <div class="card" onclick="window.location.href='teacherLessons.php'">
                <h3>📚 Lessons & Activities</h3>
                <p>Upload modules, PDF lessons, and activities.</p>
            </div>

            <div class="card" onclick="window.location.href='teacherQuiz.php'">
                <h3>📝 Create Quiz</h3>
                <p>Design quizzes for your students.</p>
            </div>

            <div class="card" onclick="window.location.href='teacherScores.php'">
                <h3>📊 Manage Scores</h3>
                <p>Automatically view and record quiz results.</p>
            </div>

            <div class="card" onclick="window.location.href='teacherStudents.php'">
                <h3>👨‍🎓 Manage Students</h3>
                <p>View, add, or remove student records.</p>
            </div>

            <div class="card" onclick="window.location.href='teacherReports.php'">
                <h3>📋 Reports</h3>
                <p>Generate academic performance summaries.</p>
            </div>

            <div class="card" onclick="window.location.href='teacherAnnouncements.php'">
                <h3>📢 Announcements</h3>
                <p>Post updates and important class information.</p>
            </div>

            <div class="card" onclick="window.location.href='teacherMessage.php'">
                <h3>💬 Messages</h3>
                <p>Chat with your students privately.</p>
            </div>
        </div>
    </div>
</body>
</html>