<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TalentHub | Transform Your Recruitment Process</title>
  <meta name="description" content="Streamline hiring, manage candidates effortlessly, and build your dream team with our powerful recruitment management platform.">
  

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --font-family: 'Plus Jakarta Sans', sans-serif;
      --color-text-primary: #090d16;
      --color-text-secondary: #4b5563;
      --color-text-muted: #9ca3af;
      --color-primary: #6366f1;
      --color-purple: #8b5cf6;
      --color-dark-bg: #090d16;
      --color-dark-card: #0f172a;
      
      --gradient-primary: linear-gradient(135deg, #4f46e5 0%, #8b5cf6 100%);
      --gradient-text: linear-gradient(to right, #4f46e5 30%, #a855f7 100%);
      
      --transition-base: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: var(--font-family);
      color: var(--color-text-primary);
      background-color: #ffffff;
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }

    /* Layout & Containers */
    .container {
      max-width: 1140px;
      margin: 0 auto;
      padding: 0 1.5rem;
    }

    /* Header Navigation */
    .header {
      position: sticky;
      top: 0;
      z-index: 100;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(243, 244, 246, 0.8);
      transition: var(--transition-base);
    }

    .header-container {
      height: 4.5rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .brand {
      font-size: 1.25rem;
      font-weight: 700;
      color: #6366f1;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      text-decoration: none;
      transition: var(--transition-base);
    }

    .brand:hover {
      opacity: 0.9;
      transform: translateY(-1px);
    }

    .rms-badge {
      background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
      color: white;
      padding: 0.25rem 0.75rem;
      border-radius: 4px;
      font-size: 0.75rem;
      font-weight: 600;
      line-height: 1;
    }

    .nav-menu {
      display: flex;
      align-items: center;
      gap: 2rem;
      list-style: none;
    }

    .nav-link {
      text-decoration: none;
      color: var(--color-text-secondary);
      font-weight: 500;
      font-size: 0.95rem;
      transition: var(--transition-base);
    }

    .nav-link:hover {
      color: var(--color-primary);
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 10px;           /* Adjust spacing as needed */
    } 
    /* Buttons */
    
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      font-size: 0.9rem;
      padding: 0.65rem 1.35rem;
      border-radius: 10px;
      text-decoration: none;
      transition: var(--transition-base);
      cursor: pointer;
    }

    .btn-gradient {
      background: var(--gradient-primary);
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
    }

    .btn-gradient:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
    }

    .btn-gradient:active {
      transform: translateY(0);
    }

    .btn-light {
      background-color: #f3f4f6;
      color: var(--color-text-primary);
      border: 1px solid #e5e7eb;
    }

    .btn-light:hover {
      background-color: #e5e7eb;
      transform: translateY(-2px);
    }

    .btn-light:active {
      transform: translateY(0);
    }

    /* Hero Section */
    .hero {
      padding: 6.5rem 0 5rem 0;
      text-align: center;
      background: radial-gradient(circle at 50% -20%, rgba(99, 102, 241, 0.05) 0%, rgba(255, 255, 255, 0) 60%);
    }

    .hero-title {
      font-size: 3.5rem;
      font-weight: 800;
      line-height: 1.15;
      letter-spacing: -0.03em;
      margin-bottom: 1.5rem;
      color: var(--color-text-primary);
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .gradient-text {
      background: var(--gradient-text);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      display: inline-block;
    }

    .hero-subtitle {
      font-size: 1.15rem;
      color: var(--color-text-secondary);
      max-width: 680px;
      margin: 0 auto 2.5rem auto;
      line-height: 1.6;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.15s forwards;
    }

    .hero-actions {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
    }

    .hero-actions .btn {
      padding: 0.85rem 2rem;
      font-size: 0.95rem;
    }

    /* Features Section */
    .features-wrapper {
      padding: 1.5rem 0 4rem 0;
    }

    .features-card-container {
      background-color: #f7f7f9;
      border-radius: 2rem;
      padding: 4.5rem 2.5rem;
      border: 1px solid #f1f1f4;
    }

    .section-header {
      text-align: center;
      margin-bottom: 4rem;
    }

    .section-title {
      font-size: 2.25rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      margin-bottom: 0.75rem;
      color: var(--color-text-primary);
    }

    .section-subtitle {
      color: var(--color-text-secondary);
      font-size: 1.05rem;
      font-weight: 500;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.5rem;
    }

    .feature-card {
      background-color: #ffffff;
      border: 1px solid #eef0f3;
      border-radius: 1.25rem;
      padding: 2rem;
      transition: var(--transition-base);
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .feature-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(9, 13, 22, 0.04);
      border-color: rgba(99, 102, 241, 0.15);
    }

    .icon-box {
      width: 2.75rem;
      height: 2.75rem;
      border-radius: 0.75rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.5rem;
    }

    /* Mockup Icon Backgrounds */
    .icon-analytics { background-color: #f5f3ff; color: #7c3aed; }
    .icon-secure { background-color: #f0fdf4; color: #16a34a; }
    .icon-jobs { background-color: #fff1f2; color: #e11d48; }
    .icon-interviews { background-color: #ecfeff; color: #0891b2; }
    .icon-collaboration { background-color: #faf5ff; color: #9333ea; }

    .feature-title {
      font-size: 1.15rem;
      font-weight: 700;
      margin-bottom: 0.75rem;
      color: var(--color-text-primary);
    }

    .feature-description {
      color: var(--color-text-secondary);
      font-size: 0.925rem;
      line-height: 1.55;
    }

    /* Stats Section */
    .stats-section {
      padding: 2rem 0;
    }

    .stats-card {
      background-color: var(--color-dark-bg);
      border-radius: 1.5rem;
      padding: 4rem 3rem;
      color: #ffffff;
      text-align: center;
      box-shadow: 0 20px 40px rgba(9, 13, 22, 0.15);
    }

    .stats-title {
      font-size: 1.85rem;
      font-weight: 800;
      margin-bottom: 3.5rem;
      letter-spacing: -0.01em;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2rem;
      max-width: 900px;
      margin: 0 auto;
    }

    .stat-item {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    .stat-number {
      font-size: 3.25rem;
      font-weight: 800;
      line-height: 1;
      letter-spacing: -0.02em;
      background: linear-gradient(135deg, #a5b4fc 0%, #c084fc 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .stat-label {
      color: #94a3b8;
      font-size: 0.95rem;
      font-weight: 600;
      letter-spacing: 0.05em;
      text-transform: uppercase;
    }

    /* CTA Section */
    .cta-section {
      padding: 2rem 0 6rem 0;
    }

    .cta-card {
      background-color: var(--color-dark-bg);
      border-radius: 1.5rem;
      padding: 4rem 3rem;
      color: #ffffff;
      text-align: center;
      box-shadow: 0 20px 40px rgba(9, 13, 22, 0.15);
    }

    .cta-title {
      font-size: 2.25rem;
      font-weight: 800;
      margin-bottom: 0.75rem;
      letter-spacing: -0.02em;
    }

    .cta-subtitle {
      color: #94a3b8;
      font-size: 1.1rem;
      font-weight: 500;
    }

    /* Footer */
    .footer {
      border-top: 1px solid #f3f4f6;
      padding: 2.5rem 0;
      text-align: center;
    }

    .copyright {
      color: var(--color-text-muted);
      font-size: 0.875rem;
      font-weight: 500;
    }

    /* Animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
      .features-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .hero-title {
        font-size: 3rem;
      }
    }

    @media (max-width: 768px) {
      .header-container {
        padding: 0 1rem;
      }
      .nav-menu {
        display: none; /* simple mobile fallback, hiding secondary links */
      }
      .hero {
        padding: 4.5rem 0 3.5rem 0;
      }
      .hero-title {
        font-size: 2.5rem;
      }
      .features-card-container {
        padding: 3rem 1.5rem;
      }
      .features-grid {
        grid-template-columns: 1fr;
        gap: 1.25rem;
      }
      .stats-grid {
        grid-template-columns: 1fr;
        gap: 2.5rem;
      }
      .stats-card, .cta-card {
        padding: 3rem 1.5rem;
      }
      .cta-title {
        font-size: 1.75rem;
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header class="header">
    <div class="container header-container">
      <a href="/" style="text-decoration: none;">
        <div class="brand">
          TalentHub
          <span class="rms-badge">RMS</span>
        </div>
      </a>
      
      <nav>
        <ul class="nav-menu">
          <li><a href="#features" class="nav-link" id="nav-features-link">Features</a></li>
          <li><a href="#benefits" class="nav-link" id="nav-benefits-link">Benefits</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        @auth
          <a href="{{ url('/dashboard') }}" class="btn btn-gradient" id="nav-dashboard-btn">Dashboard</a>
        @else
          <a href="{{ route('register') }}" class="btn btn-gradient" id="nav-register-btn">Get Started</a>
        @endauth
      </div>
    </div>
  </header>

  <main>
    <!-- Hero Section -->
    <section class="hero">
      <div class="container">
        <h1 class="hero-title">Transform <span class="gradient-text">Your Recruitment Process</span></h1>
        <p class="hero-subtitle">Streamline hiring, manage candidates effortlessly, and build your dream team with our powerful recruitment management platform</p>
        <div class="hero-actions">
          @auth
          @else
            <a href="{{ route('login') }}" class="btn btn-light" id="hero-signin-btn">Sign In</a>
          @endauth
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-wrapper">
      <div class="container">
        <div class="features-card-container">
          <div class="section-header">
            <h2 class="section-title">Everything You Need to Hire Better</h2>
            <p class="section-subtitle">Powerful features to streamline your recruitment workflow</p>
          </div>
          
          <div class="features-grid">
            <!-- Analytics & Reports -->
            <article class="feature-card" id="card-analytics">
              <div class="icon-box icon-analytics">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="18" y1="20" x2="18" y2="10"></line>
                  <line x1="12" y1="20" x2="12" y2="4"></line>
                  <line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
              </div>
              <h3 class="feature-title">Analytics & Reports</h3>
              <p class="feature-description">Get deep insights into your hiring pipeline with real-time analytics and customizable reports.</p>
            </article>

            <!-- Secure & Compliant -->
            <article class="feature-card" id="card-secure">
              <div class="icon-box icon-secure">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
              </div>
              <h3 class="feature-title">Secure & Compliant</h3>
              <p class="feature-description">Enterprise-grade security with GDPR compliance and role-based access control.</p>
            </article>

            <!-- Job Posting -->
            <article class="feature-card" id="card-jobs">
              <div class="icon-box icon-jobs">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                  <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
              </div>
              <h3 class="feature-title">Job Posting</h3>
              <p class="feature-description">Post jobs to multiple platforms with one click and manage all applications in one place.</p>
            </article>

            <!-- Interview Scheduling -->
            <article class="feature-card" id="card-interviews">
              <div class="icon-box icon-interviews">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                  <line x1="16" y1="2" x2="16" y2="6"></line>
                  <line x1="8" y1="2" x2="8" y2="6"></line>
                  <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
              </div>
              <h3 class="feature-title">Interview Scheduling</h3>
              <p class="feature-description">Automate interview scheduling with calendar integration and automated reminders.</p>
            </article>

            <!-- Team Collaboration -->
            <article class="feature-card" id="card-collaboration">
              <div class="icon-box icon-collaboration">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
              </div>
              <h3 class="feature-title">Team Collaboration</h3>
              <p class="feature-description">Enable seamless collaboration between recruiters and hiring managers.</p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats Section -->
    <section id="benefits" class="stats-section">
      <div class="container">
        <div class="stats-card">
          <h2 class="stats-title">Why Choose TalentHub?</h2>
          <div class="stats-grid">
            <div class="stat-item">
              <span class="stat-number">50%</span>
              <span class="stat-label">Faster Hiring</span>
            </div>
            <div class="stat-item">
              <span class="stat-number">90%</span>
              <span class="stat-label">Time Saved</span>
            </div>
            <div class="stat-item">
              <span class="stat-number">500+</span>
              <span class="stat-label">Happy Clients</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
      <div class="container">
        <div class="cta-card">
          <h2 class="cta-title">Ready to Transform Your Hiring?</h2>
          <p class="cta-subtitle">Join thousands of companies using TalentHub</p>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <p class="copyright">&copy; 2026 TalentHub. All rights reserved.</p>
    </div>
  </footer>

  <script src="/js/script.js"></script>
</body>
</html>
