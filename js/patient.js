'use strict';
const state = { mobile: '', otpSent: false, patient: null, selectedServiceIds: [], selectedServiceNames: [], queueNum: null, currentStep: 0 };
let basic5On = true;

function initApp() {
  const savedData = localStorage.getItem('mv_patient_session');
  if (savedData) {
    const parsed = JSON.parse(savedData);
    Object.assign(state, parsed);
    if (state.queueNum) { restoreQueueState(); return; }
  }
  const dateInput = document.getElementById('appt-datetime');
  if (dateInput) {
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    dateInput.min = now.toISOString().slice(0, 16);
  }
  setupOTPInputs();
  loadServices();
  goPatientStep(0);
}

function loadServices() {
  fetch('api/get_services.php').then(res => res.json()).then(data => {
    let html = '';
    data.forEach(s => {
      const isBasic = s.is_basic == "1";
      const basicAttr = isBasic ? 'data-basic="true"' : '';
      const selectedClass = (isBasic && basic5On) ? 'selected' : '';
      html += `<div class="service-item ${selectedClass}" data-id="${s.id}" data-cat="${s.category}" ${basicAttr} data-name="${s.name}" data-price="${s.price}" data-time="${s.time_minutes}" onclick="toggleService(this)">
        <div class="check-badge"><svg fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg></div>
        <div class="service-name">${s.name}</div>
        <div class="service-price">₱${s.price}</div>
      </div>`;
    });
    document.getElementById('services-grid').innerHTML = html;
    if(basic5On) document.getElementById('basic5-toggle').classList.add('on');
    updateSummary();
  });
}

function goPatientStep(n) {
  document.querySelectorAll('.patient-screen').forEach((s, i) => s.classList.toggle('active', i === n));
  state.currentStep = n;
  window.scrollTo({ top: 0, behavior: 'smooth' });
  if (n === 4) updateSummary();
  const flowBar = document.getElementById('flow-bar');
  if (flowBar) {
    if (n === 0) flowBar.style.display = 'none';
    else { flowBar.style.display = 'block'; updateFlowSteps(n); }
  }
}

function updateFlowSteps(activeStep) {
  for (let i = 1; i <= 5; i++) {
    const el = document.getElementById('fstep-' + i);
    if (!el) continue;
    el.classList.remove('active', 'done');
    if (i < activeStep) el.classList.add('done');
    if (i === activeStep) el.classList.add('active');
  }
}

function toggleDropdown() {
  const menu = document.getElementById('dropdown-menu');
  const backdrop = document.getElementById('dd-backdrop');
  if (menu.classList.contains('open')) { menu.classList.remove('open'); backdrop.style.display = 'none'; } 
  else { menu.classList.add('open'); backdrop.style.display = 'block'; }
}

function closeDropdown() {
  document.getElementById('dropdown-menu').classList.remove('open');
  document.getElementById('dd-backdrop').style.display = 'none';
}

function showToast(msg, type = 'default') {
  const container = document.getElementById('toast-container');
  if (!container) return;
  const toast = document.createElement('div');
  toast.className = 'toast' + (type !== 'default' ? ' ' + type : '');
  toast.innerHTML = `<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">${type === 'success' ? '<path d="M5 13l4 4L19 7"/>' : '<circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>'}</svg><span>${msg}</span>`;
  container.appendChild(toast);
  setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 320); }, 3000);
}

function sendOTP() {
  const input = document.getElementById('mobile-input');
  const mobile = input.value.replace(/\D/g, '');
  if (mobile.length !== 10) { showToast('Enter valid 10-digit number', 'error'); return; }
  state.mobile = '+63' + mobile;
  document.getElementById('otp-phone-display').textContent = state.mobile;
  document.getElementById('sms-phone-display').textContent = state.mobile;
  if(document.getElementById('patient-mobile-display')) document.getElementById('patient-mobile-display').value = state.mobile;
  state.otpSent = true;
  goPatientStep(2);
  showToast('OTP sent! Use demo code: 123456', 'success');
}

function verifyOTP() {
  const boxes = document.querySelectorAll('.otp-box');
  const code = Array.from(boxes).map(b => b.value).join('');
  if (code !== '123456') { showToast('Invalid Code.', 'error'); return; }
  showToast('Verified!', 'success');
  updateProfileHeader(true);
  goPatientStep(3);
}

function updateProfileHeader(loggedIn) {
  const avatar = document.getElementById('profile-avatar-initial');
  const label = document.getElementById('profile-btn-label');
  const icon = document.getElementById('profile-dropdown-icon');
  const items = { login: document.getElementById('dd-login-item'), profile: document.getElementById('dd-profile-item'), booking: document.getElementById('dd-booking-item'), queue: document.getElementById('dd-queue-item'), logout: document.getElementById('dd-logout-item') };
  if (loggedIn) {
    const name = document.getElementById('patient-name')?.value || 'Patient';
    avatar.textContent = name.charAt(0).toUpperCase(); label.textContent = name.split(' ')[0];
    if(icon) icon.style.display = 'block';
    if(items.login) items.login.style.display = 'none';
    if(items.profile) items.profile.style.display = '';
    if(items.booking) items.booking.style.display = '';
    if(items.queue) items.queue.style.display = '';
    if(items.logout) items.logout.style.display = '';
  } else {
    avatar.textContent = '?'; label.textContent = 'Login / Register';
    if(icon) icon.style.display = 'none';
    if(items.login) items.login.style.display = '';
    if(items.profile) items.profile.style.display = 'none';
    if(items.booking) items.booking.style.display = 'none';
    if(items.queue) items.queue.style.display = 'none';
    if(items.logout) items.logout.style.display = 'none';
  }
}

