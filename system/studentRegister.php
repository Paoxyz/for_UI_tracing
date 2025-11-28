<?php
session_start();
include 'db_connect.php';
ob_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $pin = mysqli_real_escape_string($conn, $_POST['pin']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $year_level = mysqli_real_escape_string($conn, $_POST['year_level']);

    // Check if Student ID already exists
    $check_query = "SELECT * FROM students WHERE student_id='$student_id'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>
            alert('Student ID already exists!');
            window.location='studentRegister.php';
        </script>";
        exit();
    }

    // Insert new student with course and year level
    $insert_query = "INSERT INTO students (student_id, full_name, password, pin, course, year_level)
                     VALUES ('$student_id', '$full_name', '$password', '$pin', '$course', '$year_level')";

    if (mysqli_query($conn, $insert_query)) {
        echo "<script>
            alert('Registration Successful! You can now log in.');
            window.location='index.php';
        </script>";
        exit();
    } else {
        echo "<script>
            alert('Registration Failed. Please try again.');
            window.location='studentRegister.php';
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
<title>ZPPSU Online Learning System | Student Registration</title>
<style>
* {margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body {
    height: 100vh; width: 100%;
    background: #000; overflow: hidden; position: relative;
}
body::before {
    content: "";
    position: absolute; inset: 0;
    background: linear-gradient(rgba(128,0,0,0.7), rgba(178,34,34,0.7)), url('trade.jpg') no-repeat center center/cover;
    filter: blur(6px);
    z-index: 0;
}
.wrapper {
    display: flex; justify-content: center; align-items: center;
    height: 100vh; position: relative; z-index: 1;
}
.register-container {
    width: 400px;
    background: rgba(255,255,255,0.08);
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 20px;
    backdrop-filter: blur(20px);
    padding: 45px 35px;
    text-align: center;
    color: #fff;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
    transition: 0.3s;
}
.register-container:hover {
    transform: scale(1.05);
    box-shadow: 0 0 30px rgba(255,255,255,0.4);
}
.logo {
    width: 110px; height: 110px; border-radius: 50%;
    object-fit: cover; margin-bottom: 20px;
    border: 3px solid #fff; background-color: #fff;
}
h2 {
    color: #ffffff; font-size: 1.5em; margin-bottom: 30px;
    text-shadow: 1px 1px 4px #000;
}
.input-group {margin-bottom: 18px; text-align: left;}
.input-group label {
    font-weight: 600; font-size: 0.9em; color: #fff;
}
.input-group input, .input-group select {
    width: 100%; padding: 10px 12px; margin-top: 6px;
    border: none; border-radius: 8px;
    background: rgba(255,255,255,0.2);
    color: #fff; outline: none; transition: 0.3s;
}
.input-group input:focus, .input-group select:focus {
    background: rgba(255,255,255,0.3);
    border: 1px solid #fff;
}
select option { color: #000; }
.btn {
    width: 100%; background: #ffffff; color: #800000;
    font-weight: bold; border: none; padding: 12px;
    border-radius: 10px; cursor: pointer; transition: 0.3s;
    margin-bottom: 15px;
}
.btn:hover {background: #f5f5f5; transform: translateY(-3px);}
.link {
    color: #fff; text-decoration: underline; cursor: pointer;
}
.link:hover {color: #ffb3b3;}
.footer {margin-top: 20px; font-size: 0.8em; color: #ddd;}
</style>
</head>
<body>
<div class="wrapper">
  <div class="register-container">
    <img src="logo.jpg" alt="ZPPSU Logo" class="logo">
    <h2>Student Registration</h2>

    <form action="studentRegister.php" method="POST">
        <div class="input-group">
            <label for="student_id">Student ID Number</label>
            <input type="text" id="student_id" name="student_id" required>
        </div>
        <div class="input-group">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" required>
        </div>
        <div class="input-group">
            <label for="course">Course</label>
            <select id="course" name="course" required>
                <option value="">-- Select Course --</option>
                <option value="BSIT">BSIT - Information Technology</option>
                <option value="BSCpE">BSCpE - Computer Engineering</option>
                <option value="BEEd">BEEd - Elementary Education</option>
                <option value="BSEd">BSEd - Secondary Education</option>
                <option value="BSBA">BSBA - Business Administration</option>
            </select>
        </div>
        <div class="input-group">
            <label for="year_level">Year Level</label>
            <select id="year_level" name="year_level" required>
                <option value="">-- Select Year Level --</option>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
            </select>
        </div>
        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="input-group">
            <label for="pin">PIN</label>
            <input type="password" id="pin" name="pin" required>
        </div>
        <button type="submit" class="btn">Register</button>
    </form>

    <a href="index.php" class="link">Back to Student Login</a>
    <p class="footer">© 2025 Zamboanga Peninsula Polytechnic State University</p>
  </div>
</div>
</body>
</html>
