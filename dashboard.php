<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php"); exit;
}

$student_id   = $_SESSION['student_id'];
$name         = $_SESSION['student_name'] ?? "Student";
$usn          = $_SESSION['student_usn']  ?? "";


$sql_overall = "SELECT 
    COUNT(*) AS total,
    SUM(status='Present') AS present,
    SUM(status='Absent')  AS absent
FROM attendance WHERE student_id='$student_id'";
$r = mysqli_fetch_assoc(mysqli_query($conn, $sql_overall));
$total   = (int)($r['total']   ?? 0);
$present = (int)($r['present'] ?? 0);
$absent  = (int)($r['absent']  ?? 0);
$pct     = $total > 0 ? round(($present / $total) * 100, 1) : 0;


$month_labels = [];
$month_pcts   = [];
for ($i = 5; $i >= 0; $i--) {
    $ts    = strtotime("-$i months");
    $ym    = date('Y-m', $ts);
    $label = date('M', $ts);

    $mr = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) AS t, SUM(status='Present') AS p
         FROM attendance
         WHERE student_id='$student_id' AND DATE_FORMAT(date,'%Y-%m')='$ym'"
    ));
    $t = (int)($mr['t'] ?? 0);
    $p = (int)($mr['p'] ?? 0);
    $month_labels[] = $label;
    $month_pcts[]   = $t > 0 ? round(($p / $t) * 100, 1) : 0;
}


