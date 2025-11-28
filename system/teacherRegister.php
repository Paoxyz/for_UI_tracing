<?php
session_start();
include 'db_connect.php';

// Prevent unwanted output before header()
ob_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $pin = mysqli_real_escape_string($conn, $_POST['pin']);

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit();
    }

    // Check if username already exists
    $check_query = "SELECT * FROM teachers WHERE username='$username'";
    $check_result = mysqli_query($conn, $check_query);
    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Username already exists!'); window.history.back();</script>";
        exit();
    }

    // Hash password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $insert_query = "INSERT INTO teachers (full_name, username, password, pin) 
                     VALUES ('$full_name', '$username', '$hashed_password', '$pin')";
    if (mysqli_query($conn, $insert_query)) {
        echo "<script>
                alert('Account created successfully! You can now log in.');
                window.location='teacherLogin.php';
              </script>";
    } else {
        echo "<script>
                alert('Error creating account. Please try again.');
                window.history.back();
              </script>";
    }
}
ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZPPSU Online Learning System | Teacher Registration</title>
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
    background: #000;
    overflow: hidden;
    position: relative;
}

/* Crimson blurred background */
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

/* ===== WRAPPER (CENTERING) ===== */
.wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    width: 100%;
    position: relative;
    z-index: 1;
}

/* ===== FORM CONTAINER ===== */
.register-container {
    width: 420px;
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

.register-container:hover {
    transform: scale(1.05);
    box-shadow: 0 0 30px rgba(255, 255, 255, 0.4);
}

/* ===== LOGO ===== */
.logo {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 20px;
    border: 3px solid #fff;
    background-color: #fff;
}

/* ===== TITLE ===== */
h2 {
    color: #ffffff;
    font-size: 1.5em;
    margin-bottom: 30px;
    text-shadow: 1px 1px 4px #000;
}

/* ===== INPUT GROUP ===== */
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

/* ===== BUTTONS ===== */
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

/* ===== FOOTER ===== */
.footer {
    margin-top: 15px;
    font-size: 0.8em;
    color: #ddd;
}
</style>
</head>
<body>
    <div class="wrapper">
        <div class="register-container">
            <img src="logo.jpg" alt="ZPPSU Logo" class="logo">
            <h2>Teacher Registration</h2>

            <form action="" method="POST">
                <div class="input-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required>
                </div>

                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="input-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>

                <div class="input-group">
                    <label for="pin">PIN</label>
                    <input type="password" id="pin" name="pin" required>
                </div>

                <button type="submit" class="btn">Create Account</button>
            </form>

            <form action="teacherLogin.php" method="GET">
                <button type="submit" class="btn btn-secondary">Back to Login</button>
            </form>

            <p class="footer">© 2025 Zamboanga Peninsula Polytechnic State University</p>
        </div>
    </div>
</body>
</html>
