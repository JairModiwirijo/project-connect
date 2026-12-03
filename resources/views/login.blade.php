<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Project Connect — Sign In</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    /* ── Login page specific styles ── */
    .pg-login {
      background: #f5f5f7;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Topbar (identical to other pages, no nav tabs) */
    .pg-login .topbar {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 14px 28px;
      background: #16172b;
      border-bottom: 1px solid rgba(255,255,255,0.07);
    }
    .pg-login .logo-icon {
      width: 36px; height: 36px;
      background: #6c5ce7;
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .pg-login .logo-text {
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      letter-spacing: -0.01em;
    }

    /* Centered card */
    .login-wrap {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 16px;
    }

    .login-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 14px;
      padding: 40px 36px;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 4px 24px rgba(0,0,0,0.06);
    }

    .login-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 28px;
    }
    .login-brand-icon {
      width: 40px; height: 40px;
      background: #6c5ce7;
      border-radius: 9px;
      display: flex; align-items: center; justify-content: center;
    }
    .login-brand-name {
      font-size: 18px;
      font-weight: 600;
      color: #1a1a2e;
      letter-spacing: -0.01em;
    }

    .login-heading {
      font-size: 22px;
      font-weight: 600;
      color: #1a1a2e;
      margin-bottom: 4px;
    }
    .login-sub {
      font-size: 14px;
      color: #6b7280;
      margin-bottom: 28px;
    }

    /* Error alert */
    .login-error {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      background: #fff0f4;
      border: 1px solid #f8b4c8;
      border-radius: 8px;
      padding: 12px 14px;
      margin-bottom: 20px;
      font-size: 14px;
      color: #b91c1c;
    }
    .login-error svg { flex-shrink: 0; margin-top: 1px; }
    .login-error.hidden { display: none; }

    /* Field groups */
    .login-field { margin-bottom: 16px; }
    .login-field label {
      display: block;
      font-size: 12px;
      font-weight: 500;
      color: #374151;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      margin-bottom: 6px;
    }
    .login-field input {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      font-size: 15px;
      font-family: inherit;
      color: #1a1a2e;
      background: #fff;
      transition: border-color 0.15s, box-shadow 0.15s;
      outline: none;
    }
    .login-field input:focus {
      border-color: #6c5ce7;
      box-shadow: 0 0 0 3px rgba(108,92,231,0.12);
    }
    .login-field input.invalid {
      border-color: #e84393;
    }
    .login-field .field-error {
      font-size: 12px;
      color: #e84393;
      margin-top: 5px;
      display: none;
    }
    .login-field .field-error.show { display: block; }

    /* Password row */
    .password-label-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 6px;
    }
    .password-label-row label {
      font-size: 12px;
      font-weight: 500;
      color: #374151;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      margin-bottom: 0;
    }
    .forgot-link {
      font-size: 12px;
      color: #6c5ce7;
      text-decoration: none;
    }
    .forgot-link:hover { text-decoration: underline; }

    /* Password input wrapper */
    .pw-wrap { position: relative; }
    .pw-wrap input { padding-right: 42px; }
    .pw-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      color: #9ca3af;
      padding: 0;
      display: flex;
      align-items: center;
    }
    .pw-toggle:hover { color: #6c5ce7; }

    /* Submit button */
    .btn-login {
      width: 100%;
      padding: 11px;
      background: #6c5ce7;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 500;
      font-family: inherit;
      cursor: pointer;
      margin-top: 8px;
      transition: background 0.15s, transform 0.1s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    .btn-login:hover { background: #5a4bd1; }
    .btn-login:active { transform: scale(0.98); }
    .btn-login:disabled { background: #a29bfe; cursor: not-allowed; }

    /* Divider */
    .login-divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 22px 0;
      color: #d1d5db;
      font-size: 13px;
    }
    .login-divider::before,
    .login-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #e5e7eb;
    }

    /* Register link */
    .login-footer {
      text-align: center;
      font-size: 14px;
      color: #6b7280;
      margin-top: 20px;
    }
    .login-footer a {
      color: #6c5ce7;
      text-decoration: none;
      font-weight: 500;
    }
    .login-footer a:hover { text-decoration: underline; }

    /* Spinner */
    @keyframes spin { to { transform: rotate(360deg); } }
    .spinner {
      width: 16px; height: 16px;
      border: 2px solid rgba(255,255,255,0.4);
      border-top-color: #fff;
      border-radius: 50%;
      animation: spin 0.7s linear infinite;
      display: none;
    }
    .btn-login.loading .spinner { display: block; }
    .btn-login.loading .btn-label { opacity: 0.7; }
  </style>
</head>
<body class="pg-login">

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
  </header>

  <!-- MAIN -->
  <div class="login-wrap">
    <div class="login-card">

      <!-- Brand mark inside card -->
      <div class="login-brand">
        <div class="login-brand-icon">
          <svg width="22" height="22" viewBox="0 0 40 40" fill="none">
            <polygon points="20,4 36,13 36,29 20,38 4,29 4,13" fill="rgba(255,255,255,0.15)" stroke="rgba(255,255,255,0.7)" stroke-width="1.5"/>
            <circle cx="20" cy="13" r="3.4" fill="#fff"/>
            <circle cx="10" cy="29" r="3.4" fill="#fff"/>
            <circle cx="30" cy="29" r="3.4" fill="#fff"/>
            <line x1="20" y1="13" x2="10" y2="29" stroke="#fff" stroke-width="1.5"/>
            <line x1="20" y1="13" x2="30" y2="29" stroke="#fff" stroke-width="1.5"/>
            <line x1="10" y1="29" x2="30" y2="29" stroke="#fff" stroke-width="1.5"/>
          </svg>
        </div>
        <span class="login-brand-name">Project Connect</span>
      </div>

      <h1 class="login-heading">Welcome back</h1>
      <p class="login-sub">Sign in to your company account.</p>

      <!-- Error message -->
      <div class="login-error hidden" id="loginError">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <span id="loginErrorMsg">Invalid email or password.</span>
      </div>

      <!-- Server-side error (from redirect back) -->
      @if(session('error'))
        <div class="login-error" id="serverError">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          <span>{{ session('error') }}</span>
        </div>
      @endif

      <!-- Email -->
      <div class="login-field">
        <label for="email">Email address</label>
        <input
          type="email"
          id="email"
          placeholder="you@company.com"
          autocomplete="email"
          value="{{ old('email') }}"
        />
        <div class="field-error" id="err-email">Enter a valid email address.</div>
      </div>

      <!-- Password -->
      <div class="login-field">
        <div class="password-label-row">
          <label for="password">Password</label>
          <a href="#" class="forgot-link">Forgot password?</a>
        </div>
        <div class="pw-wrap">
          <input
            type="password"
            id="password"
            placeholder="••••••••"
            autocomplete="current-password"
          />
          <button type="button" class="pw-toggle" id="pwToggle" aria-label="Toggle password visibility">
            <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
        <div class="field-error" id="err-password">Password is required.</div>
      </div>

      <!-- Submit -->
      <button class="btn-login" id="loginBtn" onclick="handleLogin()">
        <div class="spinner"></div>
        <span class="btn-label">Sign in</span>
      </button>

      <div class="login-divider">or</div>

      <div class="login-footer">
        Don't have an account? <a href="/verify">Register your company</a>
      </div>

    </div>
  </div>

  <script>
    var eyeOpen = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    var eyeClosed = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>';

    var pwShown = false;
    document.getElementById('pwToggle').addEventListener('click', function() {
      var inp = document.getElementById('password');
      pwShown = !pwShown;
      inp.type = pwShown ? 'text' : 'password';
      document.getElementById('eyeIcon').innerHTML = pwShown ? eyeClosed : eyeOpen;
    });

    function showFieldError(id, show) {
      var inp = document.getElementById(id);
      var err = document.getElementById('err-' + id);
      if (inp) inp.classList.toggle('invalid', show);
      if (err) err.classList.toggle('show', show);
    }

    function handleLogin() {
      var email    = document.getElementById('email').value.trim();
      var password = document.getElementById('password').value;
      var emailRe  = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      var emailErr = !email || !emailRe.test(email);
      var passErr  = !password;

      showFieldError('email',    emailErr);
      showFieldError('password', passErr);
      if (emailErr || passErr) return;

      // Hide previous errors
      document.getElementById('loginError').classList.add('hidden');

      var btn = document.getElementById('loginBtn');
      btn.disabled = true;
      btn.classList.add('loading');
      btn.querySelector('.btn-label').textContent = 'Signing in…';

      var formData = new FormData();
      formData.append('email',    email);
      formData.append('password', password);
      formData.append('_token',   document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

      fetch('/login', { method: 'POST', body: formData })
        .then(function(r) {
          // Laravel redirects on success — follow the redirect
          if (r.redirected) {
            window.location.href = r.url;
            return;
          }
          return r.json();
        })
        .then(function(data) {
          if (!data) return; // redirected, nothing to do
          if (data.success) {
            window.location.href = data.redirect || '/dashboard';
          } else {
            var errEl = document.getElementById('loginError');
            document.getElementById('loginErrorMsg').textContent = data.error || 'Invalid email or password.';
            errEl.classList.remove('hidden');
            btn.disabled = false;
            btn.classList.remove('loading');
            btn.querySelector('.btn-label').textContent = 'Sign in';
          }
        })
        .catch(function() {
          var errEl = document.getElementById('loginError');
          document.getElementById('loginErrorMsg').textContent = 'Network error. Please try again.';
          errEl.classList.remove('hidden');
          btn.disabled = false;
          btn.classList.remove('loading');
          btn.querySelector('.btn-label').textContent = 'Sign in';
        });
    }

    // Allow Enter key to submit
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') handleLogin();
    });
  </script>
</body>
</html>
