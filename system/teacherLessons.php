<?php
session_start();
include 'db_connect.php';

// 1. Security Check
if (!isset($_SESSION['teacher_name'])) {
    header("Location: teacherLogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// We need the teacher_id for the database. 
// If your login script sets $_SESSION['teacher_id'], use that. 
// Otherwise, we default to 1 or you can query it here.
$teacher_id = isset($_SESSION['teacher_id']) ? $_SESSION['teacher_id'] : 1; 

$message = "";

// 2. Handle File Upload
if (isset($_POST['upload'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    // Use 'file_type' to match your DB
    $file_type = mysqli_real_escape_string($conn, $_POST['type']); 
    $description = ""; // Optional description

    // File properties
    $file_name = $_FILES['lesson_file']['name'];
    $file_tmp = $_FILES['lesson_file']['tmp_name'];
    $file_error = $_FILES['lesson_file']['error'];

    // Create uploads folder if it doesn't exist
    if (!file_exists('uploads')) {
        mkdir('uploads', 0777, true);
    }

    if ($file_error === 0) {
        // Generate unique name
        $file_new_name = uniqid('', true) . "_" . $file_name;
        $file_destination = 'uploads/' . $file_new_name;

        if (move_uploaded_file($file_tmp, $file_destination)) {
            
            // --- UPDATED SQL QUERY TO MATCH YOUR TABLE ---
            $sql = "INSERT INTO lessons (teacher_id, title, description, file_path, file_type) 
                    VALUES ('$teacher_id', '$title', '$description', '$file_new_name', '$file_type')";
            
            if (mysqli_query($conn, $sql)) {
                $message = "<div class='alert success'>✅ Upload Successful!</div>";
            } else {
                // Show specific database error if it fails
                $message = "<div class='alert error'>❌ Database Error: " . mysqli_error($conn) . "</div>";
            }
        } else {
            $message = "<div class='alert error'>❌ Failed to move file. Check folder permissions.</div>";
        }
    } else {
        $message = "<div class='alert error'>❌ Error uploading file. Code: $file_error</div>";
    }
}

// 3. Handle Deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Get file_path (not filename) to delete from folder
    $query = "SELECT file_path FROM lessons WHERE id=$id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    
    if ($row) {
        $path = "uploads/" . $row['file_path'];
        if (file_exists($path)) {
            unlink($path);
        }
        mysqli_query($conn, "DELETE FROM lessons WHERE id=$id");
        header("Location: teacherLessons.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Lessons | ZPPSU OLS</title>
<style>
    /* --- REUSING DASHBOARD STYLES --- */
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body {
        height: 100vh;
        background: linear-gradient(rgba(128,0,0,0.85), rgba(178,34,34,0.9)), url('trade.jpg') no-repeat center center/cover;
        display: flex;
        color: #fff;
    }
    .sidebar {
        width: 270px;
        background: rgba(0, 0, 0, 0.65);
        backdrop-filter: blur(12px);
        padding: 25px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 3px 0 10px rgba(0,0,0,0.4);
    }
    .sidebar h2 { text-align: center; color: #fff; margin-bottom: 30px; }
    .nav-links a {
        display: block; padding: 12px; color: #fff; text-decoration: none;
        border-radius: 10px; margin: 8px 0; transition: 0.3s;
    }
    .nav-links a:hover { background: #fff; color: #800000; transform: translateX(6px); }
    .logout-btn {
        background: #fff; color: #800000; border: none; width: 100%; padding: 10px;
        border-radius: 10px; font-weight: bold; cursor: pointer; transition: 0.3s;
    }
    .logout-btn:hover { background: #f5f5f5; transform: translateY(-3px); }
    
    /* --- LESSON PAGE STYLES --- */
    .main { flex: 1; padding: 40px; overflow-y: auto; }
    .header { margin-bottom: 30px; }
    
    .upload-container {
        background: rgba(255,255,255,0.12);
        border: 2px solid rgba(255,255,255,0.25);
        border-radius: 15px;
        padding: 25px;
        backdrop-filter: blur(10px);
        margin-bottom: 30px;
    }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-control {
        width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.5);
        background: rgba(0,0,0,0.3); color: #fff; outline: none;
    }
    .form-control option { background: #800000; } 
    
    .btn-upload {
        background: #fff; color: #800000; padding: 10px 20px; border: none;
        border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s;
    }
    .btn-upload:hover { transform: scale(1.05); background: #f0f0f0; }

    .table-container { background: rgba(0,0,0,0.4); padding: 20px; border-radius: 15px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.2); }
    th { background: rgba(255,255,255,0.1); }
    
    .btn-view { color: #4caf50; text-decoration: none; font-weight: bold; margin-right: 10px; }
    .btn-delete { color: #ff6b6b; text-decoration: none; font-weight: bold; }
    .btn-delete:hover { color: #ff0000; }
    .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
    .success { background: rgba(76, 175, 80, 0.7); }
    .error { background: rgba(244, 67, 54, 0.7); }
</style>
</head>
<body>
    <div class="sidebar">
        <div>
            <h2>👨‍🏫 Teacher Panel</h2>
            <div class="nav-links">
                <a href="teacherDashboard.php">🏠 Dashboard</a>
                <a href="teacherLessons.php" style="background: #fff; color: #800000;">📚 Lessons & Activities</a>
                <a href="teacherQuiz.php">📝 Create Quiz</a>
                <a href="teacherScores.php">📊 Scores</a>
                <a href="teacherStudents.php">👨‍🎓 Manage Students</a>
                <a href="teacherReports.php">📋 Reports</a>
                <a href="teacherAnnouncements.php">📢 Announcements</a>
                <a href="teacherMessage.php">💬 Messages</a>
            </div>
        </div>
        <form action="logout.php" method="POST">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        <div class="header">
            <h1>Manage Lessons & Activities</h1>
            <p>Upload learning materials for your students.</p>
        </div>

        <?php echo $message; ?>

        <!-- UPLOAD FORM -->
        <div class="upload-container">
            <h3>📤 Upload New Material</h3>
            <br>
            <form action="teacherLessons.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Title of Material:</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g., Chapter 1: Introduction" required>
                </div>
                
                <div class="form-group">
                    <label>Type:</label>
                    <select name="type" class="form-control">
                        <option value="Lesson">📖 Lesson (PDF/PPT)</option>
                        <option value="Activity">📝 Activity / Worksheet</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Select File:</label>
                    <input type="file" name="lesson_file" class="form-control" required>
                </div>

                <button type="submit" name="upload" class="btn-upload">Upload File</button>
            </form>
        </div>

        <!-- LIST -->
        <div class="table-container">
            <h3>📂 Current Uploads</h3>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM lessons ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                            
                            // Displaying 'file_type' and 'upload_date'
                            echo "<td>" . htmlspecialchars($row['file_type']) . "</td>";
                            echo "<td>" . date('Y-m-d', strtotime($row['upload_date'])) . "</td>";
                            
                            echo "<td>
                                    <!-- Linking to 'file_path' -->
                                    <a href='uploads/" . $row['file_path'] . "' target='_blank' class='btn-view'>View</a>
                                    <a href='teacherLessons.php?delete=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Delete this?\")'>Delete</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center;'>No lessons uploaded yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>