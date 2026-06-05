<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | Login</title>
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

    .auth-brand .logo {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1rem;
    }

    .auth-brand .logo-box {
      width: 32px;
      height: 32px;
      background: #6366f1;
      border-radius: 6px;
    }

    .auth-brand .logo-text {
      font-weight: 600;
      font-size: 0.9rem;
      color: #6366f1;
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

    .form-group label {
      font-weight: 500;
      color: #1b1b1b;
      font-size: 0.9rem;
    }

    .form-group input {
      padding: 0.75rem 1rem;
      border: 1px solid #e0e0e0;
      border-radius: 6px;
      font-size: 0.95rem;
      color: #1b1b1b;
      background: #f9f9f9;
      transition: border-color 0.2s, background-color 0.2s;
    }

    .form-group input::placeholder {
      color: #999;
    }

    .form-group input:focus {
      outline: none;
      border-color: #6366f1;
      background: white;
    }

    .auth-footer-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 0.9rem;
    }

    .checkbox-label {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      cursor: pointer;
      color: #1b1b1b;
      font-weight: 500;
    }

    .checkbox-label input {
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: #6366f1;
    }

    .auth-footer-row a {
      color: #6366f1;
      text-decoration: none;
      font-weight: 500;
      transition: opacity 0.2s;
    }

    .auth-footer-row a:hover {
      opacity: 0.8;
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
      content: '';
      display: inline-block;
      width: 24px;
      height: 24px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      flex-shrink: 0;
      margin-top: 2px;
      position: relative;
    }

    .auth-panel li:before {
      background: rgba(255, 255, 255, 0.3);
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
        <div class="logo">
          <div class="logo-box"></div>
          <div class="logo-text">TalentHub</div>
        </div>
        <h1 style="font-weight: 700; margin-top: 1.5rem; margin-bottom: 0.5rem;">Welcome back</h1>
        <p>Sign in to your account to continue</p>
      </div>

      <form class="auth-form" id="login-form" method="POST" action="{{ route('authenticate') }}">
        @csrf
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" required />
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" placeholder="Enter your password" required />
        </div>
        <div class="auth-footer-row">
          <label class="checkbox-label">
            <span>Remember me</span>
            <input type="checkbox" name="remember" />
            <span class="checkbox-custom" aria-hidden="true"></span>
          </label>
          <a href="{{ route('forgot-password') }}">Forgot password?</a>
        </div>
        <button type="submit" class="button-primary">Sign in</button>
      </form>
      <p class="auth-alt">Don't have an account? <a href="{{ route('register') }}">Sign up</a></p>
    </div>

    <div class="auth-right">
      <div>
        <h2>Streamline Your Hiring Process</h2>
        <p style="font-size: 1rem; margin-bottom: 2rem; opacity: 0.95;">Join thousands of companies who trust TalentHub to find and hire the best talent.</p>
        <div class="auth-panel">
          <ul>
            <li>Advanced candidate tracking</li>
            <li>Automated email campaigns</li>
            <li>Enterprise-grade security</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  
  <script src="/js/script.js"></script>
</body>
</html>
