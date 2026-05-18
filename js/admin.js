'use strict';
document.addEventListener('DOMContentLoaded', () => {
  const dateEl = document.getElementById('dashboard-date');
  if (dateEl) { dateEl.textContent = new Date().toLocaleDateString('en-PH', { weekday:'long', year:'numeric', month:'long', day:'numeric' }); }
  fetchDashboardData();
  setInterval(fetchDashboardData, 10000); 
});

function showSection(name, clickedEl) {
  document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));
  const section = document.getElementById('section-' + name);
  if (section) section.classList.add('active');
  document.querySelectorAll('.menu-item').forEach(n => n.classList.remove('active'));
  if (clickedEl) clickedEl.classList.add('active');
  if (window.innerWidth <= 768) toggleSidebar();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebar-overlay');
  if(!sidebar || !overlay) return;
  const isOpen = sidebar.classList.contains('open');
  if (isOpen) { sidebar.classList.remove('open'); overlay.classList.remove('open'); } 
  else { sidebar.classList.add('open'); overlay.classList.add('open'); }
}

function showToast(msg, type = 'default') {
  const container = document.getElementById('toast-container');
  if (!container) return;
  const toast = document.createElement('div');
  toast.className = 'toast' + (type !== 'default' ? ' ' + type : '');
  const icon = type === 'success' ? '<path d="M5 13l4 4L19 7"/>' : '<circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>';
  toast.innerHTML = `<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">${icon}</svg><span>${msg}</span>`;
  container.appendChild(toast);
  setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }, 3000);
}

function fetchDashboardData() {
  fetch('../api/admin_get_dashboard.php').then(res => res.json()).then(data => {
      if(data.error) return;
      document.getElementById('stat-today').textContent = data.stats.today;
      document.getElementById('stat-done').textContent = data.stats.done;
      document.getElementById('stat-waiting').textContent = data.stats.waiting;
      renderQueueUI(data.serving, data.waiting_list, data.done_list);
      renderAppointmentsTable(data.serving, data.waiting_list);
    }).catch(error => console.error('Data error:', error));
}

function renderQueueUI(serving, waiting, done) {
  const qNowNum = document.getElementById('q-now-num');
  const qNowName = document.getElementById('q-now-name');
  const qNowService = document.getElementById('q-now-service');
  if (qNowNum) {
    if (serving) {
      qNowNum.textContent = '#' + serving.num;
      qNowName.textContent = serving.name;
      qNowService.textContent = serving.service;
    } else {
      qNowNum.textContent = '—';
      qNowName.textContent = 'Queue Empty';
      qNowService.textContent = 'No active patients';
    }
  }
  const list = document.getElementById('queue-list');
  const empty = document.getElementById('empty-queue');
  const countLabel = document.getElementById('waiting-count-label');
  if (list) {
    if (waiting.length === 0) {
      list.innerHTML = '';
      if (empty) empty.style.display = 'block';
      if (countLabel) countLabel.textContent = '(0)';
    } else {
      if (empty) empty.style.display = 'none';
      if (countLabel) countLabel.textContent = `(${waiting.length})`;
      list.innerHTML = waiting.map((p) => `
        <div class="queue-list-item">
          <div class="queue-num-badge">#${p.num}</div>
          <div class="queue-item-info">
            <div class="queue-item-name">${p.name}</div>
            <div class="queue-item-service">${p.service}</div>
          </div>
          <span class="status-pill status-warning">Waiting</span>
        </div>
      `).join('');
    }
  }
  const badge = document.getElementById('queue-badge');
  if (badge) badge.textContent = waiting.length;
  const doneList = document.getElementById('done-list');
  if (doneList) {
    doneList.innerHTML = done.map(p => `
      <div class="queue-list-item">
        <div class="queue-num-badge" style="background:var(--success-light);color:var(--success);">#${p.num}</div>
        <div class="queue-item-info">
          <div class="queue-item-name">${p.name}</div>
          <div class="queue-item-service">${p.service}</div>
        </div>
        <span class="status-pill status-success">Done</span>
      </div>
    `).join('');
  }
}

function renderAppointmentsTable(serving, waiting) {
  const tbody = document.getElementById('appt-table-body');
  if(!tbody) return;
  let html = '';
  if(serving) {
    html += `<tr>
      <td class="text-primary font-bold">#${serving.num}</td>
      <td><div class="avatar-text"><div class="avatar-circle bg-purple">${serving.name.charAt(0)}</div>${serving.name}</div></td>
      <td>${serving.service}</td>
      <td class="text-muted">${serving.time}</td>
      <td><span class="status-pill status-primary">Now Serving</span></td>
    </tr>`;
  }
  waiting.forEach(p => {
    html += `<tr>
      <td class="font-bold">#${p.num}</td>
      <td><div class="avatar-text"><div class="avatar-circle bg-orange">${p.name.charAt(0)}</div>${p.name}</div></td>
      <td>${p.service}</td>
      <td class="text-muted">${p.time}</td>
      <td><span class="status-pill status-warning">Waiting</span></td>
    </tr>`;
  });
  tbody.innerHTML = html || '<tr><td colspan="5" class="text-center text-muted">No appointments today</td></tr>';
}

function callNextPatient() {
  fetch('../api/admin_update_queue.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'call_next' }) })
  .then(res => res.json()).then(data => {
    if(data.status === 'success' || data.status === 'empty') { showToast(data.message, 'success'); fetchDashboardData(); } 
    else { showToast('Error updating queue.', 'error'); }
  }).catch(() => showToast('System Error.', 'error'));
}