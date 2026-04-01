<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php"); exit;
}

$student_id = $_SESSION['student_id'];
$name       = $_SESSION['student_name'] ?? "Student";
$message    = "";
$msg_type   = "";

if (isset($_POST['change'])) {
    $old     = $_POST['old_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $check = mysqli_query($conn, "SELECT password FROM student WHERE student_id='$student_id'");
    $row   = mysqli_fetch_assoc($check);

    if (!password_verify($old, $row['password'])) {
        $message = "Current password is incorrect.";
        $msg_type = "error";
    } elseif ($new !== $confirm) {
        $message = "New passwords do not match.";
        $msg_type = "error";
    } elseif (strlen($new) < 6) {
        $message = "Password must be at least 6 characters.";
        $msg_type = "error";
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE student SET password='$hashed' WHERE student_id='$student_id'");
        $message  = "Password changed successfully!";
        $msg_type = "success";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password – GFGC SNR</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/theme.css">
<style>
.pw-wrap{position:relative;}
.pw-wrap input{padding-right:42px;}
.eye{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;color:var(--text-light);transition:color var(--transition);}
.eye:hover{color:var(--blue);}
.strength-bar{height:4px;border-radius:99px;margin-top:6px;background:#e2e8f0;overflow:hidden;}
.strength-fill{height:100%;border-radius:99px;transition:width .3s ease,background .3s ease;}
</style>
</head>
<body>
<div class="layout">

<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="crest">🏛️</div>
    <div class="logo-text"><h1>GFGC Shankarnaraya</h1><p>Student Portal</p></div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-title">Menu</div>
    <a class="nav-item" href="dashboard.php"><span class="nav-icon">📊</span><span>Dashboard</span></a>
    <a class="nav-item" href="monthly_report.php"><span class="nav-icon">📅</span><span>Monthly Report</span></a>
    <a class="nav-item active" href="change_password.php"><span class="nav-icon">🔒</span><span>Change Password</span></a>
    <div class="nav-section-title">Account</div>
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
    <div class="topbar-title">Change Password</div>
    <div class="topbar-right">
      <a href="dashboard.php" class="btn btn-outline btn-sm">← Back to Dashboard</a>
    </div>
  </div>

  <div class="content" style="max-width:520px;">
    <div class="page-title">🔒 Change Password</div>
    <div class="page-subtitle">Keep your account secure with a strong password.</div>

    <div class="card">
      <div class="card-header"><h3>Update Your Password</h3></div>
      <div class="card-body">

        <?php if ($message): ?>
        <div class="alert alert-<?php echo $msg_type === 'success' ? 'success' : 'error'; ?>" style="margin-bottom:18px;">
          <?php echo $msg_type === 'success' ? '✅' : '⚠️'; ?> <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>

        <form method="POST">
          <div class="form-group">
            <label class="form-label">Current Password</label>
            <div class="pw-wrap">
              <input type="password" name="old_password" id="pw-old" class="form-control" placeholder="Enter your current password" required>
              <button type="button" class="eye" onclick="tog('pw-old',this)">👁️</button>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">New Password</label>
            <div class="pw-wrap">
              <input type="password" name="new_password" id="pw-new" class="form-control" placeholder="At least 6 characters" required oninput="checkStrength(this.value)">
              <button type="button" class="eye" onclick="tog('pw-new',this)">👁️</button>
            </div>
            <div class="strength-bar"><div class="strength-fill" id="str-fill" style="width:0%"></div></div>
            <div id="str-lbl" style="font-size:11.5px;color:var(--text-light);margin-top:4px;"></div>
          </div>

          <div class="form-group">
            <label class="form-label">Confirm New Password</label>
            <div class="pw-wrap">
              <input type="password" name="confirm_password" id="pw-conf" class="form-control" placeholder="Re-enter new password" required>
              <button type="button" class="eye" onclick="tog('pw-conf',this)">👁️</button>
            </div>
          </div>

          <button type="submit" name="change" class="btn btn-primary btn-lg" style="width:100%;margin-top:8px;">
            🔒 Update Password
          </button>
        </form>

      </div>
    </div>

    
    <div class="card" style="margin-top:16px;">
      <div class="card-header"><h3>💡 Password Tips</h3></div>
      <div class="card-body">
        <div style="display:flex;flex-direction:column;gap:8px;font-size:13.5px;color:var(--text-mid);">
          <div>✅ Use at least 8 characters</div>
          <div>✅ Mix uppercase, lowercase, and numbers</div>
          <div>✅ Add special characters (!@#$%)</div>
          <div>❌ Don't reuse old passwords</div>
          <div>❌ Don't share your password with anyone</div>
        </div>
      </div>
    </div>

  </div>
</div>
</div>

<script>
function tog(id,btn){
  var i=document.getElementById(id);
  i.type=(i.type==='password')?'text':'password';
  btn.textContent=(i.type==='password')?'👁️':'🙈';
}
function checkStrength(v){
  var fill=document.getElementById('str-fill');
  var lbl=document.getElementById('str-lbl');
  var score=0;
  if(v.length>=6)score++;
  if(v.length>=10)score++;
  if(/[A-Z]/.test(v))score++;
  if(/[0-9]/.test(v))score++;
  if(/[^A-Za-z0-9]/.test(v))score++;
  var labels=['','Very Weak','Weak','Fair','Strong','Very Strong'];
  var colors=['','#ef4444','#f97316','#f59e0b','#10b981','#059669'];
  var pct=score*20;
  fill.style.width=pct+'%';
  fill.style.background=colors[score]||'#e2e8f0';
  lbl.textContent=score>0?labels[score]:'';
  lbl.style.color=colors[score]||'';
}
</script>
</body>
</html>
