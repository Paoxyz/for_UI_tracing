<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['student_name'])) {
    header("Location: index.php");
    exit();
}

$student_name = $_SESSION['student_name'];
$student_id = "";

// 1. Try to get ID from Session
if (isset($_SESSION['student_id'])) {
    $student_id = $_SESSION['student_id'];
} else {
    // 2. If no ID in session, try to find it in DB using the name
    $user_query = "SELECT student_id FROM users WHERE name = ? LIMIT 1"; 
    if ($stmt = $conn->prepare($user_query)) {
        $stmt->bind_param("s", $student_name);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $student_id = $row['student_id'];
            $_SESSION['student_id'] = $student_id; 
        }
    }
}

// 3. FALLBACK: Generate a dummy ID if none exists (for demo purposes)
if (empty($student_id)) {
     $student_id = '2023-001'; 
}

// --- AUTO-ENROLLMENT LOGIC ---
// Check if this student has any grades/courses yet
$check_sql = "SELECT id FROM grades WHERE student_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("s", $student_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

// If no courses found, insert default ones automatically
if ($check_result->num_rows === 0) {
    $default_subjects = [
        ['IT 101: Introduction to Computing', 0.00, 1],
        ['MATH 101: College Algebra', 0.00, 2],
        ['PROG 102: Computer Programming 1', 0.00, 1],
        ['ENG 101: Purposive Communication', 0.00, 3],
        ['PE 2: Rhytmic Activities', 0.00, 4]
    ];

    $insert_stmt = $conn->prepare("INSERT INTO grades (student_id, subject, grade, teacher_id) VALUES (?, ?, ?, ?)");
    
    foreach ($default_subjects as $subject) {
        $insert_stmt->bind_param("ssdi", $student_id, $subject[0], $subject[1], $subject[2]);
        $insert_stmt->execute();
    }
}
// -----------------------------------------------------------------------

// Fetch enrolled subjects
$query = "SELECT subject, grade FROM grades WHERE student_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Courses | ZPPSU OLS</title>
<style>
/* ===== GLOBAL RESET ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* ===== BACKGROUND ===== */
body {
    height: 100vh;
    display: flex;
    background: linear-gradient(135deg, rgba(128,0,0,0.95), rgba(178,34,34,0.9)),
                url('trade.jpg') no-repeat center center/cover;
    background-attachment: fixed;
    color: #fff;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 270px;
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(12px);
    border-right: 2px solid rgba(255,255,255,0.1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 25px;
    box-shadow: 3px 0 10px rgba(0, 0, 0, 0.4);
    transition: 0.3s;
}
.sidebar:hover {
    width: 280px;
}
.sidebar h2 {
    text-align: center;
    font-size: 1.4em;
    margin-bottom: 30px;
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
}
.nav-links a:hover {
    background: rgba(255,255,255,0.9);
    color: #800000;
    transform: translateX(6px);
    font-weight: 600;
}
.nav-links a.active {
    background: #fff;
    color: #800000;
    font-weight: 700;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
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
}

/* ===== HEADER ===== */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.header h1 {
    font-size: 1.8em;
    text-shadow: 1px 1px 10px rgba(255,255,255,0.3);
}
.header p {
    font-size: 0.9em;
    color: #ddd;
}

/* ===== CARD ===== */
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
    margin-bottom: 8px;
}
.welcome-card p {
    color: #ccc;
}

/* ===== TABLE ===== */
.table-container {
    margin-top: 35px;
    overflow-x: auto;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.1);
}
.table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 15px;
    overflow: hidden;
}
.table th, .table td {
    padding: 15px 18px;
    text-align: left;
}
.table th {
    background: rgba(255,255,255,0.25);
    color: #fff;
    font-weight: 600;
}
.table tr {
    background: rgba(255,255,255,0.08);
    transition: 0.3s;
}
.table tr:nth-child(even) {
    background: rgba(255,255,255,0.03);
}
.table tr:hover {
    background: rgba(255,255,255,0.25);
    transform: scale(1.01);
}
.table td {
    color: #fff;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

/* ===== STATUS BADGE ===== */
.status-badge {
    background: rgba(76, 175, 80, 0.2);
    color: #66bb6a;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85em;
    font-weight: 600;
    border: 1px solid rgba(76, 175, 80, 0.4);
    display: inline-block;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ===== ANIMATION ===== */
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
            <a href="studentCourses.php" class="active">📘 My Courses</a>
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
        <h1>📘 My Courses</h1>
        <p>Student ID: <?php echo htmlspecialchars($student_id); ?></p>
    </div>

    <div class="welcome-card">
        <h2>Your Enrolled Subjects</h2>
        <p>All your active courses are listed below.</p>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Current Grade</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['subject']); ?></td>
                            <td>
                                <?php 
                                    $g = $row['grade']; 
                                    echo ($g == 0.00) ? "<em>No Grade Yet</em>" : htmlspecialchars($g); 
                                ?>
                            </td>
                            <td>
                                <span class="status-badge">Enrolled</span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align:center; padding: 30px;">
                        No enrolled courses found for ID: <strong><?php echo $student_id; ?></strong>
                    </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>