function saveProfileAndContinue() {
  const name = document.getElementById('patient-name').value.trim();
  const dob = document.getElementById('patient-dob').value;
  if (!name || !dob) { showToast('Complete required fields.', 'error'); return; }
  state.patient = { name, dob, sex: document.getElementById('patient-sex').value, company: document.getElementById('patient-company').value, mobile: state.mobile };
  document.getElementById('sum-patient-name').textContent = name;
  document.getElementById('sum-patient-phone').textContent = state.mobile;
  updateProfileHeader(true);
  goPatientStep(4);
}

function toggleService(el) {
  el.classList.toggle('selected');
  const basicItems = document.querySelectorAll('.service-item[data-basic="true"]');
  basic5On = Array.from(basicItems).every(i => i.classList.contains('selected'));
  if(basic5On) { document.getElementById('basic5-banner').classList.add('active'); document.getElementById('basic5-toggle').classList.add('on'); }
  else { document.getElementById('basic5-banner').classList.remove('active'); document.getElementById('basic5-toggle').classList.remove('on'); }
  updateSummary();
}

function toggleBasic5() {
  basic5On = !basic5On;
  const banner = document.getElementById('basic5-banner');
  const toggle = document.getElementById('basic5-toggle');
  if (basic5On) { banner.classList.add('active'); toggle.classList.add('on'); } 
  else { banner.classList.remove('active'); toggle.classList.remove('on'); }
  document.querySelectorAll('.service-item[data-basic="true"]').forEach(item => {
    if (basic5On) item.classList.add('selected'); else item.classList.remove('selected');
  });
  updateSummary();
}

function filterServices(btn, cat) {
  document.querySelectorAll('.service-tab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.service-item').forEach(item => {
    item.style.display = (cat === 'all' || item.getAttribute('data-cat') === cat) ? '' : 'none';
  });
}

function updateSummary() {
  const items = document.querySelectorAll('.service-item');
  let total = 0, rows = '';
  state.selectedServiceIds = [];
  state.selectedServiceNames = [];
  items.forEach(el => {
    if (el.classList.contains('selected')) {
      const id = el.getAttribute('data-id');
      const name = el.getAttribute('data-name');
      const price = parseInt(el.getAttribute('data-price'), 10);
      total += price;
      state.selectedServiceIds.push(id);
      state.selectedServiceNames.push(name);
      rows += `<div class="summary-item"><span class="summary-item-name">${name}</span><span class="summary-item-price">₱${price}</span></div>`;
    }
  });
  document.getElementById('summary-items').innerHTML = rows;
  document.getElementById('summary-empty').style.display = rows ? 'none' : 'block';
  document.getElementById('summary-total').textContent = '₱' + total;
}

function confirmBooking() {
  if (!state.patient) { showToast('Complete profile first.', 'error'); return; }
  if (state.selectedServiceIds.length === 0) { showToast('Select at least one service.', 'error'); return; }
  const datetime = document.getElementById('appt-datetime').value;
  if (!datetime) { showToast('Select date and time.', 'error'); return; }
  fetch('api/patient_book.php', {
      method: 'POST', headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ patient: state.patient, service_ids: state.selectedServiceIds, datetime: datetime })
  }).then(res => res.json()).then(data => {
      if(data.status === 'success') {
          state.queueNum = data.queue_number;
          const queueStr = String(state.queueNum).padStart(3, '0');
          document.getElementById('my-queue-num').textContent = queueStr;
          document.getElementById('my-queue-type').textContent = state.selectedServiceNames.join(', ');
          document.getElementById('appt-det-patient').textContent = state.patient.name;
          document.getElementById('appt-det-services').textContent = state.selectedServiceNames.join(', ');
          document.getElementById('appt-det-date').textContent = new Date(datetime).toLocaleString('en-PH');
          localStorage.setItem('mv_patient_session', JSON.stringify(state));
          showToast('Confirmed! Generating queue...', 'success');
          goPatientStep(5);
      } else showToast(data.message, 'error');
  }).catch(() => showToast("System Error!", 'error'));
}

function restoreQueueState() {
  updateProfileHeader(true);
  document.getElementById('sms-phone-display').textContent = state.mobile;
  document.getElementById('my-queue-num').textContent = String(state.queueNum).padStart(3, '0');
  document.getElementById('my-queue-type').textContent = state.selectedServiceNames.join(', ');
  document.getElementById('appt-det-patient').textContent = state.patient.name;
  document.getElementById('appt-det-services').textContent = state.selectedServiceNames.join(', ');
  goPatientStep(5);
}

function cancelQueue() {
  if (confirm('Cancel and sign out?')) {
    state.queueNum = null;
    localStorage.removeItem('mv_patient_session');
    window.location.reload();
  }
}

function setupOTPInputs() {
  const boxes = document.querySelectorAll('.otp-box');
  boxes.forEach((box, i) => {
    box.addEventListener('input', () => {
      box.value = box.value.replace(/\D/g, '');
      if (box.value && i < boxes.length - 1) boxes[i + 1].focus();
    });
    box.addEventListener('keydown', e => {
      if (e.key === 'Backspace' && !box.value && i > 0) boxes[i - 1].focus();
    });
  });
}

document.addEventListener('DOMContentLoaded', initApp);