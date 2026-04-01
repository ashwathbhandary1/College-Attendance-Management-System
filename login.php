<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include "db_connect.php";

$error = "";


if (isset($_POST['login'])) {
    $role     = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($role == "admin") {
        $sql    = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) == 1) {
            $_SESSION['admin'] = $username;
            header("Location: admin/dashboard.php");
            exit;
        } else { $error = "Invalid Admin credentials. Please try again."; }
    }
    if ($role == "student") {
        // Fetch by USN first, then verify password (supports plain & hashed)
        $sql    = "SELECT * FROM student WHERE usn='$username'";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) == 1) {
            $user    = mysqli_fetch_assoc($result);
            $db_pass = $user['password'];
            // Accept plain text OR hashed password
            if ($password === $db_pass || password_verify($password, $db_pass)) {
                $_SESSION['student_id']   = $user['student_id'];
                $_SESSION['student_name'] = $user['name'];
                $_SESSION['student_usn']  = $user['usn'];
                header("Location: student/dashboard.php");
                exit;
            } else { $error = "Invalid Student USN or Password."; }
        } else { $error = "Invalid Student USN or Password."; }
    }
    if ($role == "faculty") {
        $sql    = "SELECT * FROM faculty WHERE email='$username' AND password='$password'";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['faculty_id']   = $user['faculty_id'];
            $_SESSION['faculty_name'] = $user['name'];
            header("Location: faculty/attendance.php");
            exit;
        } else { $error = "Invalid Faculty credentials."; }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GFGC Shankarnaraya – Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --gold:       #c9a84c;
  --gold-light: #e6c97a;
  --gold-faint: rgba(201,168,76,.15);
  --navy:       #0b1f45;
  --glass:      rgba(7,17,44,.78);
  --g-border:   rgba(201,168,76,.28);
  --white:      #ffffff;
  --muted:      rgba(255,255,255,.55);
  --r:          16px;
  --t:          .3s cubic-bezier(.4,0,.2,1);
}
html, body { height: 100%; font-family: 'Plus Jakarta Sans', sans-serif; overflow: hidden; }

.bg {
  position: fixed; inset: 0; z-index: 0;
  background: linear-gradient(160deg,#0b1f45 0%,#162450 50%,#0b1f45 100%);
}
/* Replace "assets/college.jpg" with your actual college photo */
.bg-img {
  position: absolute; inset: 0;
  background: url('assets/college.jpg') center/cover no-repeat;
  opacity: .38;
  animation: panBg 30s ease-in-out infinite alternate;
}
@keyframes panBg { from{transform:scale(1.05) translateX(0)} to{transform:scale(1.08) translateX(-2%)} }
.bg-overlay {
  position: absolute; inset: 0;
  background: radial-gradient(ellipse at 60% 50%, rgba(11,31,69,.4) 0%, rgba(0,0,0,.7) 100%);
}


.particles { position: fixed; inset: 0; z-index: 1; pointer-events: none; overflow: hidden; }
.p { position: absolute; border-radius: 50%; background: var(--gold); opacity: 0; animation: rise linear infinite; }
@keyframes rise {
  0%   { transform: translateY(110vh) scale(0); opacity: 0; }
  8%   { opacity: .5; }
  92%  { opacity: .2; }
  100% { transform: translateY(-10vh) scale(1.3); opacity: 0; }
}


.page { position: relative; z-index: 2; min-height: 100vh; display: flex; }

/* Left panel – college info */
.info-panel {
  flex: 1; display: flex; flex-direction: column; justify-content: center;
  padding: 60px 56px; color: var(--white);
  animation: slideR .8s cubic-bezier(.22,1,.36,1) both;
}
@keyframes slideR { from{opacity:0;transform:translateX(-30px)} to{opacity:1;transform:none} }
.college-badge {
  display: inline-flex; align-items: center; gap: 10px;
  padding: 7px 14px; border-radius: 99px;
  background: var(--gold-faint); border: 1px solid var(--g-border);
  font-size: 12px; font-weight: 600; color: var(--gold-light);
  letter-spacing: 1px; text-transform: uppercase; margin-bottom: 28px;
}
.info-panel h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(28px,3vw,42px); font-weight: 700; line-height: 1.2;
  color: var(--white); margin-bottom: 16px;
}
.info-panel h1 span { color: var(--gold-light); }
.info-panel p { font-size: 15px; color: rgba(255,255,255,.7); line-height: 1.7; max-width: 440px; margin-bottom: 36px; }
.info-features { display: flex; flex-direction: column; gap: 14px; }
.feat {
  display: flex; align-items: center; gap: 12px;
  font-size: 14px; color: rgba(255,255,255,.75);
}
.feat .ficon {
  width: 36px; height: 36px; border-radius: 9px; flex-shrink: 0;
  background: var(--gold-faint); border: 1px solid var(--g-border);
  display: flex; align-items: center; justify-content: center; font-size: 17px;
}


.card-panel {
  width: 460px; min-height: 100vh; display: flex; align-items: center; justify-content: center;
  padding: 32px 28px;
  background: rgba(4,10,30,.45); backdrop-filter: blur(6px);
  border-left: 1px solid rgba(255,255,255,.06);
}


