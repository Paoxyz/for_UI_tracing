<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$result = mysqli_query($conn, "SELECT AVG(grade) as average FROM grades WHERE student_id='$student_id'");
$data = mysqli_fetch_assoc($result);
$average = $data['average'] ?? 0;
$progress = min(100, max(0, $average)); // limit visually
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Progress Tracker | ZPPSU OLS</title>
<style>
* {
    margin: 0; padding: 0; box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body {
    height: 100vh;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, rgba(128,0,0,0.9), rgba(178,34,34,0.9)),
                url('trade.jpg') no-repeat center center/cover;
    background-attachment: fixed;
    color: #fff;
    text-align: center;
    padding: 40px;
}

/* ===== HEADER ===== */
h2 {
    color: #FFD700;
    margin-bottom: 30px;
    text-shadow: 0 0 10px rgba(255,215,0,0.7);
    font-size: 2em;
}

/* ===== CARD ===== */
.progress-card {
    width: 80%;
    max-width: 600px;
    background: rgba(255,255,255,0.1);
    border: 2px solid rgba(255,255,255,0.2);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 0 20px rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.progress-card:hover {
    transform: scale(1.03);
    box-shadow: 0 0 25px rgba(255,255,255,0.3);
}

/* ===== PROGRESS BAR ===== */
.progress-container {
    width: 100%;
    background: rgba(255,255,255,0.1);
    border-radius: 50px;
    overflow: hidden;
    height: 35px;
    margin-top: 20px;
    position: relative;
}
.progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #FFD700, #FF6347, #DC143C);
    width: 0%;
    border-radius: 50px;
    box-shadow: 0 0 20px rgba(255,215,0,0.7);
    transition: width 1.2s ease;
}
.percentage {
    position: absolute;
    width: 100%;
    top: 5px;
    font-weight: 600;
    font-size: 1.1em;
    text-shadow: 0 0 10px rgba(0,0,0,0.7);
}

/* ===== STATS ===== */
.stats {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 25px;
    flex-wrap: wrap;
}
.stat-box {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    padding: 15px 25px;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    box-shadow: 0 0 10px rgba(255,255,255,0.1);
    transition: transform 0.3s ease;
}
.stat-box:hover {
    transform: scale(1.05);
}
.stat-title {
    font-size: 0.9em;
    color: #FFD700;
}
.stat-value {
    font-size: 1.5em;
    font-weight: bold;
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

<h2>📈 Progress Tracker</h2>

<div class="progress-card">
    <div class="progress-container">
        <div class="progress-bar" id="progress-bar"></div>
        <div class="percentage" id="percent-text"><?= number_format($average, 2) ?>%</div>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-title">Average Grade</div>
            <div class="stat-value"><?= number_format($average, 2) ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-title">Performance Level</div>
            <div class="stat-value">
                <?php
                    if ($average >= 90) echo "🌟 Excellent";
                    elseif ($average >= 80) echo "👍 Good";
                    elseif ($average >= 70) echo "📘 Fair";
                    else echo "⚠️ Needs Improvement";
                ?>
            </div>
        </div>
    </div>
</div>

<a href="studentDashboard.php" class="back-btn">⬅ Back to Dashboard</a>

<script>
// Animate the progress bar on load
window.addEventListener('load', () => {
    const bar = document.getElementById('progress-bar');
    setTimeout(() => {
        bar.style.width = '<?= $progress ?>%';
    }, 200);
});
</script>

</body>
</html>
