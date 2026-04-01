<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php"); exit();
}

$msg = ""; $msg_type = "";

if (isset($_POST['add'])) {
    $name          = $_POST['name'];
    $usn           = $_POST['usn'];
    $password      = $_POST['password'];
    $class_id      = $_POST['class_id'];
    $parent_mobile = $_POST['parent_mobile'];
    mysqli_query($conn,
        "INSERT INTO student (name, usn, password, class_id, parent_mobile)
         VALUES ('$name','$usn','$password','$class_id','$parent_mobile')");
    $msg = "Student added successfully!"; $msg_type = "success";
}

if (isset($_POST['delete_id'])) {
    $did = (int)$_POST['delete_id'];
    mysqli_query($conn, "DELETE FROM student WHERE student_id='$did'");
    $msg = "Student deleted."; $msg_type = "error";
}

$students = mysqli_query($conn,
    "SELECT s.*, c.class_name FROM student s LEFT JOIN classes c ON s.class_id=c.class_id ORDER BY s.name");
$classes  = mysqli_query($conn, "SELECT * FROM classes");
$total    = mysqli_num_rows($students);
$students = mysqli_query($conn,
    "SELECT s.*, c.class_name FROM student s LEFT JOIN classes c ON s.class_id=c.class_id ORDER BY s.name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Students – GFGC SNR</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/theme.css">
</head>
<body>
<div class="layout">

<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="crest">🏛️</div>
    <div class="logo-text"><h1>GFGC Shankarnaraya</h1><p>Admin Panel</p></div>
  </div>
  <nav class="sidebar-nav">
    <a class="nav-item" href="dashboard.php"><span class="nav-icon">🏠</span><span>Dashboard</span></a>
    <a class="nav-item" href="manage_classes.php"><span class="nav-icon">🏫</span><span>Manage Classes</span></a>
    <a class="nav-item active" href="manage_students.php"><span class="nav-icon">🎓</span><span>Manage Students</span></a>
    <a class="nav-item" href="manage_faculty.php"><span class="nav-icon">👨‍🏫</span><span>Manage Faculty</span></a>
    <div class="nav-section-title">Account</div>
    <a class="nav-item" href="change_password.php"><span class="nav-icon">🔒</span><span>Change Password</span></a>
    <a class="nav-item danger" href="../logout.php"><span class="nav-icon">🚪</span><span>Logout</span></a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="avatar">A</div>
      <div class="user-info">
        <div class="user-name"><?php echo htmlspecialchars($_SESSION['admin']); ?></div>
        <div class="user-role">Administrator</div>
      </div>
    </div>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <div class="topbar-title">Manage Students</div>
    <div class="topbar-right">
      <a href="dashboard.php" class="btn btn-outline btn-sm">← Dashboard</a>
    </div>
  </div>

  <div class="content">
    <div class="page-title">🎓 Manage Students</div>
    <div class="page-subtitle">Add new students and view all enrolled students (<?php echo $total; ?> total).</div>

    <?php if ($msg): ?>
    <div class="alert alert-<?php echo $msg_type==='success'?'success':'error'; ?>" style="margin-bottom:16px;">
      <?php echo $msg_type==='success'?'✅':'🗑️'; ?> <?php echo htmlspecialchars($msg); ?>
    </div>
    <?php endif; ?>

    
    <div class="card" style="margin-bottom:20px;">
      <div class="card-header"><h3>➕ Add New Student</h3></div>
      <div class="card-body">
        <form method="post">
          <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:14px;margin-bottom:14px;">
            <div class="form-group" style="margin:0;">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" placeholder="Student Name" required>
            </div>
            <div class="form-group" style="margin:0;">
              <label class="form-label">USN</label>
              <input type="text" name="usn" class="form-control" placeholder="22CS001" required>
            </div>
            <div class="form-group" style="margin:0;">
              <label class="form-label">Password</label>
              <input type="text" name="password" class="form-control" placeholder="Initial password" required>
            </div>
            <div class="form-group" style="margin:0;">
              <label class="form-label">Parent Mobile</label>
              <input type="text" name="parent_mobile" class="form-control" placeholder="9876543210" required>
            </div>
            <div class="form-group" style="margin:0;">
              <label class="form-label">Class</label>
              <select name="class_id" class="form-control" required>
                <option value="">— Select —</option>
                <?php
                while ($c = mysqli_fetch_assoc($classes)) {
                    echo "<option value=\"{$c['class_id']}\">{$c['class_name']}</option>";
                }
                ?>
              </select>
            </div>
          </div>
          <button name="add" class="btn btn-success">➕ Add Student</button>
        </form>
      </div>
    </div>

    
    <div class="card">
      <div class="card-header">
        <h3>📋 Student List</h3>
        <span class="badge badge-blue"><?php echo $total; ?> students</span>
      </div>
      <div class="card-body">
        <div class="table-wrap">
        <table>
          <thead>
            <tr><th>#</th><th>Name</th><th>USN</th><th>Class</th><th>Parent Mobile</th><th>Action</th></tr>
          </thead>
          <tbody>
            <?php $i=1; while($row=mysqli_fetch_assoc($students)): ?>
            <tr>
              <td style="color:var(--text-light);"><?php echo $i++; ?></td>
              <td style="font-weight:600;">
                <div style="display:flex;align-items:center;gap:8px;">
                  <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--purple));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:12px;flex-shrink:0;">
                    <?php echo strtoupper(substr($row['name'],0,1)); ?>
                  </div>
                  <?php echo htmlspecialchars($row['name']); ?>
                </div>
              </td>
              <td style="font-family:monospace;color:var(--text-mid);"><?php echo htmlspecialchars($row['usn']); ?></td>
              <td><span class="badge badge-blue"><?php echo htmlspecialchars($row['class_name'] ?? 'N/A'); ?></span></td>
              <td><?php echo htmlspecialchars($row['parent_mobile']); ?></td>
              <td>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete student '+<?php echo json_encode($row['name']); ?>+'?');">
                  <input type="hidden" name="delete_id" value="<?php echo $row['student_id']; ?>">
                  <button type="submit" class="btn btn-danger btn-sm">🗑️ Delete</button>
                </form>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>

  </div>
</div>
</div>
</body>
</html>