.card {
  width: 100%; max-width: 400px;
  background: var(--glass); backdrop-filter: blur(24px) saturate(1.5);
  -webkit-backdrop-filter: blur(24px) saturate(1.5);
  border: 1px solid var(--g-border); border-radius: 22px;
  box-shadow: 0 32px 80px rgba(0,0,0,.5), 0 0 0 1px rgba(255,255,255,.05) inset;
  overflow: hidden;
  animation: cardIn .7s cubic-bezier(.22,1,.36,1) .15s both;
}
@keyframes cardIn { from{opacity:0;transform:translateY(24px) scale(.97)} to{opacity:1;transform:none} }
.card-bar { height: 3px; background: linear-gradient(90deg,transparent,var(--gold),var(--gold-light),var(--gold),transparent); }
.card-body { padding: 36px 34px 32px; }


.card-head { text-align: center; margin-bottom: 28px; }
.logo-ring {
  width: 64px; height: 64px; border-radius: 50%; margin: 0 auto 14px;
  background: linear-gradient(135deg,var(--gold),var(--gold-light));
  display: flex; align-items: center; justify-content: center; font-size: 26px;
  box-shadow: 0 0 0 8px var(--gold-faint), 0 8px 24px rgba(201,168,76,.3);
  animation: breathe 3s ease-in-out infinite;
}
@keyframes breathe { 0%,100%{box-shadow:0 0 0 8px var(--gold-faint),0 8px 24px rgba(201,168,76,.3)} 50%{box-shadow:0 0 0 14px rgba(201,168,76,.06),0 8px 28px rgba(201,168,76,.45)} }
.card-head h2 { font-family:'Playfair Display',serif; font-size: 19px; color: var(--white); font-weight: 700; }
.card-head p  { font-size: 12px; color: var(--gold-light); letter-spacing: 1.6px; text-transform: uppercase; margin-top: 4px; }


.tabs { display:flex; background:rgba(255,255,255,.06); border-radius:10px; padding:3px; gap:3px; margin-bottom:22px; }
.tab { flex:1; padding:8px; border:none; background:transparent; color:var(--muted); font-family:inherit; font-size:12.5px; font-weight:600; border-radius:8px; cursor:pointer; transition:var(--t); }
.tab.on { background:linear-gradient(135deg,var(--gold),var(--gold-light)); color:var(--navy); box-shadow:0 3px 10px rgba(201,168,76,.35); }
.tab:not(.on):hover { color:var(--white); background:rgba(255,255,255,.08); }


.panel { display:none; animation: pIn .35s ease both; }
.panel.on { display:block; }
@keyframes pIn { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:none} }


.roles { display:flex; gap:8px; margin-bottom:20px; }
.role-btn {
  flex:1; border:1px solid rgba(255,255,255,.12); background:rgba(255,255,255,.04);
  border-radius:10px; padding:9px 5px; color:var(--muted); cursor:pointer;
  display:flex; flex-direction:column; align-items:center; gap:3px;
  font-size:11.5px; font-weight:600; transition:var(--t);
}
.role-btn .ri { font-size:20px; }
.role-btn:hover { border-color:var(--gold); color:var(--gold-light); background:var(--gold-faint); }
.role-btn.sel   { border-color:var(--gold); color:var(--gold-light); background:var(--gold-faint); box-shadow:0 0 12px rgba(201,168,76,.2); }


.field { margin-bottom:15px; }
.field label { display:block; font-size:11px; font-weight:700; color:var(--gold-light); letter-spacing:1.2px; text-transform:uppercase; margin-bottom:6px; }
.field input, .field select {
  width:100%; padding:10px 13px;
  border:1px solid rgba(255,255,255,.12); border-radius:9px;
  background:rgba(255,255,255,.07); color:var(--white);
  font-family:inherit; font-size:13.5px; outline:none; transition:var(--t);
}
.field select { -webkit-appearance:none; cursor:pointer; }
.field select option { background:#162450; }
.field input::placeholder { color:var(--muted); }
.field input:focus, .field select:focus { border-color:var(--gold); background:rgba(201,168,76,.08); box-shadow:0 0 0 3px rgba(201,168,76,.15); }


.pw-wrap { position:relative; }
.pw-wrap input { padding-right:42px; }
.eye-btn { position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--muted); font-size:16px; padding:0; transition:color var(--t); }
.eye-btn:hover { color:var(--gold-light); }


.btn-login {
  width:100%; padding:12px; margin-top:6px; border:none; border-radius:10px;
  background:linear-gradient(135deg,var(--gold) 0%,var(--gold-light) 50%,var(--gold) 100%);
  background-size:200% auto; color:var(--navy); font-family:inherit;
  font-size:14.5px; font-weight:800; letter-spacing:.4px; cursor:pointer; transition:var(--t);
  box-shadow:0 6px 20px rgba(201,168,76,.35); position:relative; overflow:hidden;
}
.btn-login:hover { background-position:right center; transform:translateY(-2px); box-shadow:0 10px 28px rgba(201,168,76,.5); }


