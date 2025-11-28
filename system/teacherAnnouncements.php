<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['teacher_name'])) {
    header("Location: teacherLogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];

// --- Handle Add / Update ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $body = mysqli_real_escape_string($conn, $_POST['body']);

    if (isset($_POST['edit_id']) && !empty($_POST['edit_id'])) {
        $id = intval($_POST['edit_id']);
        $conn->query("UPDATE announcements SET title='$title', body='$body' WHERE id=$id");
    } else {
        $conn->query("INSERT INTO announcements (teacher_name, title, body, date_posted)
                      VALUES ('$teacher_name', '$title', '$body', NOW())");
    }

    header("Location: teacherAnnouncements.php");
    exit();
}

// --- Handle Delete ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM announcements WHERE id=$id");
    header("Location: teacherAnnouncements.php");
    exit();
}

// --- Handle Edit Fetch ---
$editData = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $editResult = $conn->query("SELECT * FROM announcements WHERE id=$id");
    $editData = $editResult->fetch_assoc();
}

// --- Fetch Announcements ---
$result = $conn->query("SELECT * FROM announcements ORDER BY date_posted DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Announcements | ZPPSU OLS</title>
<style>
/* === CRIMSON THEME STYLES WITH BACKGROUND IMAGE === */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    display: flex;
    min-height: 100vh;
    color: #fff;
    position: relative;
    background: #000;
}

/* Background overlay and blur */
body::before {
    content: "";
    position: fixed;
    inset: 0;
    background:
        linear-gradient(rgba(128, 0, 0, 0.85), rgba(178, 34, 34, 0.85)),
        url('trade.jpg') no-repeat center center/cover;
    filter: blur(5px);
    z-index: 0;
}

/* Ensure content appears above blur */
.sidebar, .main {
    position: relative;
    z-index: 1;
}

/* === SIDEBAR === */
.sidebar {
    width: 250px;
    background: rgba(0, 0, 0, 0.6);
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 20px;
    backdrop-filter: blur(10px);
    box-shadow: 3px 0 10px rgba(0,0,0,0.5);
}

.sidebar h2 {
    text-align: center;
    font-size: 22px;
    margin-bottom: 20px;
}

.nav-links a {
    display: block;
    color: #fff;
    text-decoration: none;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 8px;
    transition: 0.3s;
}

.nav-links a:hover {
    background: #fff;
    color: #800000;
}

.logout-btn {
    background: #fff;
    color: #800000;
    border: none;
    padding: 10px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    width: 100%;
}

.logout-btn:hover {
    background: #ffd1d1;
}

/* === MAIN CONTENT === */
.main {
    flex: 1;
    padding: 40px;
    backdrop-filter: blur(5px);
}

.main h1 {
    font-size: 28px;
    margin-bottom: 10px;
    color: #FFD700;
}

form {
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: rgba(255,255,255,0.1);
    padding: 20px;
    border-radius: 12px;
    max-width: 600px;
    margin-top: 20px;
    box-shadow: 0 0 10px rgba(0,0,0,0.4);
}

form label {
    font-weight: bold;
    color: #fff;
}

form input[type="text"],
form textarea {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.8);
}

form button {
    background: #fff;
    color: #800000;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    width: 180px;
}

form button:hover {
    background: #ffd1d1;
}

/* === ANNOUNCEMENTS LIST === */
.announcement-card {
    background: rgba(255,255,255,0.12);
    padding: 20px;
    border-radius: 12px;
    margin-top: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
}

.announcement-card h3 {
    margin: 0 0 8px;
    color: #fff;
}

.announcement-card p {
    color: #f5f5f5;
    line-height: 1.6;
}

.announcement-card small {
    display: block;
    margin-top: 10px;
    color: #ddd;
}

.action-btns {
    margin-top: 10px;
}

.action-btns a {
    text-decoration: none;
    color: #fff;
    background: #800000;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 0.9em;
    margin-right: 8px;
    transition: 0.3s;
}

.action-btns a:hover {
    background: #fff;
    color: #800000;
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
                <a href="teacherReports.php">📋 Reports</a>
                <a href="teacherAnnouncements.php" style="background:#fff;color:#800000;">📢 Announcements</a>
            </div>
        </div>
        <form action="logout.php" method="POST">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        <h1>📢 <?= $editData ? 'Edit Announcement' : 'Create Announcement' ?></h1>
        <form method="POST">
            <input type="hidden" name="edit_id" value="<?= $editData['id'] ?? '' ?>">
            <label>Title:</label>
            <input type="text" name="title" placeholder="Enter announcement title" 
                   value="<?= htmlspecialchars($editData['title'] ?? '') ?>" required>

            <label>Message:</label>
            <textarea name="body" rows="5" placeholder="Write your message..." required><?= htmlspecialchars($editData['body'] ?? '') ?></textarea>

            <button type="submit"><?= $editData ? 'Update Announcement' : 'Post Announcement' ?></button>
            <?php if ($editData): ?>
                <a href="teacherAnnouncements.php" style="color:#fff;text-decoration:underline;margin-top:5px;">Cancel Edit</a>
            <?php endif; ?>
        </form>

        <h2 style="margin-top:40px;">📜 Recent Announcements</h2>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="announcement-card">
                <h3><?= htmlspecialchars($row['title']); ?></h3>
                <p><?= nl2br(htmlspecialchars($row['body'])); ?></p>
                <small>Posted by <?= htmlspecialchars($row['teacher_name']); ?> on <?= $row['date_posted']; ?></small>
                <div class="action-btns">
                    <a href="?edit=<?= $row['id']; ?>">✏️ Edit</a>
                    <a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this announcement?')">🗑 Delete</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
