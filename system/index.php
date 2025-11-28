<?php
session_start();
include 'db_connect.php';

// Prevent unwanted output before header()
ob_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $pin = mysqli_real_escape_string($conn, $_POST['pin']);

    $query = "SELECT * FROM students WHERE student_id='$student_id' AND password='$password' AND pin='$pin'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['student_id'] = $row['student_id'];
        $_SESSION['student_name'] = $row['full_name'];
        header("Location: studentDashboard.php");
        exit();
    } else {
        echo "<script>
            alert('Invalid Student ID, Password, or PIN');
            window.location='index.php';
        </script>";
        exit();
    }
}

ob_end_flush();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZPPSU Online Learning System | Student Login</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body {
    height: 100vh;
    width: 100%;
    background: #000;
    overflow: hidden;
    position: relative;
}
body::before {
    content: "";
    position: absolute;
    inset: 0;
    background:
        linear-gradient(rgba(128, 0, 0, 0.7), rgba(178, 34, 34, 0.7)),
        url('trade.jpg') no-repeat center center/cover;
    filter: blur(6px);
    z-index: 0;
}
.wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    width: 100%;
    position: relative;
    z-index: 1;
}
.login-container {
    width: 380px;
    background: rgba(255, 255, 255, 0.08);
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 20px;
    backdrop-filter: blur(20px);
    padding: 45px 35px;
    text-align: center;
    color: #fff;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
    transition: 0.3s;
}
.login-container:hover {
    transform: scale(1.05);
    box-shadow: 0 0 30px rgba(255, 255, 255, 0.4);
}
.logo {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 20px;
    border: 3px solid #fff;
    background-color: #fff;
}
h2 {
    color: #ffffff;
    font-size: 1.5em;
    margin-bottom: 30px;
    text-shadow: 1px 1px 4px #000;
}
.input-group {
    margin-bottom: 18px;
    text-align: left;
}
.input-group label {
    font-weight: 600;
    font-size: 0.9em;
    color: #fff;
}
.input-group input {
    width: 100%;
    padding: 10px 12px;
    margin-top: 6px;
    border: none;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    outline: none;
    transition: 0.3s;
}
.input-group input:focus {
    background: rgba(255, 255, 255, 0.3);
    border: 1px solid #fff;
}
.btn {
    width: 100%;
    background: #ffffff;
    color: #800000;
    font-weight: bold;
    border: none;
    padding: 12px;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
    margin-bottom: 15px;
}
.btn:hover {
    background: #f5f5f5;
    transform: translateY(-3px);
}
.btn-secondary {
    background: transparent;
    border: 2px solid #fff;
    color: #fff;
}
.btn-secondary:hover {
    background: #fff;
    color: #800000;
}
.footer {
    margin-top: 20px;
    font-size: 0.8em;
    color: #ddd;
}
.link {
    color: #fff;
    text-decoration: underline;
    cursor: pointer;
}
.link:hover {
    color: #ffb3b3;
}
</style>
</head>
<body>
    <div class="wrapper">
        <div class="login-container">
            <img src="logo.jpg" alt="ZPPSU Logo" class="logo">
            <h2>ZPPSU Online Learning System</h2>

            <form action="index.php" method="POST">
                <div class="input-group">
                    <label for="student_id">Student ID Number</label>
                    <input type="text" id="student_id" name="student_id" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="input-group">
                    <label for="pin">PIN</label>
                    <input type="password" id="pin" name="pin" required>
                </div>

                <button type="submit" class="btn">Login</button>
            </form>

            <a href="studentRegister.php" class="link">Create a Student Account</a>

            <form action="teacherLogin.php" method="GET" style="margin-top:15px;">
                <button type="submit" class="btn btn-secondary">Switch to Teacher Login</button>
            </form>

            <p class="footer">© 2025 Zamboanga Peninsula Polytechnic State University</p>
        </div>
    </div>
</body>
</html>
