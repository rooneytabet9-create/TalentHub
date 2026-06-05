

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | {{ $job->title }}</title>
  <link rel="stylesheet" href="/css/styles.css" />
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

    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
      font-size: 0.95rem;
      color: #6366f1;
      text-decoration: none;
      font-weight: 600;
    }

    .back-link:hover {
      text-decoration: underline;
    }

    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.7);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      z-index: 999;
    }

    .modal-overlay.active {
      display: flex;
    }

    .modal {
      background: white;
      border-radius: 14px;
      width: min(720px, 100%);
      max-height: calc(100vh - 4rem);
      overflow-y: auto;
      box-shadow: 0 20px 60px rgba(15, 23, 42, 0.25);
      padding: 2rem;
      position: relative;
    }

    .modal h3 {
      margin-bottom: 1rem;
      font-size: 1.2rem;
      color: #111827;
    }

    .modal p {
      color: #4b5563;
      margin-bottom: 1.5rem;
      line-height: 1.6;
    }

    .modal-field {
      display: grid;
      gap: 0.5rem;
      margin-bottom: 1rem;
    }

    .modal-field label {
      font-weight: 600;
      color: #111827;
    }

    .modal-field input,
    .modal-field textarea {
      width: 100%;
      border: 1px solid #d1d5db;
      border-radius: 0.5rem;
      padding: 0.85rem 1rem;
      font-size: 0.95rem;
      color: #111827;
      background: #f9fafb;
    }

    .modal-field textarea {
      min-height: 140px;
      resize: vertical;
    }

    .modal-close {
      position: absolute;
      top: 1rem;
      right: 1rem;
      width: 2.5rem;
      height: 2.5rem;
      border: none;
      border-radius: 999px;
      background: #f3f4f6;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 1.1rem;
      color: #4b5563;
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 0.75rem;
      margin-top: 1rem;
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
      background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
      color: white;
    }

    .button-primary:hover {
      opacity: 0.9;
      transform: translateY(-1px);
    }

    .button-secondary {
      background: #333;
      color: #ffffff;
      border: 1px solid #6366f1;
    }

    button.button.button-secondary {
      display: block;
      margin-left: auto;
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
  <div class="page shell" data-page="job-detail">
    @include('RMS.includes.header')

    <main class="module-shell">
      <section class="module-header">
        <div>
          <span class="eyebrow">Job Details</span>
          <h1>{{ $job->title }}</h1>
          <p>{{ $job->description }}</p>
        </div>
        <a href="{{ route('dashboard') }}" class="back-link">← Back to dashboard</a>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <div>
            <h2>Posting Information</h2>
            <span>{{ $job->enterprise?->name ?? 'Independent Company' }}</span>
          </div>
          <span class="badge {{ $job->status === 'Published' ? 'badge-published' : ($job->status === 'Pending Approval' ? 'badge-pending' : 'badge-draft') }}">{{ $job->status }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="panel-block">
            <p><strong>Location</strong></p>
            <p>{{ $job->location ?? 'Remote / Hybrid' }}</p>
          </div>
          <div class="panel-block">
            <p><strong>Type</strong></p>
            <p>{{ $job->employment_type ?: ($job->location === 'Remote' ? 'Remote' : ($job->location === 'Hybrid' ? 'Hybrid' : 'On-site')) }}</p>
          </div>
          <div class="panel-block">
            <p><strong>Date Posted</strong></p>
            <p>{{ $job->created_at->format('M d, Y') }}</p>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
          <div class="panel-block">
            <p><strong>Company</strong></p>
            <p>{{ $job->enterprise?->name ?? 'Independent Company' }}</p>
          </div>
          <div class="panel-block">
            <p><strong>Duration</strong></p>
            <p>{{ $job->deadline ? $job->deadline->diffForHumans() : 'Flexible' }}</p>
          </div>
          <div class="panel-block">
            <p><strong>Deadline</strong></p>
            <p>{{ $job->deadline?->format('M d, Y') ?? 'Flexible' }}</p>
          </div>
        </div>

        <div class="posting-actions">
          @auth
            @if(auth()->user()->isFreelancer())
              <form method="POST" action="{{ route('jobs.apply', $job) }}">
                @csrf
                <button type="submit" class="button button-primary">Apply Now</button>
              </form>
            @else
            @endif
          @else
            <a href="{{ route('login') }}" class="button button-primary">Login to apply</a>
          @endauth
        </div>

        <div class="modal-overlay" id="credential-apply-modal">
          <div class="modal" role="dialog" aria-modal="true" aria-labelledby="credential-modal-title">
            <button type="button" class="modal-close" id="credential-modal-close">×</button>
            <h3 id="credential-modal-title">Apply for this job</h3>
            <p>Please provide your name, email, subject, description, and upload your CV to complete this application.</p>
            <form method="POST" action="{{ route('jobs.apply', $job) }}" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="credential_apply" value="1">
              <div class="modal-field">
                <label for="applicant_name">Name</label>
                <input id="applicant_name" name="name" type="text" required value="{{ old('name', auth()->user()->name ?? '') }}" />
              </div>
              <div class="modal-field">
                <label for="applicant_email">Email</label>
                <input id="applicant_email" name="email" type="email" required value="{{ old('email', auth()->user()->email ?? '') }}" />
              </div>
              <div class="modal-field">
                <label for="application_subject">Subject</label>
                <input id="application_subject" name="subject" type="text" required value="{{ old('subject') }}" />
              </div>
              <div class="modal-field">
                <label for="application_description">Description</label>
                <textarea id="application_description" name="description" rows="5" required>{{ old('description') }}</textarea>
              </div>
              <div class="modal-field">
                <label for="application_cv">CV</label>
                <input id="application_cv" name="cv" type="file" accept=".pdf,.doc,.docx" required />
              </div>
              <div class="modal-actions">
                <button type="button" class="button button-secondary" id="credential-modal-cancel">Cancel</button>
                <button type="submit" class="button button-primary">Submit application</button>
              </div>
            </form>
          </div>
        </div>

        <div class="job-detail-section">
          <h3>Requirements</h3>
          <p>{{ $job->requirements }}</p>
        </div>

        @if($job->benefits)
        <div class="job-detail-section">
          <h3>Benefits</h3>
          <p>{{ $job->benefits }}</p>
        </div>
        @endif

        <div class="job-detail-section">
          <h3>Salary Range</h3>
          <p>
            {{ $job->salary_min ? '$' . number_format($job->salary_min) : 'N/A' }}
            @if($job->salary_max)
              - {{ '$' . number_format($job->salary_max) }}
            @endif
          </p>
        </div>
        @if(auth()->check() && auth()->user()->isFreelancer())
        <form method="POST" action="{{ route('jobs.apply', $job) }}" class="form-layout">
          @csrf
          <div class="form-group">
            <label for="cover_letter">Cover Letter</label>
            <textarea id="cover_letter" name="cover_letter" rows="6" placeholder="Tell the hiring team why you're a great fit."></textarea>
          </div>
          <button type="submit" class="button button-primary">Submit Application</button>
        </form>
        @endif
      </section>
              <button type="button" id="credential-apply-button" class="button button-secondary">Apply Now</button>
    </main>
  </div>
  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var openButton = document.getElementById('credential-apply-button');
      var modal = document.getElementById('credential-apply-modal');
      var closeButton = document.getElementById('credential-modal-close');
      var cancelButton = document.getElementById('credential-modal-cancel');

      function closeModal() {
        if (modal) {
          modal.classList.remove('active');
        }
      }

      if (openButton && modal) {
        openButton.addEventListener('click', function () {
          modal.classList.add('active');
        });
      }

      if (closeButton) {
        closeButton.addEventListener('click', closeModal);
      }

      if (cancelButton) {
        cancelButton.addEventListener('click', closeModal);
      }

      if (modal) {
        modal.addEventListener('click', function (event) {
          if (event.target === modal) {
            closeModal();
          }
        });
      }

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
      @if (session('success'))
        Swal.fire({
          icon: 'success',
          title: 'Applied!',
          text: '{{ session('success') }}',
          confirmButtonColor: '#6366f1',
          background: '#ffffff',
          color: '#1b1b1b'
        });
      @endif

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
