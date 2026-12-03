<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BizPortal — Create Company Account</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
  </head>
  <body class="pg-registration">
    <div class="page">
      <div class="shell">
        <!-- LEFT: FORM -->
        <div class="form-side">
          <div class="brand-mark">
            <span class="logo-glyph">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                <path
                  d="M3 21V8.5L12 3L21 8.5V21H14V14H10V21H3Z"
                  fill="white"
                />
              </svg>
            </span>
            BizPortal
          </div>

          <div class="form-header">
            <h1>Verify Company</h1>
            <p>Fill in the details below to verify your company.</p>
          </div>

          <form id="verifyForm" onsubmit="handleVerify(event)">
            <div class="form-row single">
              <div class="field">
                <label for="companyName">Company name</label>
                <input
                  type="text"
                  id="companyName"
                  name="company_name"
                  placeholder="Enter company name"
                  required
                />
              </div>
            </div>

            <div class="form-row single">
              <div class="field">
                <label for="companyEmail">Company email</label>
                <input
                  type="email"
                  id="companyEmail"
                  name="company_email"
                  placeholder="Enter company email"
                  required
                />
              </div>
            </div>

            <div class="form-row single">
              <div class="field">
                <label for="companyAddress">Company address</label>
                <input
                  type="text"
                  id="companyAddress"
                  name="address"
                  placeholder="Enter company address"
                  required
                />
              </div>
            </div>

            <div class="form-row single">
              <div class="field">
                <label for="city">City</label>
                <input type="text" id="city" name="city" placeholder="Enter city" required />
              </div>
            </div>

            <div class="form-row single">
              <div class="field">
                <label for="companyDescription">Company description</label>
                <textarea
                  id="companyDescription"
                  name="description"
                  placeholder="Describe your company, its services, and what it does..."
                  required
                ></textarea>
              </div>
            </div>

            <div class="form-row single">
              <div class="field">
                <label for="website">
                  Website <span class="optional-tag">(optional)</span>
                </label>
                <input type="text" id="website" name="website" placeholder="Enter website" />
              </div>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">Verify Company</button>
          </form>
        </div>

        <!-- RIGHT: PROMO ILLUSTRATION -->
        <div class="promo-side">
          <div class="illustration">
            <svg viewBox="0 0 200 220" fill="none" xmlns="http://www.w3.org/2000/svg">
              <ellipse cx="100" cy="205" rx="78" ry="9" fill="#2563EB" opacity="0.07" />
              <rect x="55" y="40" width="90" height="155" rx="6" fill="#2563EB" />
              <rect x="55" y="40" width="90" height="155" rx="6" fill="url(#bldgGrad)" />
              <rect x="68" y="58" width="16" height="16" rx="2" fill="#EFF6FF" />
              <rect x="92" y="58" width="16" height="16" rx="2" fill="#EFF6FF" />
              <rect x="116" y="58" width="16" height="16" rx="2" fill="#EFF6FF" />
              <rect x="68" y="84" width="16" height="16" rx="2" fill="#EFF6FF" opacity="0.85" />
              <rect x="92" y="84" width="16" height="16" rx="2" fill="#EFF6FF" opacity="0.85" />
              <rect x="116" y="84" width="16" height="16" rx="2" fill="#EFF6FF" opacity="0.85" />
              <rect x="68" y="110" width="16" height="16" rx="2" fill="#EFF6FF" opacity="0.7" />
              <rect x="92" y="110" width="16" height="16" rx="2" fill="#EFF6FF" opacity="0.7" />
              <rect x="116" y="110" width="16" height="16" rx="2" fill="#EFF6FF" opacity="0.7" />
              <rect x="68" y="136" width="16" height="16" rx="2" fill="#EFF6FF" opacity="0.55" />
              <rect x="92" y="136" width="16" height="16" rx="2" fill="#EFF6FF" opacity="0.55" />
              <rect x="116" y="136" width="16" height="16" rx="2" fill="#EFF6FF" opacity="0.55" />
              <rect x="88" y="165" width="24" height="30" rx="2" fill="#1D4ED8" />
              <rect x="20" y="100" width="26" height="95" rx="5" fill="#60A5FA" />
              <rect x="28" y="115" width="10" height="10" rx="1.5" fill="#EFF6FF" opacity="0.8" />
              <rect x="28" y="135" width="10" height="10" rx="1.5" fill="#EFF6FF" opacity="0.65" />
              <rect x="28" y="155" width="10" height="10" rx="1.5" fill="#EFF6FF" opacity="0.5" />
              <rect x="154" y="120" width="22" height="75" rx="5" fill="#93C5FD" />
              <rect x="161" y="133" width="9" height="9" rx="1.5" fill="#EFF6FF" opacity="0.8" />
              <rect x="161" y="151" width="9" height="9" rx="1.5" fill="#EFF6FF" opacity="0.6" />
              <circle cx="170" cy="60" r="13" fill="#BBF7D0" opacity="0.6" />
              <circle cx="25" cy="75" r="8" fill="#BFDBFE" opacity="0.7" />
              <defs>
                <linearGradient id="bldgGrad" x1="55" y1="40" x2="145" y2="195" gradientUnits="userSpaceOnUse">
                  <stop stop-color="#3B82F6" />
                  <stop offset="1" stop-color="#1E40AF" />
                </linearGradient>
              </defs>
            </svg>
          </div>
          <h2>Join Our Platform</h2>
          <p>
            Verify your company and give students the opportunity to gain hands-on experience by working on real business assignments.
          </p>
        </div>
      </div>
    </div>
    <div class="toast" id="toast"></div>

    <script src="{{ asset('js/scripts.js') }}"></script>
  </body>
</html>
