<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION['faculty_id'])) {
    header("Location: ../login.php"); exit;
}

$faculty_name = $_SESSION['faculty_name'] ?? "Faculty";
$classes = mysqli_query($conn, "SELECT * FROM classes");

// Today's stats
$today = date('Y-m-d');
$today_count = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS c FROM attendance WHERE date='$today'"))['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Mark Attendance – GFGC SNR</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/theme.css">
<style>
.radio-group{display:flex;gap:6px;}
.radio-btn input{display:none;}
.radio-btn label{
  padding:5px 14px;border-radius:99px;cursor:pointer;font-size:12.5px;font-weight:600;
  border:1.5px solid var(--border);color:var(--text-mid);transition:var(--transition);
  display:block;
}
.radio-btn input[value="Present"]:checked+label{background:rgba(5,150,105,.1);border-color:var(--green);color:var(--green);}
.radio-btn input[value="Absent"]:checked+label{background:rgba(220,38,38,.1);border-color:var(--red);color:var(--red);}
.radio-btn label:hover{border-color:var(--blue);color:var(--blue);}
.select-all-bar{display:flex;align-items:center;gap:10px;padding:12px 16px;background:var(--surface2);border-radius:10px;margin-bottom:12px;flex-wrap:wrap;}
.select-all-bar span{font-size:13px;font-weight:600;color:var(--text-mid);}
.count-pill{padding:3px 10px;border-radius:99px;font-size:12px;font-weight:600;background:var(--gold-faint);color:var(--gold);border:1px solid rgba(201,168,76,.2);}
.success-banner{background:rgba(5,150,105,.1);border:1px solid rgba(5,150,105,.25);border-radius:12px;padding:16px 20px;color:#065f46;display:flex;align-items:center;gap:10px;font-size:14px;font-weight:600;margin-bottom:20px;}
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
    <div class="nav-section-title">Attendance</div>
    <a class="nav-item active" href="attendance.php"><span class="nav-icon">✅</span><span>Mark Attendance</span></a>
    <a class="nav-item" href="attendance_history.php"><span class="nav-icon">📋</span><span>Attendance History</span></a>
    <a class="nav-item" href="attendance_percentage.php"><span class="nav-icon">📊</span><span>Attendance %</span></a>
    <div class="nav-section-title">Reports</div>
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
    <div class="topbar-title">Mark Attendance</div>
    <div class="topbar-right">
      <div class="topbar-date">📅 <?php echo date('D, d M Y'); ?></div>
      <span class="count-pill">🕒 <?php echo $today_count; ?> marked today</span>
    </div>
  </div>

  <div class="content">
    <div class="page-title">✅ Mark Attendance</div>
    <div class="page-subtitle">Welcome, <?php echo htmlspecialchars($faculty_name); ?>! Select a class and mark attendance for today.</div>

    <!-- Class Selector -->
    <div class="card" style="margin-bottom:20px;">
      <div class="card-header"><h3>🏫 Select Class</h3></div>
      <div class="card-body">
        <form method="post" id="class-form">
          <div style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
            <div class="form-group" style="margin:0;flex:1;min-width:200px;">
              <label class="form-label">Class</label>
              <select name="class" class="form-control" required>
                <option value="">— Select Class —</option>
                <?php
                $classes_arr = [];
                while ($c = mysqli_fetch_assoc($classes)) {
                    $sel = (isset($_POST['class']) && $_POST['class'] == $c['class_name']) ? 'selected' : '';
                    echo "<option value=\"{$c['class_name']}\" $sel>{$c['class_name']}</option>";
                    $classes_arr[] = $c['class_name'];
                }
                ?>
              </select>
            </div>
            <button type="submit" class="btn btn-primary">Load Students →</button>
          </div>
        </form>
      </div>
    </div>

    
    <?php if (isset($_POST['class'])): ?>
    <?php
    $class    = $_POST['class'];
    $students = mysqli_query($conn, "SELECT * FROM student WHERE class='$class' ORDER BY name");
    $student_count = mysqli_num_rows($students);
    ?>

    <?php if ($student_count == 0): ?>
    <div class="card">
      <div class="card-body" style="text-align:center;padding:40px;color:var(--text-light);">
        <div style="font-size:40px;margin-bottom:10px;">👥</div>
        <div style="font-size:15px;font-weight:600;color:var(--text-mid);">No students found in class "<?php echo htmlspecialchars($class); ?>"</div>
      </div>
    </div>
    <?php else: ?>

    <div class="card">
      <div class="card-header">
        <h3>📋 <?php echo htmlspecialchars($class); ?> — Students (<?php echo $student_count; ?>)</h3>
        <span class="badge badge-blue">📅 <?php echo date('d M Y'); ?></span>
      </div>
      <div class="card-body">

        <div class="select-all-bar">
          <span>Quick Select:</span>
          <button type="button" class="btn btn-success btn-sm" onclick="markAll('Present')">✅ All Present</button>
          <button type="button" class="btn btn-danger btn-sm"  onclick="markAll('Absent')">❌ All Absent</button>
          <div id="live-count" style="margin-left:auto;font-size:12.5px;color:var(--text-mid);"></div>
        </div>

        <form method="post" action="save_attendance.php" id="att-form">
          <input type="hidden" name="class" value="<?php echo htmlspecialchars($class); ?>">

          <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>USN</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 1;
              $students = mysqli_query($conn, "SELECT * FROM student WHERE class='$class' ORDER BY name");
              while ($row = mysqli_fetch_assoc($students)):
              ?>
              <tr>
                <td style="color:var(--text-light);font-size:13px;"><?php echo $i++; ?></td>
                <td style="font-weight:600;"><?php echo htmlspecialchars($row['name']); ?></td>
                <td style="color:var(--text-mid);font-family:monospace;"><?php echo htmlspecialchars($row['usn']); ?></td>
                <td>
                  <div class="radio-group">
                    <div class="radio-btn">
                      <input type="radio" id="p_<?php echo $row['student_id']; ?>" name="status[<?php echo $row['student_id']; ?>]" value="Present" checked onchange="updateCount()">
                      <label for="p_<?php echo $row['student_id']; ?>">Present</label>
                    </div>
                    <div class="radio-btn">
                      <input type="radio" id="a_<?php echo $row['student_id']; ?>" name="status[<?php echo $row['student_id']; ?>]" value="Absent" onchange="updateCount()">
                      <label for="a_<?php echo $row['student_id']; ?>">Absent</label>
                    </div>
                  </div>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
          </div>

          <div style="margin-top:20px;display:flex;align-items:center;gap:12px;">
            <button type="submit" class="btn btn-success btn-lg">💾 Submit Attendance</button>
            <a href="attendance.php" class="btn btn-outline">Reset</a>
          </div>
        </form>

      </div>
    </div>

    <?php endif; ?>
    <?php endif; ?>

  </div>
</div>
</div>

<script>
function markAll(val){
  document.querySelectorAll('input[type=radio][value='+val+']').forEach(function(r){r.checked=true;});
  updateCount();
}
function updateCount(){
  var present=document.querySelectorAll('input[value=Present]:checked').length;
  var absent=document.querySelectorAll('input[value=Absent]:checked').length;
  var el=document.getElementById('live-count');
  if(el) el.textContent='✅ '+present+' Present  ·  ❌ '+absent+' Absent';
}
document.addEventListener('DOMContentLoaded', updateCount);
</script>
</body>
</html>
