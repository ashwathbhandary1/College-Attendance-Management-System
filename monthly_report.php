<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php"); exit;
}

$student_id = $_SESSION['student_id'];
$name       = $_SESSION['student_name'] ?? "Student";
$total = $present = $absent = $percentage = 0;
$has_data = false;

if (isset($_GET['month'])) {
    $month = $_GET['month'];
    $start = $month . "-01";
    $end   = date("Y-m-t", strtotime($start));
    $result = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) AS total, SUM(status='Present') AS present, SUM(status='Absent') AS absent
         FROM attendance WHERE student_id='$student_id' AND date BETWEEN '$start' AND '$end'"));
    $total   = (int)$result['total'];
    $present = (int)$result['present'];
    $absent  = (int)$result['absent'];
    $percentage = $total > 0 ? round(($present / $total) * 100, 1) : 0;
    $has_data = $total > 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Monthly Report – GFGC SNR</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/theme.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="layout">
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="crest">🏛️</div>
    <div class="logo-text"><h1>GFGC Shankarnaraya</h1><p>Student Portal</p></div>
  </div>
  <nav class="sidebar-nav">
    <a class="nav-item" href="dashboard.php"><span class="nav-icon">📊</span><span>Dashboard</span></a>
    <a class="nav-item active" href="monthly_report.php"><span class="nav-icon">📅</span><span>Monthly Report</span></a>
    <a class="nav-item" href="change_password.php"><span class="nav-icon">🔒</span><span>Change Password</span></a>
    <a class="nav-item danger" href="../logout.php"><span class="nav-icon">🚪</span><span>Logout</span></a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="avatar"><?php echo strtoupper(substr($name,0,1)); ?></div>
      <div class="user-info">
        <div class="user-name"><?php echo htmlspecialchars($name); ?></div>
        <div class="user-role">Student</div>
      </div>
    </div>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <div class="topbar-title">Monthly Report</div>
    <div class="topbar-right">
      <a href="dashboard.php" class="btn btn-outline btn-sm">← Back</a>
    </div>
  </div>

  <div class="content">
    <div class="page-title">📅 Monthly Attendance Report</div>
    <div class="page-subtitle">Select a month to view your detailed attendance summary.</div>

    <!-- Filter -->
    <div class="card" style="margin-bottom:20px;">
      <div class="card-body">
        <form method="GET" style="display:flex;align-items:flex-end;gap:14px;flex-wrap:wrap;">
          <div class="form-group" style="margin:0;flex:1;min-width:200px;">
            <label class="form-label">Select Month</label>
            <input type="month" name="month" class="form-control"
                   value="<?php echo $_GET['month'] ?? date('Y-m'); ?>" required>
          </div>
          <button type="submit" class="btn btn-primary">📊 Generate Report</button>
        </form>
      </div>
    </div>

    <?php if ($has_data): ?>
    <?php
      $pct_class = $percentage >= 75 ? 'green' : ($percentage >= 50 ? 'orange' : 'red');
      $status    = $percentage >= 75 ? 'Good Standing' : ($percentage >= 50 ? 'Needs Improvement' : 'Attendance Shortage');
    ?>

    
    <div class="stats-grid" style="margin-bottom:20px;">
      <div class="stat-card"><div class="stat-icon blue">📚</div><div class="stat-info"><div class="stat-val"><?php echo $total; ?></div><div class="stat-lbl">Total Classes</div></div></div>
      <div class="stat-card"><div class="stat-icon green">✅</div><div class="stat-info"><div class="stat-val"><?php echo $present; ?></div><div class="stat-lbl">Present</div></div></div>
      <div class="stat-card"><div class="stat-icon red">❌</div><div class="stat-info"><div class="stat-val"><?php echo $absent; ?></div><div class="stat-lbl">Absent</div></div></div>
      <div class="stat-card"><div class="stat-icon <?php echo $pct_class; ?>">📈</div><div class="stat-info"><div class="stat-val"><?php echo $percentage; ?>%</div><div class="stat-lbl"><?php echo $status; ?></div></div></div>
    </div>

    
    <div class="grid-2">
      <div class="card">
        <div class="card-header"><h3>Attendance Breakdown</h3></div>
        <div class="card-body" style="display:flex;flex-direction:column;align-items:center;gap:16px;">
          <canvas id="pieChart" style="max-width:220px;max-height:220px;"></canvas>
          <div>
            <div style="display:flex;gap:16px;font-size:13px;">
              <span style="display:flex;align-items:center;gap:6px;"><span style="width:12px;height:12px;border-radius:3px;background:#10b981;display:inline-block;"></span>Present: <?php echo $present; ?></span>
              <span style="display:flex;align-items:center;gap:6px;"><span style="width:12px;height:12px;border-radius:3px;background:#ef4444;display:inline-block;"></span>Absent: <?php echo $absent; ?></span>
            </div>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><h3>Summary</h3></div>
        <div class="card-body">
          <div style="margin-bottom:20px;">
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:14px;font-weight:600;">
              <span>Attendance Rate</span>
              <span><?php echo $percentage; ?>%</span>
            </div>
            <div class="progress-bar-wrap">
              <div class="progress-bar-fill progress-<?php echo $pct_class; ?>" style="width:<?php echo $percentage; ?>%"></div>
            </div>
          </div>
          <div style="display:flex;flex-direction:column;gap:10px;font-size:13.5px;">
            <div style="display:flex;justify-content:space-between;padding:10px 14px;background:var(--surface2);border-radius:8px;">
              <span style="color:var(--text-mid);">Month</span>
              <strong><?php echo date('F Y', strtotime($_GET['month'].'-01')); ?></strong>
            </div>
            <div style="display:flex;justify-content:space-between;padding:10px 14px;background:var(--surface2);border-radius:8px;">
              <span style="color:var(--text-mid);">Status</span>
              <span class="badge badge-<?php echo $pct_class; ?>"><?php echo $status; ?></span>
            </div>
            <?php if ($percentage < 75): ?>
            <div style="padding:10px 14px;background:rgba(220,38,38,.06);border:1px solid rgba(220,38,38,.15);border-radius:8px;font-size:12.5px;color:#991b1b;">
              ⚠️ You need <?php echo max(0, ceil(0.75*$total)-$present); ?> more class(es) to reach 75%.
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <script>
    new Chart(document.getElementById('pieChart'),{
      type:'doughnut',
      data:{labels:['Present','Absent'],datasets:[{data:[<?php echo $present; ?>,<?php echo $absent; ?>],backgroundColor:['#10b981','#ef4444'],borderColor:['#fff','#fff'],borderWidth:3}]},
      options:{cutout:'65%',responsive:true,plugins:{legend:{display:false}}}
    });
    </script>

    <?php elseif (isset($_GET['month'])): ?>
    <div class="card">
      <div class="card-body" style="text-align:center;padding:40px;color:var(--text-light);">
        <div style="font-size:48px;margin-bottom:12px;">📭</div>
        <div style="font-size:16px;font-weight:600;color:var(--text-mid);">No attendance data found</div>
        <div style="font-size:13.5px;margin-top:6px;">No records found for <?php echo date('F Y', strtotime($_GET['month'].'-01')); ?>.</div>
      </div>
    </div>
    <?php endif; ?>

  </div>
</div>
</div>
</body>
</html>
