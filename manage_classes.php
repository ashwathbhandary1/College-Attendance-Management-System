<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php"); exit();
}

$msg = ""; $msg_type = "";

if (isset($_POST['add'])) {
    $class = trim($_POST['class']);
    mysqli_query($conn, "INSERT INTO classes (class_name) VALUES ('$class')");
    $msg = "Class \"$class\" added successfully!"; $msg_type = "success";
}

if (isset($_POST['delete_id'])) {
    $did = (int)$_POST['delete_id'];
    mysqli_query($conn, "DELETE FROM classes WHERE class_id='$did'");
    $msg = "Class deleted."; $msg_type = "error";
}

$classes = mysqli_query($conn, "SELECT c.*, COUNT(s.student_id) AS student_count
    FROM classes c LEFT JOIN student s ON c.class_id=s.class_id
    GROUP BY c.class_id ORDER BY c.class_name");
$total = mysqli_num_rows($classes);
$classes = mysqli_query($conn, "SELECT c.*, COUNT(s.student_id) AS student_count
    FROM classes c LEFT JOIN student s ON c.class_id=s.class_id
    GROUP BY c.class_id ORDER BY c.class_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Classes – GFGC SNR</title>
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
    <a class="nav-item active" href="manage_classes.php"><span class="nav-icon">🏫</span><span>Manage Classes</span></a>
    <a class="nav-item" href="manage_students.php"><span class="nav-icon">🎓</span><span>Manage Students</span></a>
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
    <div class="topbar-title">Manage Classes</div>
    <div class="topbar-right">
      <a href="dashboard.php" class="btn btn-outline btn-sm">← Dashboard</a>
    </div>
  </div>

  <div class="content">
    <div class="page-title">🏫 Manage Classes</div>
    <div class="page-subtitle">Add and manage all classes in the college (<?php echo $total; ?> classes).</div>

    <?php if ($msg): ?>
    <div class="alert alert-<?php echo $msg_type==='success'?'success':'error'; ?>" style="margin-bottom:16px;">
      <?php echo $msg_type==='success'?'✅':'🗑️'; ?> <?php echo htmlspecialchars($msg); ?>
    </div>
    <?php endif; ?>

    
    <div class="card" style="margin-bottom:20px;">
      <div class="card-header"><h3>➕ Add New Class</h3></div>
      <div class="card-body">
        <form method="post" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
          <div class="form-group" style="margin:0;flex:1;min-width:200px;">
            <label class="form-label">Class Name</label>
            <input type="text" name="class" class="form-control" placeholder="e.g. BCA, BBA, B.COM, BA" required>
          </div>
          <button name="add" class="btn btn-success">➕ Add Class</button>
        </form>
      </div>
    </div>

    
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin-bottom:20px;">
      <?php
      $cls_arr = [];
      while($c=mysqli_fetch_assoc($classes)) $cls_arr[]=$c;
      foreach ($cls_arr as $c):
        $sc = (int)$c['student_count'];
        $colors = ['#2563eb','#059669','#7c3aed','#d97706','#dc2626','#0891b2'];
        $color  = $colors[$c['class_id'] % count($colors)];
      ?>
      <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:20px;position:relative;overflow:hidden;transition:var(--transition);box-shadow:var(--shadow-sm);">
        <div style="position:absolute;top:0;left:0;right:0;height:3px;background:<?php echo $color; ?>;"></div>
        <div style="width:44px;height:44px;border-radius:10px;background:<?php echo $color; ?>1a;border:1px solid <?php echo $color; ?>33;display:flex;align-items:center;justify-content:center;font-size:20px;margin-bottom:12px;">🏫</div>
        <div style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:4px;"><?php echo htmlspecialchars($c['class_name']); ?></div>
        <div style="font-size:12.5px;color:var(--text-mid);"><?php echo $sc; ?> student<?php echo $sc!=1?'s':''; ?> enrolled</div>
        <div style="margin-top:14px;display:flex;gap:8px;align-items:center;">
          <span class="badge badge-blue">ID: <?php echo $c['class_id']; ?></span>
          <form method="post" style="margin-left:auto;" onsubmit="return confirm('Delete class <?php echo addslashes($c['class_name']); ?>?');">
            <input type="hidden" name="delete_id" value="<?php echo $c['class_id']; ?>">
            <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
          </form>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    
    <div class="card">
      <div class="card-header"><h3>📋 Classes List</h3></div>
      <div class="card-body">
        <div class="table-wrap">
        <table>
          <thead><tr><th>#</th><th>Class Name</th><th>Students</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($cls_arr as $i => $c): ?>
            <tr>
              <td style="color:var(--text-light);"><?php echo $i+1; ?></td>
              <td style="font-weight:600;"><?php echo htmlspecialchars($c['class_name']); ?></td>
              <td><span class="badge badge-blue"><?php echo $c['student_count']; ?> students</span></td>
              <td>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete class?');">
                  <input type="hidden" name="delete_id" value="<?php echo $c['class_id']; ?>">
                  <button type="submit" class="btn btn-danger btn-sm">🗑️ Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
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
