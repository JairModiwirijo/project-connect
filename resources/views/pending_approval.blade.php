<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BizPortal — Pending Approval</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
  </head>
  <body class="pg-pending">

    <!-- TOPBAR -->
    <header class="topbar">
      <div class="brand-mark">
        <div class="logo-glyph">
          <img src="{{ asset('images/logo.png') }}" alt="BizPortal" onerror="this.style.display='none'" />
        </div>
        BizPortal
      </div>
      <div class="account-chip">
        <div class="avatar-circle">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
          </svg>
        </div>
        <span class="name">My Account</span>
        <span class="chevron">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9"/>
          </svg>
        </span>
      </div>
    </header>

    <!-- BODY -->
    <main class="page-body">
      <div class="status-card">

        <!-- Icon -->
        <div class="brand-badge">
          <img src="{{ asset('images/logo.png') }}" alt="BizPortal"
               onerror="this.parentElement.innerHTML='<svg viewBox=\'0 0 24 24\' width=\'38\' height=\'38\' fill=\'none\' stroke=\'#2B8EC2\' stroke-width=\'1.8\'><circle cx=\'12\' cy=\'12\' r=\'10\'/><polyline points=\'12 6 12 12 16 14\'/></svg>'" />
        </div>

        <h1>Application Received</h1>

        <p class="lede">
          Thank you for registering with <strong>BizPortal</strong>.
        </p>

        <p class="body-copy">
          Your company account is under review. Our team will verify your
          details and activate your account within <strong style="color:#2B8EC2">1–2 business days</strong>.
          You'll receive an email once approved.
        </p>

        <!-- Status pill -->
        <div class="status-badge">
          <span class="dot"></span>
          Pending Review
        </div>

        <!-- Steps -->
        <div class="steps">
          <div class="step">
            <div class="step-dot done">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="20 6 9 17 4 12"/>
              </svg>
            </div>
            <div class="step-text">
              <strong>Registration submitted</strong>
              <span>Your details have been received.</span>
            </div>
          </div>
          <div class="step">
            <div class="step-dot active">2</div>
            <div class="step-text">
              <strong>Account under review</strong>
              <span>Our team is verifying your company information.</span>
            </div>
          </div>
          <div class="step">
            <div class="step-dot">3</div>
            <div class="step-text">
              <strong>Approval &amp; activation</strong>
              <span>You'll receive an email when your account is ready.</span>
            </div>
          </div>
        </div>

        <!-- Sign out -->
        <form action="/logout" method="POST">
          @csrf
          <button type="submit" class="dashboard-btn">Sign Out</button>
        </form>

        <p class="helper-note">
          Questions? Reach us at
          <a href="mailto:support@bizportal.com">support@bizportal.com</a>
        </p>

        <span class="tagline-chip">Connecting talent with opportunity</span>

      </div>
    </main>

  </body>
</html>