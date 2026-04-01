<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php"); exit();
}

$msg = ""; $msg_type = "";

if (isset($_POST['add'])) {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    mysqli_query($conn, "INSERT INTO faculty (name, email, password) VALUES ('$name','$email','$password')");
    $msg = "Faculty member added successfully!"; $msg_type = "success";
}

if (isset($_POST['delete_id'])) {
    $did = (int)$_POST['delete_id'];
    mysqli_query($conn, "DELETE FROM faculty WHERE faculty_id='$did'");
    $msg = "Faculty member deleted."; $msg_type = "error";
}

$faculty = mysqli_query($conn, "SELECT * FROM faculty ORDER BY name");
$total   = mysqli_num_rows($faculty);
$faculty = mysqli_query($conn, "SELECT * FROM faculty ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Faculty – GFGC SNR</title>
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
    <a class="nav-item" href="manage_students.php"><span class="nav-icon">🎓</span><span>Manage Students</span></a>
    <a class="nav-item active" href="manage_faculty.php"><span class="nav-icon">👨‍🏫</span><span>Manage Faculty</span></a>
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
    <div class="topbar-title">Manage Faculty</div>
    <div class="topbar-right">
      <a href="dashboard.php" class="btn btn-outline btn-sm">← Dashboard</a>
    </div>
  </div>

  <div class="content">
    <div class="page-title">👨‍🏫 Manage Faculty</div>
    <div class="page-subtitle">Add new faculty members and manage existing accounts (<?php echo $total; ?> total).</div>

    <?php if ($msg): ?>
    <div class="alert alert-<?php echo $msg_type==='success'?'success':'error'; ?>" style="margin-bottom:16px;">
      <?php echo $msg_type==='success'?'✅':'🗑️'; ?> <?php echo htmlspecialchars($msg); ?>
    </div>
    <?php endif; ?>

    
    <div class="card" style="margin-bottom:20px;">
      <div class="card-header"><h3>➕ Add New Faculty</h3></div>
      <div class="card-body">
        <form method="post">
          <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;margin-bottom:14px;">
            <div class="form-group" style="margin:0;">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" placeholder="Faculty Name" required>
            </div>
            <div class="form-group" style="margin:0;">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="faculty@college.edu" required>
            </div>
            <div class="form-group" style="margin:0;">
              <label class="form-label">Password</label>
              <input type="text" name="password" class="form-control" placeholder="Initial password" required>
            </div>
          </div>
          <button name="add" class="btn btn-success">➕ Add Faculty</button>
        </form>
      </div>
    </div>

    
    <div class="card">
      <div class="card-header">
        <h3>📋 Faculty List</h3>
        <span class="badge badge-green"><?php echo $total; ?> members</span>
      </div>
      <div class="card-body">
        <div class="table-wrap">
        <table>
          <thead>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Action</th></tr>
          </thead>
          <tbody>
            <?php $i=1; while($row=mysqli_fetch_assoc($faculty)): ?>
            <tr>
              <td style="color:var(--text-light);"><?php echo $i++; ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:10px;">
                  <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--green),#34d399);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0;">
                    <?php echo strtoupper(substr($row['name'],0,1)); ?>
                  </div>
                  <div>
                    <div style="font-weight:600;font-size:14px;"><?php echo htmlspecialchars($row['name']); ?></div>
                    <div style="font-size:12px;color:var(--text-light);">Faculty ID: <?php echo $row['faculty_id']; ?></div>
                  </div>
                </div>
              </td>
              <td style="color:var(--text-mid);">📧 <?php echo htmlspecialchars($row['email']); ?></td>
              <td>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete faculty '+<?php echo json_encode($row['name']); ?>+'?');">
                  <input type="hidden" name="delete_id" value="<?php echo $row['faculty_id']; ?>">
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
