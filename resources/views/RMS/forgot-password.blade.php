<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | Forgot Password</title>
  <link rel="stylesheet" href="/css/styles.css" />
</head>
<body>
  <div class="auth-shell">
    <div class="auth-card auth-left">
      <div class="auth-brand">
        <div class="auth-logo"></div>
        <div>
          <p class="eyebrow">TalentHub RMS</p>
          <h1>Reset your password</h1>
          <p>Enter your email address and we'll send you a link to reset your password.</p>
        </div>
      </div>
      <form class="auth-form" id="forgot-password-form">
        <label>
          Email address
          <input type="email" name="email" placeholder="you@company.com" required />
        </label>
        <p class="form-help-text">We'll send a password reset link to this email address.</p>
        <button type="submit" class="button button-primary">Send reset link</button>
      </form>
      <p class="auth-alt"><a href="login">Back to sign in</a></p>
    </div>

    <div class="auth-card auth-right">
      <div class="auth-panel">
        <h2>Password reset features</h2>
        <ul>
          <li>Secure email verification</li>
          <li>Time-limited reset tokens</li>
          <li>Strong password requirements</li>
          <li>Email confirmation of reset</li>
        </ul>
      </div>
    </div>
  </div>
  <script src="script.js"></script>
</body>
</html>
