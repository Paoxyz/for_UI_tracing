<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// ===== GET TEACHERS LIST =====
$teachers = mysqli_query($conn, "SELECT id, full_name FROM teachers");


// ===== SET CURRENT TEACHER =====
$teacher_id = isset($_GET['teacher_id']) ? $_GET['teacher_id'] : null;

// ===== SEND MESSAGE =====
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['message']) && !empty($_POST['teacher_id'])) {
    $teacher_id = $_POST['teacher_id'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    mysqli_query($conn, "INSERT INTO messages (sender_id, receiver_id, message, sender_type)
                         VALUES ('$student_id', '$teacher_id', '$message', 'student')");
}

// ===== FETCH CHAT MESSAGES =====
$result = null;
if ($teacher_id) {
    $result = mysqli_query($conn, "
        SELECT * FROM messages
        WHERE (sender_id='$student_id' AND receiver_id='$teacher_id')
           OR (sender_id='$teacher_id' AND receiver_id='$student_id')
        ORDER BY timestamp ASC
    ");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Messages | ZPPSU OLS</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
body {
    min-height: 100vh;
    background: linear-gradient(135deg, rgba(128,0,0,0.9), rgba(178,34,34,0.9)),
                url('trade.jpg') no-repeat center center/cover;
    background-attachment: fixed;
    color: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 40px 20px;
}

/* ===== HEADER ===== */
h2 {
    color: #FFD700;
    margin-bottom: 20px;
    text-shadow: 0 0 10px rgba(255,215,0,0.7);
}

/* ===== CHAT BOX ===== */
.chat-box {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 20px;
    width: 90%;
    max-width: 800px;
    height: 500px;
    padding: 20px;
    overflow-y: auto;
    backdrop-filter: blur(12px);
    box-shadow: 0 0 20px rgba(255,255,255,0.15);
    margin-top: 20px;
}
.message {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}
.sent {
    align-items: flex-end;
}
.received {
    align-items: flex-start;
}
.bubble {
    max-width: 70%;
    padding: 10px 15px;
    border-radius: 15px;
    font-size: 0.95em;
    line-height: 1.4;
    word-wrap: break-word;
}
.sent .bubble {
    background: linear-gradient(90deg, #ff6347, #b22222);
    color: #fff;
    border-bottom-right-radius: 0;
}
.received .bubble {
    background: rgba(255,255,255,0.2);
    color: #fff;
    border-bottom-left-radius: 0;
}
.timestamp {
    font-size: 0.75em;
    color: #ccc;
    margin-top: 4px;
}

/* ===== FORM ===== */
form {
    display: flex;
    justify-content: center;
    gap: 10px;
    width: 90%;
    max-width: 800px;
    margin-top: 20px;
}
textarea {
    flex: 1;
    border-radius: 10px;
    border: none;
    padding: 12px;
    font-size: 1em;
    resize: none;
    background: rgba(255,255,255,0.15);
    color: #fff;
    outline: none;
}
textarea::placeholder { color: #ddd; }
button {
    background: #fff;
    color: #800000;
    border: none;
    padding: 12px 20px;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
button:hover { background: #f5f5f5; transform: translateY(-3px); }

/* ===== SELECT DROPDOWN ===== */
select {
    background: rgba(255,255,255,0.15);
    color: #fff;
    border: none;
    padding: 10px;
    border-radius: 10px;
    font-size: 1em;
    outline: none;
}
option { color: #000; }

/* ===== BACK BUTTON ===== */
.back-btn {
    margin-top: 25px;
    text-decoration: none;
    color: #800000;
    background: #fff;
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: bold;
    transition: 0.3s;
}
.back-btn:hover {
    background: #f5f5f5;
    transform: translateY(-3px);
}
</style>
</head>
<body>

<h2>💬 Message Your Teacher</h2>

<!-- ===== SELECT TEACHER ===== -->
<form method="GET" style="margin-bottom: 20px;">
    <select name="teacher_id" onchange="this.form.submit()" required>
        <option value="">-- Select a Teacher --</option>
        <?php while ($t = mysqli_fetch_assoc($teachers)): ?>
            <option value="<?= $t['id'] ?>" <?= ($teacher_id == $t['id']) ? 'selected' : '' ?>>
               <?= htmlspecialchars($t['full_name']) ?>
            </option>
        <?php endwhile; ?>
    </select>
</form>

<!-- ===== CHAT BOX ===== -->
<?php if ($teacher_id): ?>
<div class="chat-box">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="message <?= $row['sender_type'] === 'student' ? 'sent' : 'received' ?>">
                <div class="bubble"><?= htmlspecialchars($row['message']) ?></div>
                <div class="timestamp"><?= date('M d, Y h:i A', strtotime($row['timestamp'])) ?></div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; color:#ccc;">No messages yet.</p>
    <?php endif; ?>
</div>

<!-- ===== SEND MESSAGE FORM ===== -->
<form method="POST">
    <input type="hidden" name="teacher_id" value="<?= htmlspecialchars($teacher_id) ?>">
    <textarea name="message" placeholder="Type your message..." required></textarea>
    <button type="submit">Send</button>
</form>
<?php endif; ?>

<a href="studentDashboard.php" class="back-btn">⬅ Back to Dashboard</a>

</body>
</html>