$recent = [];
$r7 = mysqli_query($conn,
    "SELECT date, status FROM attendance
     WHERE student_id='$student_id'
     ORDER BY date DESC LIMIT 7");
while ($row = mysqli_fetch_assoc($r7)) $recent[] = $row;


if ($pct >= 75)      { $status_lbl="Good Standing";     $pct_class="green"; }
elseif ($pct >= 50)  { $status_lbl="Needs Improvement"; $pct_class="orange"; }
else                 { $status_lbl="Attendance Shortage";$pct_class="red"; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard – GFGC SNR</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/theme.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>

.donut-wrap { position:relative; width:160px; height:160px; margin:0 auto 16px; }
.donut-center { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; pointer-events:none; }
.donut-pct { font-size:32px; font-weight:800; color:var(--navy); line-height:1; }
.donut-lbl { font-size:12px; color:var(--text-mid); margin-top:2px; }


.day-strip { display:flex; gap:8px; flex-wrap:wrap; }
.day-chip {
  display:flex; flex-direction:column; align-items:center; gap:3px;
  padding:8px 10px; border-radius:10px; font-size:11px; font-weight:600;
  min-width:52px;
}
.day-chip.present { background:rgba(5,150,105,.1); color:var(--green); border:1px solid rgba(5,150,105,.2); }
.day-chip.absent  { background:rgba(220,38,38,.1);  color:var(--red);   border:1px solid rgba(220,38,38,.2); }
.day-chip .dc-dot { width:8px; height:8px; border-radius:50%; }
.day-chip.present .dc-dot { background:var(--green); }
.day-chip.absent  .dc-dot { background:var(--red); }


.big-progress { margin:10px 0; }
.big-progress .bp-track { height:14px; background:#e2e8f0; border-radius:99px; overflow:hidden; }
.big-progress .bp-fill  { height:100%; border-radius:99px; transition:width .8s ease; }
.bp-green  { background:linear-gradient(90deg,#10b981,#34d399); }
.bp-orange { background:linear-gradient(90deg,#f59e0b,#fbbf24); }
.bp-red    { background:linear-gradient(90deg,#ef4444,#f87171); }
</style>
</head>
<body>



<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="crest">🏛️</div>
    <div class="logo-text">
      <h1>GFGC Shankarnaraya</h1>
      <p>Student Portal</p>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-title">Menu</div>
    <a class="nav-item active" href="dashboard.php">
      <span class="nav-icon">📊</span><span>Dashboard</span>
    </a>
    <a class="nav-item" href="monthly_report.php">
      <span class="nav-icon">📅</span><span>Monthly Report</span>
    </a>
    <a class="nav-item" href="change_password.php">
      <span class="nav-icon">🔒</span><span>Change Password</span>
    </a>
    <div class="nav-section-title">Account</div>
    <a class="nav-item danger" href="../logout.php">
      <span class="nav-icon">🚪</span><span>Logout</span>
    </a>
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
    <div class="topbar-title">Student Dashboard</div>
    <div class="topbar-right">
      <div class="topbar-date">📅 <?php echo date('D, d M Y'); ?></div>
      <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>

  <div class="content">
    <div class="page-title">Welcome back, <?php echo htmlspecialchars(explode(' ',$name)[0]); ?>! 👋</div>
    <div class="page-subtitle">USN: <strong><?php echo htmlspecialchars($usn); ?></strong> · Here's your attendance overview</div>

    
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon blue">📚</div>
        <div class="stat-info">
          <div class="stat-val"><?php echo $total; ?></div>
          <div class="stat-lbl">Total Classes</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div class="stat-info">
          <div class="stat-val"><?php echo $present; ?></div>
          <div class="stat-lbl">Classes Present</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon red">❌</div>
        <div class="stat-info">
          <div class="stat-val"><?php echo $absent; ?></div>
          <div class="stat-lbl">Classes Absent</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon <?php echo $pct_class; ?>">📈</div>
        <div class="stat-info">
          <div class="stat-val"><?php echo $pct; ?>%</div>
          <div class="stat-lbl"><?php echo $status_lbl; ?></div>
        </div>
      </div>
    </div>

    
    <div class="grid-2" style="margin-bottom:20px;">

      
      <div class="card">
        <div class="card-header"><h3>📊 Attendance Overview</h3></div>
        <div class="card-body" style="text-align:center;">
          <div class="donut-wrap">
            <canvas id="donutChart"></canvas>
            <div class="donut-center">
              <div class="donut-pct"><?php echo $pct; ?>%</div>
              <div class="donut-lbl">Attendance</div>
            </div>
          </div>
          <div class="big-progress">
            <div style="display:flex;justify-content:space-between;font-size:12.5px;color:var(--text-mid);margin-bottom:6px;">
              <span>Present: <?php echo $present; ?></span>
              <span>Absent: <?php echo $absent; ?></span>
            </div>
            <div class="bp-track"><div class="bp-fill bp-<?php echo $pct_class; ?>" style="width:<?php echo $pct; ?>%"></div></div>
          </div>
          <div style="margin-top:14px;">
            <span class="badge badge-<?php echo $pct >= 75 ? 'green' : ($pct >= 50 ? 'orange' : 'red'); ?>" style="font-size:13px;padding:5px 14px;">
              <?php echo $status_lbl; ?>
            </span>
          </div>
          <?php if ($pct < 75): ?>
          <div style="margin-top:12px;font-size:12.5px;color:var(--text-mid);">
            ⚠️ Minimum 75% required. You need <?php echo max(0, ceil(0.75 * $total) - $present); ?> more classes.
          </div>
          <?php endif; ?>
        </div>
      </div>

      
      <div class="card">
        <div class="card-header"><h3>📋 Recent Attendance</h3></div>
        <div class="card-body">
          <?php if (empty($recent)): ?>
            <p style="color:var(--text-light);font-size:13.5px;">No recent records found.</p>
          <?php else: ?>
          <div class="day-strip">
            <?php foreach ($recent as $rec): ?>
            <div class="day-chip <?php echo strtolower($rec['status']); ?>">
              <div class="dc-dot"></div>
              <?php echo date('d', strtotime($rec['date'])); ?><br>
              <?php echo date('M', strtotime($rec['date'])); ?>
            </div>
            <?php endforeach; ?>
          </div>
          <div style="margin-top:20px;">
            <table>
              <thead><tr><th>Date</th><th>Status</th></tr></thead>
              <tbody>
                <?php foreach (array_slice($recent,0,5) as $rec): ?>
                <tr>
                  <td><?php echo date('d M Y', strtotime($rec['date'])); ?></td>
                  <td>
                    <span class="badge badge-<?php echo $rec['status']==='Present'?'green':'red'; ?>">
                      <?php echo $rec['status'] === 'Present' ? '✅' : '❌'; ?> <?php echo $rec['status']; ?>
                    </span>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php endif; ?>
        </div>
      </div>

    </div>

  
    <div class="card" style="margin-bottom:20px;">
      <div class="card-header">
        <h3>📅 Last 6 Months Attendance Trend</h3>
        <a href="monthly_report.php" class="btn btn-outline btn-sm">Full Report →</a>
      </div>
      <div class="card-body">
        <canvas id="barChart" style="max-height:260px;"></canvas>
      </div>
    </div>

    
    <div class="card">
      <div class="card-header"><h3>⚡ Quick Actions</h3></div>
      <div class="card-body" style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="monthly_report.php" class="btn btn-primary">📅 Monthly Report</a>
        <a href="change_password.php" class="btn btn-warning">🔒 Change Password</a>
        <a href="../logout.php" class="btn btn-danger">🚪 Logout</a>
      </div>
    </div>

  </div>
</div>
</div>

<script>

new Chart(document.getElementById('donutChart'), {
  type: 'doughnut',
  data: {
    labels: ['Present', 'Absent'],
    datasets:[{ data:[<?php echo $present; ?>,<?php echo $absent; ?>],
      backgroundColor:['#10b981','#ef4444'],
      borderColor:['#fff','#fff'], borderWidth:3
    }]
  },
  options: {
    cutout:'72%', responsive:true, maintainAspectRatio:true,
    plugins:{ legend:{ display:false }, tooltip:{ callbacks:{ label:function(c){ return c.label+': '+c.raw+' classes'; } } } }
  }
});


var months = <?php echo json_encode($month_labels); ?>;
var pcts   = <?php echo json_encode($month_pcts); ?>;
new Chart(document.getElementById('barChart'), {
  type: 'bar',
  data: {
    labels: months,
    datasets:[{
      label:'Attendance %',
      data: pcts,
      backgroundColor: pcts.map(function(v){ return v>=75?'rgba(16,185,129,.75)':v>=50?'rgba(245,158,11,.75)':'rgba(239,68,68,.75)'; }),
      borderRadius: 8, borderSkipped: false
    }]
  },
  options: {
    responsive:true, maintainAspectRatio:true,
    plugins:{ legend:{display:false}, tooltip:{ callbacks:{ label:function(c){ return c.raw+'% attendance'; } } } },
    scales:{
      y:{ min:0, max:100, grid:{color:'rgba(0,0,0,.05)'}, ticks:{callback:function(v){return v+'%';}, font:{size:12}} },
      x:{ grid:{display:false}, ticks:{font:{size:12}} }
    }
  }
});
</script>
</body>
</html>
