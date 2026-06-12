<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | Forgot Password</title>
  <link rel="stylesheet" href="/css/styles.css" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      min-height: 100vh;
      display: flex;
    }

    .auth-shell {
      display: grid;
      grid-template-columns: 1fr 1fr;
      width: 100%;
      min-height: 100vh;
    }

    .auth-left {
      background: #ffffff;
      padding: 3rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .auth-right {
      background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
      padding: 3rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: flex-start;
      color: white;
    }

    .auth-brand {
      margin-bottom: 2rem;
      display: flex;
      flex-direction: column;
      gap: 0;
    }

    .auth-brand h1 {
      font-size: 1.875rem;
      font-weight: 700;
      color: #1b1b1b;
      margin-bottom: 0.5rem;
      margin-top: 0;
    }

    .auth-brand p {
      color: #666;
      font-size: 0.9rem;
      margin: 0;
    }

    .auth-form {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
      margin-bottom: 1.5rem;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    .auth-form label {
      font-weight: 500;
      color: #1b1b1b;
      font-size: 0.9rem;
    }

    .auth-form input {
      padding: 0.75rem 1rem;
      border: 1px solid #e0e0e0;
      border-radius: 6px;
      font-size: 0.95rem;
      color: #1b1b1b;
      background: #f9f9f9;
      transition: border-color 0.2s, background-color 0.2s;
    }

    .auth-form input::placeholder {
      color: #999;
    }

    .auth-form input:focus {
      outline: none;
      border-color: #6366f1;
      background: white;
    }

    .form-help-text {
      font-size: 0.85rem;
      color: #666;
      margin: -0.75rem 0 0 0;
    }

    .button-primary {
      background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
      color: white;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      transition: opacity 0.2s, transform 0.2s;
    }

    .button-primary:hover {
      opacity: 0.9;
      transform: translateY(-1px);
    }

    .auth-alt {
      color: #666;
      text-align: center;
      font-size: 0.9rem;
    }

    .auth-alt a {
      color: #6366f1;
      text-decoration: none;
      font-weight: 600;
    }

    .auth-alt a:hover {
      text-decoration: underline;
    }

    .auth-right h2 {
      font-size: 1.875rem;
      font-weight: 600;
      margin-bottom: 1.5rem;
      line-height: 1.2;
    }

    .auth-panel ul {
      list-style: none;
    }

    .auth-panel li {
      display: flex;
      align-items: flex-start;
      gap: 1rem;
      margin-bottom: 1.25rem;
      font-size: 1rem;
      line-height: 1.5;
    }

    .auth-panel li:before {
      content: '✓';
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 24px;
      height: 24px;
      background: rgba(255, 255, 255, 0.3);
      border-radius: 50%;
      flex-shrink: 0;
      color: white;
      font-weight: bold;
      font-size: 0.85rem;
    }

    @media (max-width: 768px) {
      .auth-shell {
        grid-template-columns: 1fr;
      }

      .auth-right {
        display: none;
      }

      .auth-left {
        padding: 2rem;
      }
    }
  </style>
</head>
<body>
  <div class="auth-shell">
    <div class="auth-left">
      <div class="auth-brand">
        <h1>Reset your password</h1>
        <p>Enter your email address and we'll send you a link to reset your password.</p>
      </div>
      <form class="auth-form" id="forgot-password-form">
        <div class="form-group">
          <p><b>Email address</b></p>
          <input type="email" name="email" placeholder="you@company.com" required />
        </div>
        <p class="form-help-text">We'll send a password reset link to this email address.</p>
        <button type="submit" class="button-primary">Send reset link</button>
      </form>
      <p class="auth-alt"><a href="{{ route('login') }}">Back to sign in</a></p>
    </div>

    <div class="auth-right">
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
  <script src="/js/script.js"></script>
</body>
</html>
