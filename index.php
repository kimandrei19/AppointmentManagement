<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>M.V. Masangkay X-Ray & Laboratory Clinic</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <nav class="top-nav">
    <div class="nav-container">
      <div class="nav-brand" onclick="goPatientStep(0)" style="cursor:pointer;">
        <div class="nav-logo">
          <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3M9 7h1m-1 4h1m4-4h1m-1 4h1M9 21v-3.5a.5.5 0 01.5-.5h5a.5.5 0 01.5.5V21" /></svg>
        </div>
        <div class="nav-brand-text">
          <div class="clinic-title">M.V. Masangkay Clinic</div>
          <div class="clinic-sub">X-Ray & Laboratory</div>
        </div>
      </div>
      <div class="nav-right">
        <button class="profile-btn" onclick="toggleDropdown()">
          <div class="profile-avatar" id="profile-avatar-initial">?</div>
          <span id="profile-btn-label">Login / Register</span>
          <svg id="profile-dropdown-icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6" /></svg>
        </button>
        <div class="dropdown-menu" id="dropdown-menu">
          <div class="dropdown-item" id="dd-login-item" onclick="goPatientStep(1); closeDropdown()"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" /></svg> Book / Login</div>
          <div class="dropdown-item" id="dd-profile-item" style="display:none;" onclick="goPatientStep(3); closeDropdown()"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4" /><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" /></svg> My Profile</div>
          <div class="dropdown-item" id="dd-booking-item" style="display:none;" onclick="goPatientStep(4); closeDropdown()"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" /><path d="M16 2v4M8 2v4M3 10h18" /></svg> Services & Booking</div>
          <div class="dropdown-item" id="dd-queue-item" style="display:none;" onclick="goPatientStep(5); closeDropdown()"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4" /><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11" /></svg> Track Queue</div>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item admin-link" href="admin/login.php"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /></svg> Admin Portal</a>
          <div class="dropdown-item text-danger" id="dd-logout-item" style="display:none;" onclick="cancelQueue(); closeDropdown()"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" /></svg> Sign Out</div>
        </div>
      </div>
    </div>
  </nav>

  <main class="patient-main">
    <div class="flow-bar" id="flow-bar" style="display:none;">
      <div class="flow-steps">
        <div class="flow-step" id="fstep-1"><div class="dot">1</div> Mobile</div><div class="flow-divider"></div>
        <div class="flow-step" id="fstep-2"><div class="dot">2</div> Verify</div><div class="flow-divider"></div>
        <div class="flow-step" id="fstep-3"><div class="dot">3</div> Profile</div><div class="flow-divider"></div>
        <div class="flow-step" id="fstep-4"><div class="dot">4</div> Services</div><div class="flow-divider"></div>
        <div class="flow-step" id="fstep-5"><div class="dot">5</div> Ticket</div>
      </div>
    </div>

    <div class="patient-content">
      <div class="patient-screen active" id="pstep-0">
        <div class="landing-wrap">
          <div class="landing-hero">
            <div class="badge-new">Online Booking System</div>
            <h1>Skip the waiting room.<br><span>Book online.</span></h1>
            <p>Book your laboratory tests and check-ups from anywhere. Get your queue number instantly and receive SMS alerts when it's your turn.</p>
            <div class="feature-list">
              <div class="feature-item"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg> Secure OTP Login</div>
              <div class="feature-item"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg> Full Diagnostics & X-Ray</div>
              <div class="feature-item"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg> Live SMS Queue Updates</div>
            </div>
            <div class="hero-cta">
              <button class="btn btn-primary" onclick="goPatientStep(1)">Book Appointment <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" /></svg></button>
            </div>
          </div>
          <div class="queue-preview-container">
            <div class="queue-preview">
              <div class="live-badge-wrap"><div class="live-badge"><div class="live-dot"></div> Live Clinic Queue</div></div>
              <div class="queue-preview-header">
                <div class="qlabel">Now Serving</div>
                <div class="qnum">#<span id="live-now">005</span></div>
                <div class="qbadge">CBC Screening</div>
              </div>
              <div class="queue-preview-body">
                <div class="queue-mini-stats">
                  <div class="qms"><div class="qval" id="live-waiting">9</div><div class="qlbl">Waiting</div></div>
                  <div class="qms"><div class="qval">~5m</div><div class="qlbl">Avg. Wait</div></div>
                  <div class="qms"><div class="qval" id="live-done">4</div><div class="qlbl">Done Today</div></div>
                </div>
                <p class="clinic-hours"><strong>Clinic Hours:</strong> 8:00 AM – 5:00 PM</p>
              </div>
            </div>
          </div>
        </div>
        <footer class="site-footer">
          &copy; 2026 M.V. Masangkay X-Ray & Laboratory Clinic. All rights reserved.
          <a href="admin/login.php">Admin Access</a>
        </footer>
      </div>

      <div class="patient-screen" id="pstep-1">
        <div class="center-wrapper">
          <div class="otp-card">
            <div class="card-icon"><svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2" /><path d="M12 18h.01" /></svg></div>
            <h3>Welcome</h3>
            <p class="desc">Enter your mobile number to receive a one-time password (OTP). No account creation needed.</p>
            <div class="form-group">
              <label class="form-label">Mobile Number</label>
              <div class="phone-group">
                <div class="phone-prefix">🇵🇭 +63</div>
                <input type="tel" class="form-control" id="mobile-input" placeholder="9XX XXX XXXX" maxlength="10" inputmode="numeric" />
              </div>
            </div>
            <button class="btn btn-primary btn-block" onclick="sendOTP()">Send Verification Code</button>
            <p class="disclaimer mt-16">Standard SMS rates may apply.</p>
            <button class="btn btn-outline btn-sm btn-block mt-8" onclick="goPatientStep(0)">Back to Home</button>
          </div>
        </div>
      </div>

      <div class="patient-screen" id="pstep-2">
        <div class="center-wrapper">
          <div class="otp-card">
            <div class="card-icon"><svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /></svg></div>
            <h3>Verify Identity</h3>
            <p class="desc" id="otp-sent-msg">We sent a 6-digit secure code to <br><strong id="otp-phone-display" class="text-blue">your number</strong></p>
            <div class="otp-boxes">
              <input type="text" class="otp-box" maxlength="1" inputmode="numeric" /><input type="text" class="otp-box" maxlength="1" inputmode="numeric" /><input type="text" class="otp-box" maxlength="1" inputmode="numeric" /><input type="text" class="otp-box" maxlength="1" inputmode="numeric" /><input type="text" class="otp-box" maxlength="1" inputmode="numeric" /><input type="text" class="otp-box" maxlength="1" inputmode="numeric" />
            </div>
            <button class="btn btn-primary btn-block mt-8" onclick="verifyOTP()">Verify & Continue</button>
            <p class="hint-text mt-16">Didn't get a code? <a href="#" onclick="sendOTP(); return false;">Resend</a> or <a href="#" onclick="goPatientStep(1); return false;">Change number</a></p>
          </div>
        </div>
      </div>

      <div class="patient-screen" id="pstep-3">
        <div class="center-wrapper">
          <div class="profile-card">
            <div class="step-label">Patient Record</div>
            <h2>Patient Profile</h2>
            <p>Please provide your details for accurate medical record keeping.</p>
            <div class="form-group mt-16">
              <label class="form-label">Full Name *</label>
              <input type="text" class="form-control" id="patient-name" placeholder="e.g. Juan Dela Cruz" />
            </div>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Date of Birth *</label>
                <input type="date" class="form-control" id="patient-dob" value="1994-05-12" />
              </div>
              <div class="form-group">
                <label class="form-label">Sex *</label>
                <select class="form-select" id="patient-sex">
                  <option value="male" selected>Male</option>
                  <option value="female">Female</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Company / School (Optional)</label>
              <input type="text" class="form-control" id="patient-company" placeholder="e.g. University of Santo Tomas" />
            </div>
            <div class="form-group">
              <label class="form-label">Mobile Number</label>
              <input type="text" class="form-control disabled-input" id="patient-mobile-display" readonly />
            </div>
            <div class="button-group mt-24">
              <button class="btn btn-outline" onclick="goPatientStep(2)">Back</button>
              <button class="btn btn-primary flex-1" onclick="saveProfileAndContinue()">Continue to Booking</button>
            </div>
          </div>
        </div>
      </div>

      <div class="patient-screen" id="pstep-4">
        <div class="booking-header">
          <div class="step-label">Select Services</div>
          <h2>Medical Services</h2>
          <p>Choose the tests or procedures you need. A doctor's request may be required for certain diagnostics.</p>
        </div>
        <div class="booking-layout">
          <div class="booking-panel">
            <div class="basic5-banner active" id="basic5-banner" onclick="toggleBasic5()">
              <div class="basic5-icon">⭐</div>
              <div class="basic5-info">
                <div class="b5-title">Pre-Employment Basic 5 Package</div>
                <div class="b5-sub">CBC, Urinalysis, Fecalysis, Physical Exam, Chest X-Ray</div>
              </div>
              <div class="basic5-toggle on" id="basic5-toggle"></div>
            </div>
            <div class="service-tabs">
              <button class="service-tab active" onclick="filterServices(this,'all')">All Services</button>
              <button class="service-tab" onclick="filterServices(this,'lab')">Laboratory</button>
              <button class="service-tab" onclick="filterServices(this,'diagnostic')">Diagnostics</button>
            </div>
            <div class="services-grid" id="services-grid"></div>
            <div class="extra-requests mt-24">
              <div class="form-group">
                <label class="form-label">Preferred Date & Time</label>
                <input type="datetime-local" class="form-control" id="appt-datetime" />
              </div>
            </div>
            <button class="btn btn-outline mt-16" onclick="goPatientStep(3)">Back to Profile</button>
          </div>
          <div class="booking-sidebar">
            <div class="booking-summary">
              <h4>Appointment Summary</h4>
              <div class="summary-patient" id="sum-patient-name">Patient Name</div>
              <div class="summary-phone" id="sum-patient-phone">+63 —</div>
              <div class="summary-divider"></div>
              <div class="summary-items" id="summary-items"></div>
              <div class="summary-empty" id="summary-empty">No services selected</div>
              <div class="summary-divider"></div>
              <div class="summary-total">
                <span>Total Estimated</span>
                <span id="summary-total">₱0</span>
              </div>
              <button class="btn btn-primary btn-block btn-lg mt-16" onclick="confirmBooking()">Confirm Appointment</button>
            </div>
          </div>
        </div>
      </div>

      <div class="patient-screen" id="pstep-5">
        <div class="queue-wrap">
          <div class="queue-status-banner">
            <div class="live-dot"></div> Live updates active. You may safely close this page and wait for SMS.
          </div>
          <div class="queue-main-card">
            <div class="queue-header">
              <div class="queue-label">Your Queue Number</div>
              <div class="queue-number"><span>#</span><span id="my-queue-num">000</span></div>
              <div class="queue-type-badge" id="my-queue-type">Medical Screening</div>
            </div>
            <div class="queue-metrics">
              <div class="metric"><div class="val" id="ahead-count">3</div><div class="lbl">People Ahead</div></div>
              <div class="metric"><div class="val" id="est-wait">~15m</div><div class="lbl">Est. Wait Time</div></div>
            </div>
            <div class="serving-section">
              <div class="serving-box active-serving">
                <div class="sb-label">Currently Serving</div>
                <div class="sb-number" id="now-serving-info">#005</div>
                <div class="sb-service" id="now-serving-service">CBC Screening</div>
              </div>
              <div class="serving-box">
                <div class="sb-label">Up Next</div>
                <div class="sb-number" id="up-next-val">#006</div>
                <div class="sb-service">Pending</div>
              </div>
            </div>
            <div class="sms-notification-alert">
              <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
              <p>An SMS alert will be sent to <strong id="sms-phone-display">your number</strong> when you are 3 patients away.</p>
            </div>
            <div class="queue-actions">
              <button class="btn btn-danger btn-block" onclick="cancelQueue()">Cancel Queue</button>
            </div>
          </div>
          <div class="appt-details-card mt-24">
            <h4>Appointment Record</h4>
            <table class="appt-table">
              <tr><td>Patient Name</td><td id="appt-det-patient">—</td></tr>
              <tr><td>Services Selected</td><td id="appt-det-services">—</td></tr>
              <tr><td>Schedule</td><td id="appt-det-date">—</td></tr>
              <tr><td>Status</td><td><span class="status-tag">Waiting</span></td></tr>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main>
  <div class="toast-container" id="toast-container"></div>
  <div id="dd-backdrop" class="dropdown-backdrop" onclick="closeDropdown()"></div>
  <script src="js/patient.js"></script>
</body>
</html>