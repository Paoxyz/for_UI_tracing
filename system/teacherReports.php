<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['teacher_name'])) {
    header("Location: teacherLogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];

// --- Handle Report Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_title = mysqli_real_escape_string($conn, $_POST['report_title']);
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);

    $conn->query("INSERT INTO teacher_reports (teacher_name, student_name, report_title, details, date_created)
                  VALUES ('$teacher_name', '$student_name', '$report_title', '$details', NOW())");
}

// --- Fetch Reports ---
$report_result = $conn->query("SELECT * FROM teacher_reports ORDER BY date_created DESC");

// --- Fetch quiz analytics ---
$query = "
SELECT q.title, AVG(sc.score) AS avg_score, COUNT(sc.student_id) AS participants
FROM scores sc
JOIN quizzes q ON sc.quiz_id = q.id
GROUP BY q.id
";
$quiz_result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports | ZPPSU OLS</title>
<style>
/* ===== GLOBAL ===== */
* {margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif;}
body {
    height: 100vh;
    background: linear-gradient(rgba(128,0,0,0.9), rgba(178,34,34,0.9)),
                url('trade.jpg') no-repeat center center/cover;
    color: #fff;
    display: flex;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 260px;
    background: rgba(0,0,0,0.65);
    backdrop-filter: blur(10px);
    padding: 25px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 3px 0 12px rgba(0,0,0,0.4);
}
.sidebar h2 {
    color: #fff;
    text-align: center;
    margin-bottom: 25px;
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
}

/* ===== MAIN CONTENT ===== */
.main {
    flex: 1;
    padding: 40px;
    overflow-y: auto;
}
.main h1 {
    font-size: 1.8em;
    color: #FFD700;
    margin-bottom: 20px;
}
.section {
    background: rgba(255,255,255,0.1);
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
}
.section h2 {
    margin-bottom: 15px;
    color: #fff;
}

/* ===== FORM ===== */
form {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
input[type="text"], textarea {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.8);
}
button {
    background: #FFD700;
    color: #800000;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    width: 160px;
}
button:hover {
    background: #fff;
    color: #800000;
}

/* ===== TABLE ===== */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}
th {
    background: rgba(255,255,255,0.2);
    font-weight: bold;
}
tr:hover {
    background: rgba(255,255,255,0.05);
}
.no-data {
    text-align: center;
    padding: 20px;
    color: #ccc;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .sidebar {display: none;}
    .main {padding: 20px;}
    table th, table td {font-size: 0.9em; padding: 8px;}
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
                <a href="teacherScores.php">📊 Scores</a>
                <a href="teacherStudents.php">👨‍🎓 Manage Students</a>
                <a href="teacherReports.php" style="background:#fff;color:#800000;">📋 Reports</a>
                <a href="teacherAnnouncements.php">📢 Announcements</a>
            </div>
        </div>
        <form action="logout.php" method="POST">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        <h1>📋 Reports Management</h1>

        <!-- Create Report Section -->
        <div class="section">
            <h2>📝 Create New Report</h2>
            <form method="POST">
                <input type="text" name="report_title" placeholder="Report Title" required>
                <input type="text" name="student_name" placeholder="Student Name (to report)" required>
                <textarea name="details" rows="4" placeholder="Enter report details..." required></textarea>
                <button type="submit">Submit Report</button>
            </form>
        </div>

        <!-- View Reports Section -->
        <div class="section">
            <h2>📑 View Reports</h2>
            <?php if ($report_result && $report_result->num_rows > 0): ?>
                <table>
                    <tr>
                        <th>Title</th>
                        <th>Student</th>
                        <th>Teacher</th>
                        <th>Date</th>
                        <th>Details</th>
                    </tr>
                    <?php while($r = $report_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['report_title']); ?></td>
                        <td><?= htmlspecialchars($r['student_name']); ?></td>
                        <td><?= htmlspecialchars($r['teacher_name']); ?></td>
                        <td><?= htmlspecialchars($r['date_created']); ?></td>
                        <td><?= nl2br(htmlspecialchars($r['details'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p class="no-data">No reports yet.</p>
            <?php endif; ?>
        </div>

        <!-- Quiz Analytics Section -->
        <div class="section">
            <h2>📊 Quiz Performance Summary</h2>
            <?php if ($quiz_result && $quiz_result->num_rows > 0): ?>
                <table>
                    <tr>
                        <th>Quiz Title</th>
                        <th>Average Score</th>
                        <th>Participants</th>
                    </tr>
                    <?php while($row = $quiz_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['title']); ?></td>
                        <td><?= number_format($row['avg_score'], 2); ?></td>
                        <td><?= $row['participants']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p class="no-data">No quiz reports available yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
