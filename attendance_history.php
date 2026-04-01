<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION['faculty_id'])) {
    header("Location: ../login.php"); exit;
}
$faculty_name = $_SESSION['faculty_name'] ?? "Faculty";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance History – GFGC SNR</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/theme.css">
</head>
<body>
<div class="layout">

<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="crest">🏛️</div>
    <div class="logo-text"><h1>GFGC Shankarnaraya</h1><p>Faculty Portal</p></div>
  </div>
  <nav class="sidebar-nav">
    <a class="nav-item" href="attendance.php"><span class="nav-icon">✅</span><span>Mark Attendance</span></a>
    <a class="nav-item active" href="attendance_history.php"><span class="nav-icon">📋</span><span>Attendance History</span></a>
    <a class="nav-item" href="attendance_percentage.php"><span class="nav-icon">📊</span><span>Attendance %</span></a>
    <a class="nav-item" href="monthly_report.php"><span class="nav-icon">📅</span><span>Monthly Report</span></a>
    <div class="nav-section-title">Account</div>
    <a class="nav-item" href="change_password.php"><span class="nav-icon">🔒</span><span>Change Password</span></a>
    <a class="nav-item danger" href="../logout.php"><span class="nav-icon">🚪</span><span>Logout</span></a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="avatar"><?php echo strtoupper(substr($faculty_name,0,1)); ?></div>
      <div class="user-info">
        <div class="user-name"><?php echo htmlspecialchars($faculty_name); ?></div>
        <div class="user-role">Faculty</div>
      </div>
    </div>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <div class="topbar-title">Attendance History</div>
    <div class="topbar-right">
      <a href="attendance.php" class="btn btn-outline btn-sm">← Back to Marking</a>
    </div>
  </div>

  <div class="content">
    <div class="page-title">📋 Attendance History</div>
    <div class="page-subtitle">View and review past attendance records by class and date.</div>

    <!-- Filter -->
    <div class="card" style="margin-bottom:20px;">
      <div class="card-header"><h3>🔍 Search Records</h3></div>
      <div class="card-body">
        <form method="post" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
          <div class="form-group" style="margin:0;flex:1;min-width:160px;">
            <label class="form-label">Class</label>
            <select name="class" class="form-control" required>
              <option value="">— Select —</option>
              <?php
              $cls = mysqli_query($conn,"SELECT * FROM classes");
              while($c=mysqli_fetch_assoc($cls)){
                $sel=isset($_POST['class'])&&$_POST['class']==$c['class_name']?'selected':'';
                echo "<option value=\"{$c['class_name']}\" $sel>{$c['class_name']}</option>";
              }
              ?>
            </select>
          </div>
          <div class="form-group" style="margin:0;flex:1;min-width:160px;">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control"
                   value="<?php echo $_POST['date'] ?? date('Y-m-d'); ?>" required>
          </div>
          <button type="submit" name="view" class="btn btn-primary">View Records</button>
        </form>
      </div>
    </div>

    <?php if (isset($_POST['view'])): ?>
    <?php
    $class = $_POST['class'];
    $date  = $_POST['date'];
    $query = mysqli_query($conn,
        "SELECT s.name, s.usn, a.status
         FROM attendance a
         JOIN student s ON a.student_id = s.student_id
         WHERE a.class='$class' AND a.date='$date'
         ORDER BY s.name");
    $rows = [];
    while ($row = mysqli_fetch_assoc($query)) $rows[] = $row;
    $present_c = count(array_filter($rows, fn($r) => $r['status']==='Present'));
    $absent_c  = count($rows) - $present_c;
    ?>

    <?php if (!empty($rows)): ?>
    <!-- Summary row -->
    <div class="stats-grid" style="margin-bottom:16px;">
      <div class="stat-card"><div class="stat-icon blue">👥</div><div class="stat-info"><div class="stat-val"><?php echo count($rows); ?></div><div class="stat-lbl">Total Students</div></div></div>
      <div class="stat-card"><div class="stat-icon green">✅</div><div class="stat-info"><div class="stat-val"><?php echo $present_c; ?></div><div class="stat-lbl">Present</div></div></div>
      <div class="stat-card"><div class="stat-icon red">❌</div><div class="stat-info"><div class="stat-val"><?php echo $absent_c; ?></div><div class="stat-lbl">Absent</div></div></div>
      <div class="stat-card"><div class="stat-icon gold">📊</div><div class="stat-info"><div class="stat-val"><?php echo count($rows)>0?round($present_c/count($rows)*100,1):0; ?>%</div><div class="stat-lbl">Attendance Rate</div></div></div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3>📋 <?php echo htmlspecialchars($class); ?> — <?php echo date('d M Y', strtotime($date)); ?></h3>
        <span class="badge badge-blue"><?php echo count($rows); ?> students</span>
      </div>
      <div class="card-body">
        <div class="table-wrap">
        <table>
          <thead><tr><th>#</th><th>Student Name</th><th>USN</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $i => $row): ?>
            <tr>
              <td style="color:var(--text-light);"><?php echo $i+1; ?></td>
              <td style="font-weight:600;"><?php echo htmlspecialchars($row['name']); ?></td>
              <td style="font-family:monospace;color:var(--text-mid);"><?php echo htmlspecialchars($row['usn']); ?></td>
              <td>
                <span class="badge badge-<?php echo $row['status']==='Present'?'green':'red'; ?>">
                  <?php echo $row['status']==='Present'?'✅':'❌'; ?> <?php echo $row['status']; ?>
                </span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>
    <?php else: ?>
    <div class="card">
      <div class="card-body" style="text-align:center;padding:40px;color:var(--text-light);">
        <div style="font-size:40px;margin-bottom:10px;">📭</div>
        <div style="font-size:15px;font-weight:600;color:var(--text-mid);">No records found</div>
        <div style="font-size:13.5px;margin-top:6px;">No attendance was recorded for <strong><?php echo htmlspecialchars($class); ?></strong> on <?php echo date('d M Y', strtotime($date)); ?>.</div>
      </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>

  </div>
</div>
</div>
</body>
</html>
