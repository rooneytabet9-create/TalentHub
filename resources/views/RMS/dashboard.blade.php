<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub | Job Dashboard</title>
  <link rel="stylesheet" href="/css/styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: #ffffff !important;
      color: #1b1b1b !important;
    }

    .topbar {
      background: white;
      border-bottom: 1px solid #e0e0e0;
      padding: 1.5rem 3rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .brand {
      font-size: 1.25rem;
      font-weight: 700;
      color: #6366f1;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .rms-badge {
      background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
      color: white;
      padding: 0.25rem 0.75rem;
      border-radius: 4px;
      font-size: 0.75rem;
      font-weight: 600;
    }

    .nav-links {
      display: flex;
      gap: 2rem;
      align-items: center;
    }

    .nav-links a {
      color: #666;
      text-decoration: none;
      font-weight: 500;
      font-size: 0.95rem;
      transition: color 0.2s;
      position: relative;
    }

    .nav-links a:hover,
    .nav-links a.active {
      color: #6366f1;
    }

    .nav-links a.active:after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 0;
      right: 0;
      height: 2px;
      background: #6366f1;
    }

    .logout-button {
      padding: 0.5rem 1rem;

      color: white;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 0.9rem;
      cursor: pointer;
      transition: opacity 0.2s;
    }

    .logout-button:hover {
      opacity: 0.9;
    }

    .page {
      min-height: calc(100vh - 70px);
    }

    .module-shell {
      padding: 3rem;
      max-width: 1400px;
      margin: 0 auto;
    }

    .module-header {
      margin-bottom: 3rem;
      padding-bottom: 2rem;
      border-bottom: 1px solid #e0e0e0;
    }

    .eyebrow {
      display: inline-block;
      color: #6366f1;
      font-weight: 600;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 0.5rem;
    }

    .module-header h1 {
      font-size: 2rem;
      font-weight: 700;
      color: #1b1b1b;
      margin-bottom: 0.5rem;
    }

    .module-header p {
      color: #666;
      font-size: 1rem;
    }

    .panel-card {
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1.5rem;
      padding: 0;
      border: none;
      box-shadow: none;
    }

    .stat-card {
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      padding: 1.5rem;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1);
    }

    .stat-card span {
      color: #666;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .stat-card strong {
      font-size: 1.875rem;
      font-weight: 700;
      color: #6366f1;
    }

    .panel-card-header {
      margin-bottom: 1.5rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid #f0f0f0;
    }

    .panel-card-header h2 {
      font-size: 1.25rem;
      font-weight: 700;
      color: #1b1b1b;
      margin-bottom: 0.5rem;
    }

    .panel-card-header span,
    .panel-card-header p {
      color: #666;
      font-size: 0.9rem;
    }

    .table-scroll {
      overflow-x: auto;
    }

    .data-table {
      width: 100%;
      border-collapse: collapse;
    }

    .data-table thead {
      background: #f9f9f9;
    }

    .data-table th {
      padding: 1rem;
      text-align: left;
      font-weight: 600;
      color: #1b1b1b;
      font-size: 0.9rem;
      border-bottom: 2px solid #e0e0e0;
    }

    .data-table td {
      padding: 1rem;
      border-bottom: 1px solid #f0f0f0;
      color: #1b1b1b;
      font-size: 0.95rem;
    }

    .data-table tr:hover {
      background: #fafafa;
    }

    .data-table a {
      color: #6366f1;
      text-decoration: none;
      font-weight: 500;
      transition: opacity 0.2s;
    }

    .data-table a:hover {
      opacity: 0.8;
    }

    .badge {
      display: inline-block;
      padding: 0.4rem 0.8rem;
      border-radius: 4px;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .badge-published {
      background: #d1fae5;
      color: #047857;
    }

    .badge-pending {
      background: #fef3c7;
      color: #d97706;
    }

    .badge-draft {
      background: #f3f4f6;
      color: #6b7280;
    }

    .badge-screened {
      background: #dbeafe;
      color: #1e40af;
    }

    .button {
      padding: 0.5rem 1rem;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 0.85rem;
      cursor: pointer;
      transition: all 0.2s;
      text-decoration: none;
      display: inline-block;
    }

    .button-primary {
      background: linear-gradient(135deg, #ff0004ff 0%, #d40000ff 100%);          
      color: white;
    }

    .button-primary:hover {
      opacity: 0.9;
      transform: translateY(-1px);
    }

    .button-secondary {
      background: white;
      color: #6366f1;
      border: 1px solid #6366f1;
    }

    .button-secondary:hover {
      background: #f5f7ff;
    }

    .button-sm {
      padding: 0.4rem 0.8rem;
      font-size: 0.8rem;
    }

    .text-center {
      text-align: center;
      color: #999;
      padding: 2rem 1rem;
    }

    @media (max-width: 768px) {
      .topbar {
        flex-direction: column;
        gap: 1rem;
        padding: 1rem;
      }

      .nav-links {
        flex-wrap: wrap;
        gap: 1rem;
      }

      .module-shell {
        padding: 1rem;
      }

      .data-table {
        font-size: 0.85rem;
      }

      .data-table th,
      .data-table td {
        padding: 0.75rem;
      }
    }
  </style>
</head>
<body>
       <div class="page shell" data-page="dashboard">
    @include('RMS.includes.header')

       <main class="module-shell">
      <section class="module-header">
        <div>
          <p><h2>Welcome, {{ auth()->user()->name }} !</h2></p>
          <span class="eyebrow">Job Marketplace</span>
          <h1>Browse open roles and apply in one place</h1>
          <p>See available job posts, review details, and apply directly from the dashboard.</p>
        </div>
      </section>

      <section class="panel-card stats-grid">
        <article class="stat-card">
          <span>Total Jobs Applied</span>
          <strong>{{ $metrics['applied'] }}</strong>
        </article>
        <article class="stat-card">
          <span>Pending Jobs</span>
          <strong>{{ $metrics['pending'] }}</strong>
        </article>
        <article class="stat-card">
          <span>Rejected jobs</span>
          <strong>{{ $metrics['rejected'] }}</strong>
        </article>
        <article class="stat-card">
          <span>Approved jobs</span>
          <strong>{{ $metrics['accepted'] }}</strong>
        </article>
      </section>
             
        <div class="job-count">
          {{ $jobs->count() }} open positions
        </div>

        <div class="job-list">
          @forelse ($jobs as $job)
            <div class="job-item">
              <div class="job-item-top">
                <h3><a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a></h3>
                <div class="job-item-actions">
                </div>
              </div>

              <div class="job-tags">
                <span class="tag"><i class="fa-regular fa-building"></i> {{ $job->department ?? 'General' }}</span>
                <span class="tag"><i class="fa-solid fa-location-dot"></i> {{ $job->location ?? 'Remote' }}</span>
                <span class="tag"><i class="fa-regular fa-clock"></i> {{ $job->employment_type ?: 'Full-time' }}</span>
              </div>

              <p class="job-description">{{ \Illuminate\Support\Str::limit($job->description, 150) }}</p>

              <div class="job-footer">
                <span class="salary">FCFA {{ number_format($job->salary_min ?? 0) }}{{ $job->salary_max ? ' - FCFA ' . number_format($job->salary_max) : '' }}</span>
                <span class="dates">Posted {{ $job->created_at->format('M d, Y') }} · Deadline {{ $job->deadline?->format('M d, Y') ?? 'Flexible' }}</span>
              </div>
            </div>
          @empty
            <div class="text-center">No open jobs available at the moment. Check back soon.</div>
          @endforelse
        </div>
      </section>
    </main>
  </div>
  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // 1. Handle confirmation for quick apply form
      const applyForms = document.querySelectorAll('form[action*="/apply"]');
      applyForms.forEach(form => {
        const hasInputs = form.querySelector('textarea, input[type="file"], input[type="text"]:not([value])');
        if (!hasInputs) {
          form.addEventListener('submit', function (event) {
            event.preventDefault();
            Swal.fire({
              title: 'Apply for this job?',
              text: 'Would you like to submit your application for this position?',
              icon: 'question',
              showCancelButton: true,
              confirmButtonText: 'Yes, apply!',
              cancelButtonText: 'Cancel',
              confirmButtonColor: '#6366f1',
              cancelButtonColor: '#4b5563',
              background: '#ffffff',
              color: '#1b1b1b'
            }).then((result) => {
              if (result.isConfirmed) {
                form.submit();
              }
            });
          });
        }
      });

      // 2. Handle session alerts (success, warning, error)
      

      @if (session('warning'))
        Swal.fire({
          icon: 'warning',
          title: 'Already Applied',
          text: '{{ session('warning') }}',
          confirmButtonColor: '#6366f1',
          background: '#ffffff',
          color: '#1b1b1b'
        });
      @endif

      @if (session('error'))
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: '{{ session('error') }}',
          confirmButtonColor: '#6366f1',
          background: '#ffffff',
          color: '#1b1b1b'
        });
      @endif

      @if ($errors->any())
        let errorMessages = '';
        @foreach ($errors->all() as $error)
          errorMessages += '{{ $error }}<br>';
        @endforeach
        Swal.fire({
          icon: 'error',
          title: 'Validation Error',
          html: errorMessages,
          confirmButtonColor: '#6366f1',
          background: '#ffffff',
          color: '#1b1b1b'
        });
      @endif
    });
  </script>
</body>
</html>
