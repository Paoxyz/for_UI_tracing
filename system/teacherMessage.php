<?php
include 'db_connect.php';
session_start();

// ✅ Ensure teacher is logged in properly
if (!isset($_SESSION['teacher_id'])) {
    // For development, you can comment this line temporarily if needed
    header("Location: index.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

// ✅ Get student ID from URL
if (!isset($_GET['student_id'])) {
    die("No student selected.");
}
$student_id = mysqli_real_escape_string($conn, $_GET['student_id']);

// ✅ Handle sending a new message
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['message'])) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $insert = "INSERT INTO messages (sender_id, receiver_id, message, sender_type)
               VALUES ('$teacher_id', '$student_id', '$message', 'teacher')";
    mysqli_query($conn, $insert);
}

// ✅ Fetch chat messages
$query = "
    SELECT * FROM messages
    WHERE (sender_id='$student_id' AND receiver_id='$teacher_id')
       OR (sender_id='$teacher_id' AND receiver_id='$student_id')
    ORDER BY timestamp ASC
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Messages | Teacher Panel</title>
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
h2 {
    color: #FFD700;
    margin-bottom: 20px;
    text-shadow: 0 0 10px rgba(255,215,0,0.7);
}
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
}
.message { margin-bottom: 15px; display: flex; flex-direction: column; }
.sent { align-items: flex-end; }
.received { align-items: flex-start; }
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
button:hover {
    background: #f5f5f5;
    transform: translateY(-3px);
}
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

<h2>💬 Chat with Student ID: <?= htmlspecialchars($student_id) ?></h2>

<div class="chat-box">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="message <?= $row['sender_type'] === 'teacher' ? 'sent' : 'received' ?>">
            <div class="bubble"><?= htmlspecialchars($row['message']) ?></div>
            <div class="timestamp"><?= date('M d, Y h:i A', strtotime($row['timestamp'])) ?></div>
        </div>
    <?php endwhile; ?>
</div>

<form method="POST">
    <textarea name="message" placeholder="Type your message..." required></textarea>
    <button type="submit">Send</button>
</form>

<a href="teacherDashboard.php" class="back-btn">⬅ Back to Dashboard</a>

</body>
</html>
