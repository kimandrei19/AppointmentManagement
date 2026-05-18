<?php
session_start();
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) { header("Location: dashboard.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Login — M.V. Masangkay Clinic</title>
  <link rel="stylesheet" href="../css/admin.css" />
</head>
<body class="admin-login-body">
  <div class="admin-login-wrapper">
    <div class="login-card">
      <div class="login-header">
        <div class="login-logo-box"><svg width="24" height="24" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3M9 7h1m-1 4h1m4-4h1m-1 4h1M9 21v-3.5a.5.5 0 01.5-.5h5a.5.5 0 01.5.5V21" /></svg></div>
        <div class="login-header-text"><div class="login-title">M.V. Masangkay Clinic</div><div class="login-subtitle">System Administration</div></div>
      </div>
      <div class="access-badge"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /></svg> Secure Portal Access</div>
      <h2 class="login-heading">Sign In</h2>
      <div id="login-error" class="login-error-box" style="display:none; color:red; margin-bottom:15px; font-size:14px; background:#ffebeb; padding:10px; border-radius:6px; display:flex; align-items:center; gap:8px;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" /><path d="M12 8v4m0 4h.01" /></svg><span id="login-error-msg">Invalid credentials.</span>
      </div>
      <div class="form-group"><label class="form-label">Username</label><input type="text" class="form-control" id="admin-user" placeholder="Enter username" /></div>
      <div class="form-group"><label class="form-label">Password</label><div class="input-password-wrap"><input type="password" class="form-control" id="admin-pass" placeholder="••••••••" onkeydown="if(event.key==='Enter') adminLogin()" /></div></div>
      <button class="btn btn-primary btn-block btn-lg" id="login-btn" onclick="adminLogin()">Authenticate</button>
      <div class="login-footer"><a href="../index.php">← Return to Patient Portal</a></div>
    </div>
  </div>
  <script>
    function adminLogin() {
      const u = document.getElementById('admin-user').value.trim();
      const p = document.getElementById('admin-pass').value;
      const btn = document.getElementById('login-btn');
      const errBox = document.getElementById('login-error');
      const errMsg = document.getElementById('login-error-msg');
      if (!u || !p) { errMsg.textContent = 'Please enter both username and password.'; errBox.style.display = 'flex'; return; }
      btn.textContent = 'Authenticating...'; btn.disabled = true; errBox.style.display = 'none';
      fetch('../api/admin_login.php', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ username: u, password: p })
      }).then(res => res.json()).then(data => {
        if (data.status === 'success') { window.location.href = 'dashboard.php'; } 
        else { errMsg.textContent = data.message; errBox.style.display = 'flex'; btn.textContent = 'Authenticate'; btn.disabled = false; }
      }).catch(err => { errMsg.textContent = 'System Error'; errBox.style.display = 'flex'; btn.textContent = 'Authenticate'; btn.disabled = false; });
    }
  </script>
</body>
</html>