<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | Register</title>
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
      padding: 3rem 4rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .auth-right {
      background: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #6366f1 100%);
      padding: 3rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: flex-start;
      color: white;
    }

    .auth-brand {
      margin-bottom: 1.5rem;
      display: flex;
      flex-direction: column;
      gap: 0;
    }

    .auth-brand .logo {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1.25rem;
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
      margin-bottom: 0.25rem;
      margin-top: 0;
    }
    .style-change-1{
      .auth-form label&{
        flex-direction: row;
      }
    }

    .auth-form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      margin-bottom: 1.25rem;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 0.4rem;
    }

    .form-group label {
      font-weight: 500;
      color: #1b1b1b;
      font-size: 0.9rem;
    }

    .input-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-wrapper .input-icon {
      position: absolute;
      left: 0.85rem;
      color: #999;
      font-size: 0.95rem;
      pointer-events: none;
    }

    .input-wrapper input,
    .input-wrapper select {
      width: 100%;
      padding: 0.7rem 1rem 0.7rem 2.5rem;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      font-size: 0.95rem;
      color: #1b1b1b;
      background: #f9f9f9;
      transition: border-color 0.2s, background-color 0.2s, box-shadow 0.2s;
      font-family: inherit;
    }

    .input-wrapper input::placeholder {
      color: #999;
    }

    .input-wrapper input:focus,
    .input-wrapper select:focus {
      outline: none;
      border-color: #6366f1;
      background: white;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.08);
    }

    .terms-row {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.85rem;
      color: #666;
      margin-top: 0.25rem;
    }
    input#terms:checked {
  /* A simple white SVG tick mark */
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white'%3E%3Cpath d='M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z'/%3E%3C/svg%3E");
  background-size: 80%;
  background-repeat: no-repeat;
  background-position: center;
  
  /* Optional: change background and border color when checked */
  background-color: #007bff; 
  border-color: #007bff;
}

    .terms-row input[type="checkbox"] {
      width: 16px;
      height: 16px;
      accent-color: #6366f1;
      cursor: pointer;
      flex-shrink: 0;
    }

    .terms-row a {
      color: #6366f1;
      text-decoration: none;
      font-weight: 600;
    }

    .terms-row a:hover {
      text-decoration: underline;
    }

    .button-primary {
      background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
      color: white;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      transition: opacity 0.2s, transform 0.2s;
      width: 100%;
      margin-top: 0.25rem;
    }

    .button-primary:hover {
      opacity: 0.9;
      transform: translateY(-1px);
    }

    .social-buttons {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;
    }

    .social-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      padding: 0.65rem 1rem;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      background: white;
      font-size: 0.9rem;
      font-weight: 500;
      color: #1b1b1b;
      cursor: pointer;
      transition: background 0.2s, border-color 0.2s;
      text-decoration: none;
      font-family: inherit;
    }

    .social-btn:hover {
      background: #f5f5f5;
      border-color: #ccc;
    }

    .social-btn svg {
      width: 18px;
      height: 18px;
    }

    .auth-alt {
      color: #666;
      text-align: center;
      font-size: 0.9rem;
      margin-top: 0.5rem;
    }

    .auth-alt a {
      color: #6366f1;
      text-decoration: none;
      font-weight: 600;
    }

    .auth-alt a:hover {
      text-decoration: underline;
    }

    /* Right panel */
    .auth-right-content {
      max-width: 420px;
    }

    .auth-right h2 {
      font-size: 2.25rem;
      font-weight: 700;
      margin-bottom: 1rem;
      line-height: 1.15;
    }

    .auth-right .subtitle {
      font-size: 1rem;
      margin-bottom: 2.5rem;
      opacity: 0.9;
      line-height: 1.6;
    }

    .features-card {
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 12px;
      padding: 1.5rem;
    }

    .feature-item {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.5rem 0;
    }

    .feature-item + .feature-item {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .feature-check {
      width: 24px;
      height: 24px;
      background: #22c55e;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .feature-check svg {
      width: 14px;
      height: 14px;
      color: white;
    }

    .feature-item span {
      font-size: 0.95rem;
      font-weight: 500;
    }

    /* Error banner */
    .error-banner {
      background: #fef2f2;
      border: 1px solid #fecaca;
      border-radius: 8px;
      padding: 0.75rem 1rem;
      margin-bottom: 1rem;
      color: #dc2626;
      font-size: 0.85rem;
    }

    .error-banner ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .error-banner li {
      padding: 0.15rem 0;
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

      .social-buttons {
        grid-template-columns: 1fr;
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
        <h1>Create your account</h1>
      </div>

      @if ($errors->any())
        <div class="error-banner">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form class="auth-form" id="register-form" method="POST" action="{{ route('store') }}">
        @csrf
        <div class="form-group">
          <label>Full Name</label>
          <div class="input-wrapper">
            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <input type="text" name="name" placeholder="John Doe" value="{{ old('name') }}" required />
          </div>
        </div>
        <div class="form-group">
          <label>Email</label>
          <div class="input-wrapper">
            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            <input type="email" name="email" placeholder="you@company.com" value="{{ old('email') }}" required />
          </div>
        </div>
        <div class="form-group">
          <label>Account Type</label>
          <div class="input-wrapper">
            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <select name="role" required>
              <option value="">Select account type</option>
              <option value="freelancer" {{ old('role') === 'freelancer' ? 'selected' : '' }}>Developer / Freelancer</option>
              <option value="enterprise" {{ old('role') === 'enterprise' ? 'selected' : '' }}>Company / Employer</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <div class="input-wrapper">
            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <input type="password" name="password" placeholder="Create a strong password" required />
          </div>
        </div>
        <div class="form-group">
          <label>Confirm Password</label>
          <div class="input-wrapper">
            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <input type="password" name="password_confirmation" placeholder="Confirm your password" required />
          </div>
        </div>

        <div class="terms-row">
          <input type="checkbox" id="terms" required />
          <label for="terms" class="style-change-1">
          I agree to the
          <a href="#">"Terms of Service"</a>
          "and"
          <a href="#">"Privacy Policy"</a>
         </label> 
        </div>

        <button type="submit" class="button-primary">Create Account</button>
      </form>

      <p class="auth-alt">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
    </div>

    <div class="auth-right">
      <div class="auth-right-content">
        <h2>Join the Future of Recruiting</h2>
        <p class="subtitle">Get started in minutes and experience the power of modern recruitment management.</p>
        <div class="features-card">
          <div class="feature-item">
            <div class="feature-check">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <span>Setup in under 5 minutes</span>
          </div>
          <div class="feature-item">
            <div class="feature-check">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <span>Cancel anytime, no questions asked</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="/js/script.js"></script>
</body>
</html>
