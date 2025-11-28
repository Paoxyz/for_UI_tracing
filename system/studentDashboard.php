<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['student_name'])) {
    header("Location: index.php");
    exit();
}

$student_name = $_SESSION['student_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard | ZPPSU OLS</title>
<style>
/* ===== RESET ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* ===== BACKGROUND ===== */
body {
    height: 100vh;
    width: 100%;
    display: flex;
    background: linear-gradient(135deg, rgba(128,0,0,0.9), rgba(178,34,34,0.9)),
                url('trade.jpg') no-repeat center center/cover;
    background-attachment: fixed;
    color: #fff;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 270px;
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(12px);
    border-right: 2px solid rgba(255, 255, 255, 0.1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 25px;
    transition: 0.3s;
    box-shadow: 3px 0 10px rgba(0, 0, 0, 0.5);
}
.sidebar:hover {
    width: 280px;
}
.sidebar h2 {
    text-align: center;
    font-size: 1.4em;
    margin-bottom: 30px;
    letter-spacing: 1px;
    color: #fff;
    text-shadow: 1px 1px 10px rgba(255,255,255,0.2);
}

/* ===== NAV LINKS ===== */
.nav-links a {
    display: block;
    text-decoration: none;
    color: #fff;
    font-weight: 500;
    padding: 12px 14px;
    border-radius: 10px;
    margin: 8px 0;
    transition: 0.3s;
    position: relative;
}
.nav-links a:hover {
    background: rgba(255,255,255,0.9);
    color: #800000;
    transform: translateX(6px);
    font-weight: 600;
}

/* ===== LOGOUT BUTTON ===== */
.logout-btn {
    background: #fff;
    color: #800000;
    border: none;
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 15px;
}
.logout-btn:hover {
    background: #f5f5f5;
    transform: translateY(-3px);
}

/* ===== MAIN CONTENT ===== */
.main {
    flex: 1;
    padding: 40px 50px;
    overflow-y: auto;
    backdrop-filter: blur(10px);
    position: relative;
}

/* ===== HEADER ===== */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.header h1 {
    font-size: 1.8em;
    text-shadow: 1px 1px 10px rgba(255,255,255,0.2);
}
.header p {
    font-size: 0.9em;
    color: #ddd;
}

/* ===== WELCOME PANEL ===== */
.welcome-card {
    background: rgba(255,255,255,0.12);
    border: 2px solid rgba(255,255,255,0.25);
    border-radius: 15px;
    padding: 25px 30px;
    margin-top: 30px;
    animation: fadeIn 0.8s ease-in-out;
    backdrop-filter: blur(18px);
    position: relative;
    overflow: hidden;
}
.welcome-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: -60%;
    width: 60%;
    height: 100%;
    background: rgba(255,255,255,0.1);
    transform: skewX(-20deg);
    transition: 0.6s;
}
.welcome-card:hover::before {
    left: 120%;
}
.welcome-card h2 {
    color: #fff;
    margin-bottom: 10px;
}
.welcome-card p {
    color: #ddd;
    font-size: 0.95em;
}

/* ===== DASHBOARD CARDS ===== */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 40px;
}
.card {
    background: rgba(255,255,255,0.1);
    border: 2px solid rgba(255,255,255,0.2);
    border-radius: 15px;
    padding: 25px;
    backdrop-filter: blur(15px);
    text-align: center;
    transition: 0.3s;
    cursor: pointer;
}
.card:hover {
    transform: scale(1.05);
    box-shadow: 0 0 25px rgba(255,255,255,0.4);
}
.card h3 {
    margin-bottom: 12px;
}
.card p {
    color: #ddd;
}

/* ===== ANIMATIONS ===== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>
    <div class="sidebar">
        <div>
            <h2>🎓 Student Panel</h2>
            <div class="nav-links">
                <a href="studentDashboard.php">🏠 Dashboard</a>
                
                <a href="studentLessons.php">📚 Lessons & Activities</a>
                
                <a href="studentCourses.php">📘 My Courses</a>
                <a href="studentProgress.php">⭐ Progress</a>
                <a href="studentAnnouncements.php">📰 Announcements</a>
                <a href="studentMessages.php">📤 Messages</a>
            </div>
        </div>
        <form action="logout.php" method="POST">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        <div class="header">
            <h1>Welcome, <?php echo htmlspecialchars($student_name); ?>!</h1>
            <p>ZPPSU Online Learning System</p>
        </div>

        <div class="welcome-card">
            <h2>👋 Hello <?php echo htmlspecialchars($student_name); ?>!</h2>
            <p>Welcome back to your learning dashboard. Stay focused, keep learning, and make today productive!</p>
        </div>

        <div class="dashboard-grid">
            
            <div class="card" onclick="window.location.href='studentLessons.php'">
                <h3>📚 Lessons & Activities</h3>
                <p>Download modules and activities.</p>
            </div>

            <div class="card" onclick="window.location.href='studentCourses.php'">
                <h3>📘 My Courses</h3>
                <p>View and manage your enrolled courses.</p>
            </div>
            <div class="card" onclick="window.location.href='studentProgress.php'">
                <h3>📈 Progress Tracker</h3>
                <p>Monitor your learning achievements and performance.</p>
            </div>
            <div class="card" onclick="window.location.href='studentAnnouncements.php'">
                <h3>📰 Announcements</h3>
                <p>Stay updated with school and class announcements.</p>
            </div>
            <div class="card" onclick="window.location.href='studentTasks.php'">
                <h3>🎯 Upcoming Tasks</h3>
                <p>Check upcoming quizzes, activities, and deadlines.</p>
            </div>
            <div class="card" onclick="window.location.href='studentQuiz.php'">
                <h3>📝 Take Quiz</h3>
                <p>Answer available quizzes and test your knowledge.</p>
            </div>
        </div>
    </div>
</body>
</html>