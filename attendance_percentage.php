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
<title>Attendance Percentage – GFGC SNR</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/theme.css">
<style>
.pct-bar{height:6px;background:#e2e8f0;border-radius:99px;overflow:hidden;width:90px;display:inline-block;vertical-align:middle;margin-left:8px;}
.pct-fill{height:100%;border-radius:99px;}
</style>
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
    <a class="nav-item" href="attendance_history.php"><span class="nav-icon">📋</span><span>Attendance History</span></a>
    <a class="nav-item active" href="attendance_percentage.php"><span class="nav-icon">📊</span><span>Attendance %</span></a>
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
    <div class="topbar-title">Attendance Percentage</div>
    <div class="topbar-right">
      <a href="attendance.php" class="btn btn-outline btn-sm">← Mark Attendance</a>
    </div>
  </div>

  <div class="content">
    <div class="page-title">📊 Attendance Percentage</div>
    <div class="page-subtitle">View overall attendance percentage for each student in a class.</div>

    <div class="card" style="margin-bottom:20px;">
      <div class="card-header"><h3>🏫 Select Class</h3></div>
      <div class="card-body">
        <form method="post" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
          <div class="form-group" style="margin:0;flex:1;min-width:200px;">
            <label class="form-label">Class</label>
            <select name="class" class="form-control" required>
              <option value="">— Select Class —</option>
              <?php
              $cls = mysqli_query($conn,"SELECT * FROM classes");
              while($c=mysqli_fetch_assoc($cls)){
                $sel=isset($_POST['class'])&&$_POST['class']==$c['class_name']?'selected':'';
                echo "<option value=\"{$c['class_name']}\" $sel>{$c['class_name']}</option>";
              }
              ?>
            </select>
          </div>
          <button type="submit" name="view" class="btn btn-primary">View Percentage</button>
        </form>
      </div>
    </div>

    <?php if (isset($_POST['view'])): ?>
    <?php
    $class = $_POST['class'];
    $query = mysqli_query($conn,
        "SELECT s.name, s.usn,
                COUNT(a.attendance_id) AS total_classes,
                SUM(a.status='Present') AS present_days
         FROM attendance a
         JOIN student s ON a.student_id = s.student_id
         WHERE a.class='$class'
         GROUP BY s.student_id
         ORDER BY s.name");
    $rows = [];
    while ($row = mysqli_fetch_assoc($query)) $rows[] = $row;

    if (!empty($rows)):
      $above75 = count(array_filter($rows, fn($r) => $r['total_classes']>0 && round(($r['present_days']/$r['total_classes'])*100,1)>=75));
      $below75  = count($rows) - $above75;
    ?>

    <div class="stats-grid" style="margin-bottom:16px;">
      <div class="stat-card"><div class="stat-icon blue">👥</div><div class="stat-info"><div class="stat-val"><?php echo count($rows); ?></div><div class="stat-lbl">Total Students</div></div></div>
      <div class="stat-card"><div class="stat-icon green">✅</div><div class="stat-info"><div class="stat-val"><?php echo $above75; ?></div><div class="stat-lbl">≥75% Attendance</div></div></div>
      <div class="stat-card"><div class="stat-icon red">⚠️</div><div class="stat-info"><div class="stat-val"><?php echo $below75; ?></div><div class="stat-lbl">Below 75%</div></div></div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3>📊 <?php echo htmlspecialchars($class); ?> — Attendance Overview</h3>
        <a href="monthly_report.php" class="btn btn-outline btn-sm">Monthly Report →</a>
      </div>
      <div class="card-body">
        <div class="table-wrap">
        <table>
          <thead>
            <tr><th>#</th><th>Student Name</th><th>USN</th><th>Total</th><th>Present</th><th>Absent</th><th>Percentage</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $i => $row):
              $t   = (int)$row['total_classes'];
              $p   = (int)$row['present_days'];
              $ab  = $t - $p;
              $pct = $t > 0 ? round(($p/$t)*100, 1) : 0;
              $cls = $pct >= 75 ? 'green' : ($pct >= 50 ? 'orange' : 'red');
              $clr = $pct >= 75 ? '#10b981' : ($pct >= 50 ? '#f59e0b' : '#ef4444');
            ?>
            <tr>
              <td style="color:var(--text-light);"><?php echo $i+1; ?></td>
              <td style="font-weight:600;"><?php echo htmlspecialchars($row['name']); ?></td>
              <td style="font-family:monospace;color:var(--text-mid);"><?php echo htmlspecialchars($row['usn']); ?></td>
              <td><?php echo $t; ?></td>
              <td><span style="color:var(--green);font-weight:600;"><?php echo $p; ?></span></td>
              <td><span style="color:var(--red);font-weight:600;"><?php echo $ab; ?></span></td>
              <td>
                <span style="font-weight:700;color:<?php echo $clr; ?>;"><?php echo $pct; ?>%</span>
                <div class="pct-bar"><div class="pct-fill" style="width:<?php echo $pct; ?>%;background:<?php echo $clr; ?>;"></div></div>
              </td>
              <td><span class="badge badge-<?php echo $cls; ?>"><?php echo $pct>=75?'✅ Good':($pct>=50?'⚠️ Average':'❌ Low'); ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>

    <?php else: ?>
    <div class="card">
      <div class="card-body" style="text-align:center;padding:40px;">
        <div style="font-size:40px;margin-bottom:10px;">📭</div>
        <div style="font-size:15px;font-weight:600;color:var(--text-mid);">No data found for class "<?php echo htmlspecialchars($class); ?>".</div>
      </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>

  </div>
</div>
</div>
</body>
</html>