.msg { padding:10px 13px; border-radius:8px; font-size:12.5px; margin-top:12px; display:flex; align-items:center; gap:8px; animation:pIn .3s ease both; }
.msg-err { background:rgba(220,50,50,.15); border:1px solid rgba(220,50,50,.3); color:#fca5a5; }
.msg-ok  { background:rgba(16,185,129,.12); border:1px solid rgba(16,185,129,.3); color:#6ee7b7; }


.card-foot { padding:12px 34px 18px; text-align:center; font-size:11px; color:var(--muted); border-top:1px solid rgba(255,255,255,.06); }
.card-foot span { color:var(--gold-light); }


@media (max-width:860px) {
  .info-panel { display:none; }
  .card-panel { width:100%; border-left:none; background:rgba(4,10,30,.6); }
}
</style>
</head>
<body>

<div class="bg">
  <div class="bg-img"></div>
  <div class="bg-overlay"></div>
</div>

<div class="particles" id="pts"></div>

<div class="page">

  
  <div class="info-panel">
    <div class="college-badge">🏛️ Est. Since 1960</div>
    <h1>GFGC<br><span>Shankarnaraya</span><br>College</h1>
    <p>Attendance Management System – track, manage and report student attendance with ease across all departments and classes.</p>
    <div class="info-features">
      <div class="feat"><div class="ficon">🎓</div>Real-time student attendance tracking</div>
      <div class="feat"><div class="ficon">📊</div>Monthly reports &amp; analytics charts</div>
      <div class="feat"><div class="ficon">👨‍🏫</div>Faculty-managed class attendance</div>
      <div class="feat"><div class="ficon">🛡️</div>Secure multi-role access control</div>
    </div>
  </div>

  
  <div class="card-panel">
  <div class="card">

    <div class="card-bar"></div>
    <div class="card-body">

      <div class="card-head">
        <div class="logo-ring">🏛️</div>
        <h2>Welcome Back</h2>
        <p>Sign in to continue</p>
      </div>

     
      <div class="panel on" id="panel-login">
        
        <div class="roles">
          <button class="role-btn" id="rb-student" onclick="pickRole('student')" type="button"><span class="ri">🎓</span>Student</button>
          <button class="role-btn" id="rb-faculty" onclick="pickRole('faculty')" type="button"><span class="ri">👨‍🏫</span>Faculty</button>
          <button class="role-btn" id="rb-admin"   onclick="pickRole('admin')"   type="button"><span class="ri">🛡️</span>Admin</button>
        </div>

        <form method="post">
          <input type="hidden" name="role" id="role-val" value="">

          <div class="field">
            <label id="uname-lbl">Email / USN / Username</label>
            <input type="text" name="username" id="uname-in" placeholder="Select a role first" required autocomplete="username">
          </div>

          <div class="field" id="pw-field">
            <label>Password</label>
            <div class="pw-wrap">
              <input type="password" name="password" id="pw-in" placeholder="Enter password" autocomplete="current-password">
              <button type="button" class="eye-btn" onclick="toggleEye('pw-in',this)">👁️</button>
            </div>
          </div>

          <button class="btn-login" type="submit" name="login">Sign In →</button>

          <?php if ($error): ?>
          <div class="msg msg-err">⚠️ <?php echo htmlspecialchars($error); ?></div>
          <?php endif; ?>
        </form>
      </div>

    </div>
    <div class="card-foot">© <?php echo date('Y'); ?> <span>GFGC Shankarnaraya</span> · All rights reserved</div>
  </div>
  </div>

</div>

<script>
// Particles
(function(){
  var w=document.getElementById('pts');
  for(var i=0;i<20;i++){
    var p=document.createElement('div'); p.className='p';
    var s=Math.random()*5+2;
    p.style.cssText='width:'+s+'px;height:'+s+'px;left:'+(Math.random()*100)+'%;'
      +'animation-duration:'+(Math.random()*12+7)+'s;animation-delay:'+(Math.random()*-18)+'s;';
    w.appendChild(p);
  }
})();


var cfg={
  student:{lbl:'Your USN',ph:'e.g. 22CS001',pw:true},
  faculty:{lbl:'Registered Email',ph:'faculty@college.edu',pw:true},
  admin:  {lbl:'Admin Username',ph:'admin',pw:true}
};
function pickRole(r){
  ['student','faculty','admin'].forEach(function(x){
    document.getElementById('rb-'+x).classList.toggle('sel',x===r);
  });
  document.getElementById('role-val').value=r;
  var c=cfg[r];
  document.getElementById('uname-lbl').textContent=c.lbl;
  document.getElementById('uname-in').placeholder=c.ph;
  var pf=document.getElementById('pw-field');
  var pi=document.getElementById('pw-in');
  pf.style.display=c.pw?'':'none';
  pi.required=c.pw;
  if(!c.pw)pi.value='';
}


function toggleEye(id,btn){
  var i=document.getElementById(id);
  i.type=(i.type==='password')?'text':'password';
  btn.textContent=(i.type==='password')?'👁️':'🙈';
}

</script>
</body>
</html>
