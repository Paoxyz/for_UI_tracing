<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['teacher_name'])) {
    header("Location: teacherLogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: teacherStudents.php");
    exit();
}

// Handle Edit
if (isset($_POST['edit_student'])) {
    $id = intval($_POST['student_id']);
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);

    $stmt = $conn->prepare("UPDATE students SET full_name=?, course=?, section=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $course, $section, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: teacherStudents.php?updated=1");
    exit();
}

// Fetch Students
$result = $conn->query("SELECT * FROM students ORDER BY full_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Manage Students | ZPPSU OLS</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{
  display:flex;
  min-height:100vh;
  color:#fff;
  background:linear-gradient(rgba(128,0,0,0.9),rgba(178,34,34,0.9)),url('trade.jpg') no-repeat center center/cover;
  background-attachment:fixed;
}
.sidebar{
  width:260px;
  background:rgba(0,0,0,0.65);
  padding:25px;
  display:flex;
  flex-direction:column;
  justify-content:space-between;
  backdrop-filter:blur(8px);
  box-shadow:3px 0 12px rgba(0,0,0,0.4);
}
.sidebar h2{text-align:center;margin-bottom:18px;color:#fff;}
.nav-links a{
  display:block;padding:10px 12px;color:#fff;text-decoration:none;
  border-radius:8px;margin:8px 0;transition:0.2s;
}
.nav-links a:hover{background:#fff;color:#800000;transform:translateX(6px);}
.logout-btn{background:#fff;color:#800000;border:none;padding:10px;border-radius:8px;cursor:pointer;font-weight:700;}
.logout-btn:hover{background:#f5f5f5;}
.main{flex:1;padding:36px;overflow:auto;}
.main h1{color:#FFD700;margin-bottom:14px;font-size:1.8rem;}
.card{background:rgba(255,255,255,0.06);border-radius:12px;padding:18px;box-shadow:0 6px 18px rgba(0,0,0,0.3);}
.table-wrap{overflow:auto;}
table{width:100%;border-collapse:collapse;margin-top:12px;}
th,td{padding:12px 14px;border-bottom:1px solid rgba(255,255,255,0.06);text-align:left;}
th{background:rgba(255,255,255,0.12);font-weight:700;}
tr:hover{background:rgba(255,255,255,0.03);}
.action-link{color:#FFD700;text-decoration:none;font-weight:600;margin-right:8px;}
.action-link:hover{color:#ffae00;}
.empty{text-align:center;padding:30px;color:#ddd;font-size:1rem;}
/* Modal */
.modal{
  display:none;position:fixed;z-index:999;left:0;top:0;width:100%;height:100%;
  background:rgba(0,0,0,0.6);align-items:center;justify-content:center;
}
.modal-content{
  background:#fff;color:#333;padding:25px;border-radius:10px;max-width:400px;width:90%;
}
.modal-content h2{color:#800000;margin-bottom:10px;}
.modal-content label{display:block;margin-top:10px;font-weight:600;}
.modal-content input{width:100%;padding:8px;margin-top:4px;border-radius:6px;border:1px solid #aaa;}
.modal-content button{
  margin-top:15px;padding:10px 14px;border:none;border-radius:8px;cursor:pointer;
}
.save-btn{background:#800000;color:#fff;font-weight:bold;}
.cancel-btn{background:#ccc;margin-left:10px;}
.save-btn:hover{background:#a00000;}
.cancel-btn:hover{background:#bbb;}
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
      <a href="teacherStudents.php" style="background:#fff;color:#800000;">👨‍🎓 Manage Students</a>
      <a href="teacherReports.php">📋 Reports</a>
      <a href="teacherAnnouncements.php">📢 Announcements</a>
    </div>
  </div>
  <form action="logout.php" method="POST"><button type="submit" class="logout-btn">Logout</button></form>
</div>

<main class="main">
  <h1>👨‍🎓 Manage Students</h1>

  <div class="card">
    <?php if ($result && $result->num_rows > 0): ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Full Name</th>
              <th>Student ID</th>
              <th>Course</th>
              <th>Section</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= intval($row['id']) ?></td>
              <td><?= htmlspecialchars($row['full_name']) ?></td>
              <td><?= htmlspecialchars($row['student_id'] ?? '') ?></td>
              <td><?= htmlspecialchars($row['course'] ?? '') ?></td>
              <td><?= htmlspecialchars($row['section'] ?? '') ?></td>
              <td>
                <a href="#" class="action-link" onclick="openEditModal(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['full_name'])) ?>', '<?= htmlspecialchars(addslashes($row['course'])) ?>', '<?= htmlspecialchars(addslashes($row['section'])) ?>')">✏️ Edit</a>
                <a href="?delete=<?= intval($row['id']) ?>" class="action-link" onclick="return confirm('Delete this student?')">🗑 Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="empty">No students found.</div>
    <?php endif; ?>
  </div>
</main>

<!-- Edit Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <h2>Edit Student</h2>
    <form method="POST">
      <input type="hidden" name="student_id" id="edit_id">
      <label>Full Name:</label>
      <input type="text" name="full_name" id="edit_name" required>

      <label>Course:</label>
      <input type="text" name="course" id="edit_course">

      <label>Section:</label>
      <input type="text" name="section" id="edit_section">

      <button type="submit" name="edit_student" class="save-btn">Save</button>
      <button type="button" class="cancel-btn" onclick="closeEditModal()">Cancel</button>
    </form>
  </div>
</div>

<script>
function openEditModal(id, name, course, section){
  document.getElementById('editModal').style.display='flex';
  document.getElementById('edit_id').value=id;
  document.getElementById('edit_name').value=name;
  document.getElementById('edit_course').value=course;
  document.getElementById('edit_section').value=section;
}
function closeEditModal(){
  document.getElementById('editModal').style.display='none';
}
window.onclick = function(event){
  let modal = document.getElementById('editModal');
  if(event.target == modal){ modal.style.display='none'; }
}
</script>
</body>
</html>
