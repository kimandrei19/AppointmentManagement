<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) { header("Location: login.php"); exit(); }
$admin_name = $_SESSION['admin_user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard — M.V. Masangkay Clinic</title>
  <link rel="stylesheet" href="../css/admin.css" />
</head>
<body>
  <nav class="admin-top-nav">
    <div class="admin-nav-left">
      <button class="hamburger" id="hamburger-btn" onclick="toggleSidebar()"><span></span><span></span><span></span></button>
      <div class="admin-nav-brand">M.V. Masangkay</div><div class="admin-nav-badge">Admin</div>
    </div>
    <div class="admin-nav-right">
      <div class="live-status"><div class="live-dot"></div> System Live</div>
      <div class="admin-user-profile">
        <div class="admin-avatar" id="admin-avatar-nav"><?php echo strtoupper($admin_name[0]); ?></div>
        <span id="admin-username-nav"><?php echo ucfirst($admin_name); ?></span>
      </div>
    </div>
  </nav>
  <div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar()"></div>
  <div class="admin-layout">
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header"><div class="clinic-title">Clinic Control Panel</div><div class="clinic-sub">X-Ray & Laboratory</div></div>
      <nav class="sidebar-menu">
        <div class="menu-label">Operations</div>
        <div class="menu-item active" onclick="showSection('dashboard', this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" /><rect x="14" y="3" width="7" height="7" /><rect x="14" y="14" width="7" height="7" /><rect x="3" y="14" width="7" height="7" /></svg><span>Dashboard</span></div>
        <div class="menu-item" onclick="showSection('queue', this)"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" /></svg><span>Queue Control</span><span class="badge badge-primary" id="queue-badge">0</span></div>
      </nav>
      <div class="sidebar-footer"><a href="logout.php" class="btn-logout" style="text-decoration:none; display:flex;"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" /></svg> Sign Out</a></div>
    </aside>
    <main class="main-content">
      <section class="admin-section active" id="section-dashboard">
        <div class="page-header"><div class="header-titles"><h2>Overview</h2><p id="dashboard-date"></p></div><button class="btn btn-outline btn-sm" onclick="fetchDashboardData()">↻ Refresh Data</button></div>
        <div class="stat-grid">
          <div class="stat-card"><div class="stat-icon bg-blue"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" /></svg></div><div class="stat-info"><div class="stat-val" id="stat-today">0</div><div class="stat-label">Patients Today</div></div></div>
          <div class="stat-card"><div class="stat-icon bg-green"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div><div class="stat-info"><div class="stat-val" id="stat-done">0</div><div class="stat-label">Completed</div></div></div>
          <div class="stat-card"><div class="stat-icon bg-orange"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div><div class="stat-info"><div class="stat-val" id="stat-waiting">0</div><div class="stat-label">Waiting</div></div></div>
        </div>
        <div class="card mt-24">
          <div class="card-header-flex"><h3 class="card-title">Today's Appointments</h3><button class="btn btn-outline btn-sm" onclick="showSection('queue',null)">Manage Queue</button></div>
          <div class="table-responsive"><table class="data-table"><thead><tr><th>Queue</th><th>Patient</th><th>Services</th><th>Time</th><th>Status</th></tr></thead><tbody id="appt-table-body"></tbody></table></div>
        </div>
      </section>
      <section class="admin-section" id="section-queue">
        <div class="page-header"><div class="header-titles"><h2>Queue Control</h2><p>Manage flow and trigger automated SMS.</p></div></div>
        <div class="queue-layout">
          <div class="queue-left" style="width:100%;">
            <div class="serving-card">
              <div class="serving-label">Currently Serving</div>
              <div class="serving-number" id="q-now-num">—</div><div class="serving-name" id="q-now-name">Queue Empty</div><div class="serving-service" id="q-now-service">No active patients</div>
              <div class="serving-actions"><button class="btn btn-white" onclick="callNextPatient()">✓ Complete & Call Next</button></div>
            </div>
            <div class="card mt-24"><h3 class="card-title">Waiting Queue <span id="waiting-count-label" class="text-muted font-normal text-sm"></span></h3><div class="queue-list" id="queue-list"></div><div id="empty-queue" class="empty-state" style="display:none;">No patients waiting.</div></div>
            <div class="card mt-24"><h3 class="card-title">Completed Today</h3><div id="done-list" class="queue-list"></div></div>
          </div>
        </div>
      </section>
    </main>
  </div>
  <div class="toast-container" id="toast-container"></div>
  <script src="../js/admin.js"></script>
</body>
</html>