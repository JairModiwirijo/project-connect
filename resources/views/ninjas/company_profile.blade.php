<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Project Connect</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="pg-profile">

  <!-- TOPBAR -->
  <header class="topbar">
    <div class="logo-icon">
      <svg width="20" height="20" viewBox="0 0 40 40" fill="none">
        <polygon points="20,4 36,13 36,29 20,38 4,29 4,13" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.55)" stroke-width="1.5"/>
        <circle cx="20" cy="13" r="3.4" fill="#fff"/>
        <circle cx="10" cy="29" r="3.4" fill="#fff"/>
        <circle cx="30" cy="29" r="3.4" fill="#fff"/>
        <line x1="20" y1="13" x2="10" y2="29" stroke="#fff" stroke-width="1.5"/>
        <line x1="20" y1="13" x2="30" y2="29" stroke="#fff" stroke-width="1.5"/>
        <line x1="10" y1="29" x2="30" y2="29" stroke="#fff" stroke-width="1.5"/>
      </svg>
    </div>
    <span class="logo-text">Project Connect</span>

    <nav class="tabs">
      <a class="tab" href="/dashboard">Dashboard</a>
      <button class="tab active" data-page="company-profile">Company Profile</button>
      <button class="tab" data-page="settings">Settings</button>
    </nav>

    <div class="topbar-user">
      <div class="topbar-avatar">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
      </div>
      <span id="topbar-name">{{ $name }}</span>
      <form method="POST" action="/logout" style="margin:0;">
        @csrf
        <button type="submit" style="background:none;border:none;color:rgba(255,255,255,0.45);font-size:13px;font-family:inherit;cursor:pointer;padding:4px 8px;border-radius:5px;transition:color 0.15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.45)'">Sign out</button>
      </form>
    </div>
  </header>

  <!-- MAIN -->
  <main class="main">

    <!-- TOAST -->
    <div class="toast hidden" id="toast">
      <div class="toast-icon" id="toast-icon">&#10003;</div>
      <span class="toast-msg" id="toast-msg"></span>
      <button class="toast-close" onclick="hideToast()">&times;</button>
    </div>

    <!-- DASHBOARD PAGE -->
    <div id="page-dashboard" class="page">
      <div class="page-header">
        <h1>Dashboard</h1>
        <p>Welcome back, <span id="dash-company-name">{{ $name }}</span>.</p>
      </div>
      <div class="stats-grid">
        <div class="stat-card">
          <p class="stat-label">Profile Views</p>
          <p class="stat-value purple">1,284</p>
          <p class="stat-sub">&uarr; 12% this month</p>
        </div>
        <div class="stat-card">
          <p class="stat-label">Student Connections</p>
          <p class="stat-value green">94</p>
          <p class="stat-sub">&uarr; 5 this week</p>
        </div>
        <div class="stat-card">
          <p class="stat-label">Profile Completeness</p>
          <p class="stat-value pink">87%</p>
          <p class="stat-sub">Add social links to reach 100%</p>
        </div>
      </div>
      <div class="dash-bottom">
        <div class="dash-card">
          <h2>Recent Activity</h2>
          <div class="activity-item"><span class="dot purple"></span><div><p>Profile updated by admin</p><small>2 hours ago</small></div></div>
          <div class="activity-item"><span class="dot green"></span><div><p>47 students viewed your profile</p><small>Yesterday</small></div></div>
          <div class="activity-item"><span class="dot pink"></span><div><p>New connection from Sarah M.</p><small>2 days ago</small></div></div>
          <div class="activity-item"><span class="dot amber"></span><div><p>Profile approved by platform</p><small>1 week ago</small></div></div>
        </div>
        <div class="dash-card">
          <h2>Profile Summary</h2>
          <div class="summary-row"><small>Company</small><span id="dash-summary-name">{{ $name }}</span></div>
          <div class="summary-row"><small>Location</small><span id="dash-summary-location">{{ $location ?: 'Not set' }}</span></div>
          <div class="summary-row"><small>Email</small><span id="dash-summary-email">{{ $email }}</span></div>
          <div class="summary-row"><small>Website</small><span id="dash-summary-website">{{ $website ?: 'Not set' }}</span></div>
        </div>
      </div>
    </div>

    <!-- COMPANY PROFILE PAGE -->
    <div id="page-company-profile" class="page active">
      <div class="page-header">
        <h1>Company Profile</h1>
        <p>Manage how your company appears to students.</p>
      </div>
      <div class="profile-layout">

        <!-- FORM -->
        <div class="form-card">
          <div class="field-group">
            <label>Company Name <span class="req">*</span></label>
            <input type="text" id="f-name" value="{{ $name }}" oninput="syncPreview()" />
            <span class="field-hint">Enter your company's official name.</span>
            <span class="field-error hidden" id="err-name">Company name is required.</span>
          </div>

          <div class="field-group">
            <label>Logo <span class="req">*</span></label>
            <div class="logo-row">
              <div class="logo-thumb" id="logo-thumb">
                <svg width="42" height="42" viewBox="0 0 40 40" fill="none">
                  <polygon points="20,5 35,13 35,29 20,37 5,29 5,13" fill="#ede9fe" stroke="#6c5ce7" stroke-width="1.5"/>
                  <circle cx="20" cy="14" r="3.5" fill="#6c5ce7"/>
                  <circle cx="11" cy="28" r="3.5" fill="#6c5ce7"/>
                  <circle cx="29" cy="28" r="3.5" fill="#6c5ce7"/>
                  <line x1="20" y1="14" x2="11" y2="28" stroke="#6c5ce7" stroke-width="1.5"/>
                  <line x1="20" y1="14" x2="29" y2="28" stroke="#6c5ce7" stroke-width="1.5"/>
                  <line x1="11" y1="28" x2="29" y2="28" stroke="#6c5ce7" stroke-width="1.5"/>
                </svg>
              </div>
              <div>
                <div class="logo-btns">
                  <button class="btn-outline" onclick="document.getElementById('logo-input').click()">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    Change Logo
                  </button>
                  <button class="btn-danger" id="remove-logo-btn" onclick="removeLogo()" style="display:none">Remove</button>
                </div>
                <span class="field-hint">JPG, PNG or SVG. Max size 2MB.</span>
                <input type="file" id="logo-input" accept="image/*" style="display:none" onchange="handleLogo(this)" />
              </div>
            </div>
          </div>

          <div class="field-group">
            <label>Description <span class="req">*</span></label>
            <textarea id="f-desc" maxlength="500" oninput="syncPreview(); updateCount()">{{ $desc }}</textarea>
            <div class="field-hint-row">
              <span class="field-hint">Help students learn more about your company.</span>
              <span class="char-count" id="char-count">0 / 500</span>
            </div>
            <span class="field-error hidden" id="err-desc">Description is required.</span>
          </div>

          <p class="section-label">Contact Details</p>
          <div class="contact-grid">
            <div class="field-group">
              <label>Email <span class="req">*</span></label>
              <input type="email" id="f-email" value="{{ $email }}" oninput="syncPreview()" />
              <span class="field-error hidden" id="err-email">Enter a valid email.</span>
            </div>
            <div class="field-group">
              <label>Phone <span class="req">*</span></label>
              <input type="text" id="f-phone" value="{{ $phone }}" oninput="syncPreview()" />
              <span class="field-error hidden" id="err-phone">Phone is required.</span>
            </div>
          </div>

          <div class="field-group">
            <label>Website</label>
            <input type="text" id="f-website" value="{{ $website }}" oninput="syncPreview()" />
          </div>

          <div class="field-group">
            <label>Location</label>
            <input type="text" id="f-location" value="{{ $location }}" oninput="syncPreview()" />
          </div>

          <div class="form-footer">
            <span class="req-note"><span class="req">*</span> Required fields</span>
            <div class="btn-row">
              <button class="btn-reset" onclick="resetForm()">Reset</button>
              <button class="btn-save" onclick="saveProfile()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Save Changes
              </button>
            </div>
          </div>
        </div>

        <!-- PREVIEW -->
        <div class="preview-col">
          <div class="preview-card">
            <div class="preview-label">Preview <span>(Visible to Students)</span></div>
            <div class="preview-hero"></div>
            <div class="preview-badge-wrap">
              <div class="preview-logo-badge" id="preview-logo-badge">
                <svg width="36" height="36" viewBox="0 0 40 40" fill="none">
                  <polygon points="20,5 35,13 35,29 20,37 5,29 5,13" fill="#ede9fe" stroke="#6c5ce7" stroke-width="1.5"/>
                  <circle cx="20" cy="14" r="3.5" fill="#6c5ce7"/>
                  <circle cx="11" cy="28" r="3.5" fill="#6c5ce7"/>
                  <circle cx="29" cy="28" r="3.5" fill="#6c5ce7"/>
                  <line x1="20" y1="14" x2="11" y2="28" stroke="#6c5ce7" stroke-width="1.5"/>
                  <line x1="20" y1="14" x2="29" y2="28" stroke="#6c5ce7" stroke-width="1.5"/>
                  <line x1="11" y1="28" x2="29" y2="28" stroke="#6c5ce7" stroke-width="1.5"/>
                </svg>
              </div>
            </div>
            <div class="preview-body">
              <h2 class="preview-name" id="preview-name">{{ $name }}</h2>
              <div class="preview-meta">
                <div class="meta-row">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  <span id="preview-location">{{ $location }}</span>
                </div>
                <div class="meta-row">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                  <span id="preview-email">{{ $email }}</span>
                </div>
                <div class="meta-row">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                  <span id="preview-website">{{ $website }}</span>
                </div>
                <div class="meta-row">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.56 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.16 6.16l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                  <span id="preview-phone">{{ $phone }}</span>
                </div>
              </div>
              <div class="divider"></div>
              <h3>About Us</h3>
              <p class="preview-about" id="preview-about">{{ $desc }}</p>
              <div class="divider"></div>
              <h3>Connect With Us</h3>
              <div class="social-icons">
                <div class="social-btn linkedin" title="LinkedIn">in</div>
                <div class="social-btn twitter" title="Twitter/X">&#120143;</div>
                <div class="social-btn web" title="Website">&#127760;</div>
              </div>
            </div>
          </div>
          <div class="notice-card">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#6c5ce7" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            <p>Changes you save will be immediately visible to students across the platform.</p>
          </div>
        </div>

      </div>
    </div>

    <!-- SETTINGS PAGE -->
    <div id="page-settings" class="page">
      <div class="page-header">
        <h1>Settings</h1>
        <p>Manage your account preferences and notifications.</p>
      </div>
      <div class="settings-section">
        <h2>Notifications</h2>
        <div class="setting-row">
          <div><p class="setting-label">Platform notifications</p><p class="setting-desc">Receive alerts when students view or connect with your profile.</p></div>
          <div class="toggle active" data-key="notifications" onclick="toggleSetting(this)"><div class="toggle-knob"></div></div>
        </div>
        <div class="setting-row">
          <div><p class="setting-label">Student email updates</p><p class="setting-desc">Get an email when a student sends you a message.</p></div>
          <div class="toggle" data-key="student-emails" onclick="toggleSetting(this)"><div class="toggle-knob"></div></div>
        </div>
        <div class="setting-row">
          <div><p class="setting-label">Weekly digest</p><p class="setting-desc">A weekly summary of your profile activity.</p></div>
          <div class="toggle active" data-key="weekly-digest" onclick="toggleSetting(this)"><div class="toggle-knob"></div></div>
        </div>
      </div>
      <div class="settings-section">
        <h2>Privacy &amp; Security</h2>
        <div class="setting-row">
          <div><p class="setting-label">Profile visibility</p><p class="setting-desc">Allow students to find and view your company profile.</p></div>
          <div class="toggle active" data-key="profile-visible" onclick="toggleSetting(this)"><div class="toggle-knob"></div></div>
        </div>
        <div class="setting-row">
          <div><p class="setting-label">Two-factor authentication</p><p class="setting-desc">Add an extra layer of security to your account.</p></div>
          <div class="toggle" data-key="2fa" onclick="toggleSetting(this)"><div class="toggle-knob"></div></div>
        </div>
      </div>
      <div class="settings-save-row">
        <button class="btn-save" onclick="saveSettings()">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
          Save Settings
        </button>
      </div>
    </div>

  </main>

  <script>
    var INIT_LOGO_URL = @json($logoUrl);
  </script>
  <script src="{{ asset('js/scripts.js') }}"></script>
</body>
</html>