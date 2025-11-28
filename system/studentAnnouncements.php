<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM announcements ORDER BY date_posted DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Announcements | ZPPSU OLS</title>
<style>
* {
    margin: 0; padding: 0; box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body {
    min-height: 100vh;
    width: 100%;
    background: linear-gradient(135deg, rgba(128,0,0,0.9), rgba(178,34,34,0.9)),
                url('trade.jpg') no-repeat center center/cover;
    background-attachment: fixed;
    color: #fff;
    text-align: center;
    padding: 40px 20px;
}

/* ===== HEADER ===== */
h2 {
    color: #FFD700;
    margin-bottom: 30px;
    text-shadow: 0 0 10px rgba(255,215,0,0.7);
    font-size: 2em;
}

/* ===== ANNOUNCEMENT CARD ===== */
.announcement-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 25px;
    max-width: 800px;
    margin: 0 auto;
}
.announcement {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 20px;
    padding: 25px 30px;
    width: 100%;
    text-align: left;
    box-shadow: 0 0 15px rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.announcement:hover {
    transform: scale(1.02);
    box-shadow: 0 0 25px rgba(255,255,255,0.3);
}
.title {
    font-size: 1.4em;
    color: #FFD700;
    margin-bottom: 10px;
}
.date {
    font-size: 0.9em;
    color: #ccc;
    margin-bottom: 15px;
}
.content {
    font-size: 1em;
    line-height: 1.5;
}

/* ===== BACK BUTTON ===== */
.back-btn {
    margin-top: 35px;
    display: inline-block;
    background: #fff;
    color: #800000;
    padding: 12px 25px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    box-shadow: 0 0 15px rgba(255,255,255,0.2);
}
.back-btn:hover {
    background: #f5f5f5;
    transform: translateY(-3px);
    box-shadow: 0 0 25px rgba(255,255,255,0.4);
}
</style>
</head>
<body>

<h2>📢 Announcements</h2>

<div class="announcement-container">
<?php if (mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="announcement">
            <div class="title"><?= htmlspecialchars($row['title']) ?></div>
            <div class="date">📅 <?= date('F j, Y', strtotime($row['date_posted'])) ?></div>
            <div class="content">
                <?= nl2br(htmlspecialchars(!empty($row['body']) ? $row['body'] : $row['message'])) ?>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No announcements available.</p>
<?php endif; ?>
</div>

<a href="studentDashboard.php" class="back-btn">⬅ Back to Dashboard</a>

</body>
</html>
