<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['student_name'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lessons & Activities | ZPPSU OLS</title>
<style>
/* ===== RESET & FONTS ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* ===== BACKGROUND (Matches Dashboard) ===== */
body {
    height: 100vh;
    width: 100%;
    display: flex;
    background: linear-gradient(135deg, rgba(128,0,0,0.9), rgba(178,34,34,0.9)),
                url('trade.jpg') no-repeat center center/cover;
    background-attachment: fixed;
    color: #fff;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 270px;
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(12px);
    border-right: 2px solid rgba(255, 255, 255, 0.1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 25px;
    box-shadow: 3px 0 10px rgba(0, 0, 0, 0.5);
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

/* Active Link Style (Highlight this page) */
.nav-links a.active {
    background: #fff;
    color: #800000;
    font-weight: 700;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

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
.logout-btn:hover { background: #f5f5f5; transform: translateY(-3px); }

/* ===== MAIN CONTENT ===== */
.main {
    flex: 1;
    padding: 40px 50px;
    overflow-y: auto;
    position: relative;
}

.header { margin-bottom: 30px; }
.header h1 { font-size: 1.8em; text-shadow: 1px 1px 10px rgba(255,255,255,0.2); }
.header p { font-size: 0.9em; color: #ddd; }

/* ===== TABLE STYLES ===== */
.table-container {
    background: rgba(255,255,255,0.1);
    border: 2px solid rgba(255,255,255,0.15);
    border-radius: 15px;
    padding: 25px;
    backdrop-filter: blur(15px);
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
}

table { width: 100%; border-collapse: collapse; color: #fff; }
thead { background: rgba(255, 255, 255, 0.15); border-bottom: 2px solid rgba(255, 255, 255, 0.2); }
th, td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
tr:hover { background: rgba(255, 255, 255, 0.08); }

/* Buttons & Badges */
.badge { padding: 5px 10px; border-radius: 15px; font-size: 0.8em; font-weight: bold; }
.badge-Lesson { background: #2196F3; color: white; }
.badge-Activity { background: #FF9800; color: white; }

.btn-download {
    background: #4CAF50;
    color: white;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 0.9em;
    transition: 0.3s;
    display: inline-block;
}
.btn-download:hover { background: #45a049; transform: scale(1.05); }

</style>
</head>
<body>
    <div class="sidebar">
        <div>
            <h2>🎓 Student Panel</h2>
            <div class="nav-links">
                <a href="studentDashboard.php">🏠 Dashboard</a>
                
                <a href="studentLessons.php" class="active">📚 Lessons & Activities</a>
                
                <a href="studentCourses.php">📘 My Courses</a>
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
            <h1>📚 Lessons & Activities</h1>
            <p>View and download materials uploaded by your teacher.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Date Posted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // GET DATA FROM DATABASE
                    $sql = "SELECT * FROM lessons ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            // CORRECTED: Using 'file_type' instead of 'type'
                            $badgeClass = ($row['file_type'] == 'Lesson') ? 'badge-Lesson' : 'badge-Activity';
                            
                            echo "<tr>";
                            echo "<td><strong>" . htmlspecialchars($row['title']) . "</strong></td>";
                            
                            // CORRECTED: Using 'file_type'
                            echo "<td><span class='badge $badgeClass'>" . htmlspecialchars($row['file_type']) . "</span></td>";
                            
                            // CORRECTED: Using 'upload_date' instead of 'uploaded_at'
                            echo "<td>" . date('M d, Y', strtotime($row['upload_date'])) . "</td>";
                            
                            echo "<td>
                                    <!-- CORRECTED: Using 'file_path' instead of 'filename' -->
                                    <a href='uploads/" . $row['file_path'] . "' class='btn-download' download>
                                        ⬇ Download
                                    </a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center; padding:30px; color:#ddd;'>No lessons found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>