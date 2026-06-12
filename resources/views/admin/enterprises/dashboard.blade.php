<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub | Enterprise Dashboard</title>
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
      margin-left: 0.5rem;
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
      background-color: #ff6b6b;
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

    .greeting {
      font-size: 2rem;
      font-weight: 700;
      color: #1b1b1b;
      margin-bottom: 0.5rem;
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

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .stat-card {
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1);
    }

    .stat-card span {
      color: #666;
      font-size: 0.95rem;
      font-weight: 500;
    }

    .stat-card strong {
      font-size: 2.5rem;
      font-weight: 700;
      color: #6366f1;
    }

    .panel-card {
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .panel-card-header {
      margin-bottom: 1.5rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid #f0f0f0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .panel-card-header h2 {
      font-size: 1.25rem;
      font-weight: 700;
      color: #1b1b1b;
      margin-bottom: 0.5rem;
    }

    .panel-card-header span {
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
      background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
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

    .button-danger {
      background: white;
      color: #dc2626;
      border: 1px solid #dc2626;
    }

    .button-danger:hover {
      background: #fef2f2;
    }

    .button-sm {
      padding: 0.4rem 0.8rem;
      font-size: 0.8rem;
    }

    .action-buttons {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    .text-center {
      text-align: center;
      color: #999;
      padding: 2rem 1rem;
    }

    .header-actions {
      display: flex;
      gap: 1rem;
      align-items: center;
    }

    /* Modal Styles */
    .modal-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 1000;
      justify-content: center;
      align-items: center;
      overflow-y: auto;
      padding: 2rem 1rem;
    }

    .modal-overlay.active {
      display: flex;
    }

    .modal-container {
      background: white;
      border-radius: 12px;
      width: 100%;
      max-width: 700px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
      position: relative;
    }

    .modal-header {
      padding: 1.5rem 2rem;
      border-bottom: 1px solid #e0e0e0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-header h2 {
      font-size: 1.35rem;
      font-weight: 700;
      color: #1b1b1b;
    }

    .modal-close {
      background: none;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
      color: #666;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 6px;
      transition: all 0.2s;
    }

    .modal-close:hover {
      background: #f5f5f5;
      color: #1b1b1b;
    }

    .modal-body {
      padding: 2rem;
      max-height: 60vh;
      overflow-y: auto;
    }

    .modal-footer {
      padding: 1rem 2rem;
      border-top: 1px solid #e0e0e0;
      display: flex;
      justify-content: flex-end;
      gap: 1rem;
    }

    .form-group {
      margin-bottom: 1.25rem;
    }

    .form-group label {
      display: block;
      font-weight: 600;
      color: #1b1b1b;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #e0e0e0;
      border-radius: 6px;
      font-size: 0.95rem;
      font-family: inherit;
      transition: border-color 0.2s;
      background: #fafafa;
      color: black;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
      background: white;
    }

    .form-group textarea {
      resize: vertical;
      min-height: 100px;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }

    @media (max-width: 768px) {
      .module-shell {
        padding: 1rem;
      }

      .module-header {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
      }

      .data-table {
        font-size: 0.85rem;
      }

      .data-table th,
      .data-table td {
        padding: 0.75rem;
      }

      .action-buttons {
        flex-direction: column;
      }

      .button-sm {
        width: 100%;
        text-align: center;
      }

      .stats-grid {
        grid-template-columns: 1fr;
      }

      .panel-card-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .form-row {
        grid-template-columns: 1fr;
      }

      .header-actions {
        flex-direction: column;
        width: 100%;
      }

      .modal-container {
        max-width: 95%;
      }
    }
  </style>
</head>
<body>
  <div class="page shell" data-page="enterprise-dashboard">
    @include('admin.enterprises.includes.header')

    <main class="module-shell">

      @if (session('success'))
        <div style="background:#d1fae5;color:#047857;padding:1rem;border-radius:6px;margin-bottom:1.5rem;border-left:4px solid #047857;">
          <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
      @endif

      @if (session('error'))
        <div style="background:#fee2e2;color:#dc2626;padding:1rem;border-radius:6px;margin-bottom:1.5rem;border-left:4px solid #dc2626;">
          <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
      @endif

      @if ($errors->any())
        <div style="background:#fee2e2;color:#dc2626;padding:1rem;border-radius:6px;margin-bottom:1.5rem;border-left:4px solid #dc2626;">
          <i class="fas fa-exclamation-triangle"></i>
          <ul style="margin:0.5rem 0 0 1.25rem;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <section class="module-header">

        <div>
          <h2 style="font-size:2rem;font-weight:700;color:#1b1b1b;margin-bottom:0.25rem;">Hello, {{ auth()->user()->enterprise?->name ?? auth()->user()->company_name ?? auth()->user()->name }} !</h2>
          <span class="eyebrow">Enterprise Dashboard</span>
          <h1>Manage job postings, applicants, and reporting</h1>
          <p>From here you can create new job posts, review applications, and generate enterprise reports.</p>
        </div>
        <div class="header-actions" style="margin-top: 1rem;">
          <button class="button button-primary" onclick="openJobModal('create')">
            <i class="fas fa-plus"></i> Create New Job
          </button>
        </div>
      </section>

      <section class="stats-grid">
        <article class="stat-card">
          <span>All Posted Jobs</span>
          <strong>{{ $metrics['published_jobs'] ?? 0 }}</strong>
        </article>
        <article class="stat-card">
          <span>All Applicants</span>
          <strong>{{ $metrics['total_applications'] ?? 0 }}</strong>
        </article>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <div>
            <h2>Your Job Posts</h2>
            <span>{{ $jobs->count() }} posting(s)</span>
          </div>
        </div>
        <div class="table-scroll">
          <table class="data-table">
            <thead>
              <tr>
                <th>Title</th>
                <th>Speciality</th>
                <th>Type</th>
                <th>Status</th>
                <th>Applicants</th>
                <th>Posted</th>
                <th>Deadline</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($jobs as $job)
                <tr>
                  <td><strong>{{ $job->title }}</strong></td>
                  <td>{{ $job->speciality ?? 'N/A' }}</td>
                  <td>{{ ucfirst($job->employment_type ?? 'N/A') }}</td>
                  <td><span class="badge {{ $job->status === 'Published' ? 'badge-published' : ($job->status === 'Pending Approval' ? 'badge-pending' : 'badge-draft') }}">{{ $job->status }}</span></td>
                  <td>{{ $job->applications->count() }}</td>
                  <td>{{ $job->created_at->format('M d, Y') }}</td>
                  <td>{{ $job->deadline?->format('M d, Y') ?? 'Flexible' }}</td>
                  <td>
                    <div class="action-buttons">
                      <button onclick="openJobModal('view', {{ $job->id }})" class="button button-secondary button-sm" title="View">
                        <i class="fas fa-eye"></i> View
                      </button>
                      <button onclick="openJobModal('edit', {{ $job->id }})" class="button button-secondary button-sm" title="Edit">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <form action="{{ route('jobs.destroy', $job) }}" method="POST" style="display:inline;" onsubmit="return confirmDelete(event, '{{ $job->title }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button button-danger button-sm" title="Delete">
                          <i class="fas fa-trash"></i> Delete
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center">No job posts yet. Click "Create New Job" to get started.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  {{-- Job Modal (Create/Edit/View) --}}
  <div class="modal-overlay" id="jobModal">
    <div class="modal-container">
      <div class="modal-header">
        <h2 id="modalTitle">Create New Job</h2>
        <button class="modal-close" onclick="closeJobModal()">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <form id="jobForm" method="POST" action="{{ route('jobs.store') }}">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">
        <div class="modal-body">
          <div class="form-group">
            <label for="job_title">Job Title *</label>
            <input type="text" name="title" id="job_title" required placeholder="e.g., Senior Laravel Developer" minlength="5">
          </div>

          <div class="form-group">
            <label for="job_company_name">Company Name *</label>
            <input type="text" name="company_name" id="job_company_name" required placeholder="Your company name" value="{{ auth()->user()->enterprise?->name ?? '' }}">
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="job_speciality">Speciality *</label>
              <input type="text" name="speciality" id="job_speciality" required placeholder="e.g., Backend Development" minlength="3">
            </div>
            <div class="form-group">
              <label for="job_employment_type">Type of Job *</label>
              <select name="employment_type" id="job_employment_type" required>
                <option value="">Select type</option>
                <option value="full-time">Full-time</option>
                <option value="part-time">Part-time</option>
                <option value="contract">Contract</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label for="job_description">Description *</label>
            <textarea name="description" id="job_description" required placeholder="Describe the role, responsibilities, and expectations..." minlength="20"></textarea>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="job_salary_min">Price Range: Min (FCFA)</label>
              <input type="number" name="salary_min" id="job_salary_min" placeholder="Minimum salary" min="0" step="0.01">
            </div>
            <div class="form-group">
              <label for="job_salary_max">Price Range: Max (FCFA)</label>
              <input type="number" name="salary_max" id="job_salary_max" placeholder="Maximum salary" min="0" step="0.01">
            </div>
          </div>

          <div class="form-group">
            <label for="job_deadline">Deadline</label>
            <input type="date" name="deadline" id="job_deadline" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
          </div>

          <div class="form-group">
            <label for="job_requirements">Qualifications / Requirements *</label>
            <textarea name="requirements" id="job_requirements" required placeholder="List required skills, experience level, education, certifications..." minlength="20"></textarea>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="job_department">Department</label>
              <input type="text" name="department" id="job_department" placeholder="e.g., Engineering">
            </div>
            <div class="form-group">
              <label for="job_location">Location</label>
              <input type="text" name="location" id="job_location" placeholder="e.g., Remote, Douala">
            </div>
          </div>

          <div class="form-group">
            <label for="job_status">Status *</label>
            <select name="status" id="job_status" required>
              <option value="Draft">Draft</option>
              <option value="Pending Approval">Pending Approval</option>
              <option value="Published">Published</option>
            </select>
          </div>

          <div class="form-group">
            <label for="job_benefits">Benefits</label>
            <textarea name="benefits" id="job_benefits" placeholder="e.g., Health insurance, remote work, stock options..." maxlength="1000"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="button button-secondary" onclick="closeJobModal()">Cancel</button>
          <button type="submit" class="button button-primary" id="modalSubmitBtn">
            <i class="fas fa-save"></i> Save Job
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    const jobsData = @json($jobs->keyBy('id'));

    function openJobModal(mode, jobId = null) {
      const modal = document.getElementById('jobModal');
      const form = document.getElementById('jobForm');
      const methodInput = document.getElementById('formMethod');
      const modalTitle = document.getElementById('modalTitle');
      const submitBtn = document.getElementById('modalSubmitBtn');

      // Reset form
      form.reset();
      document.getElementById('job_company_name').value = '{{ auth()->user()->enterprise?->name ?? '' }}';

      if (mode === 'create') {
        modalTitle.textContent = 'Create New Job';
        submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Job';
        form.action = '{{ route('jobs.store') }}';
        methodInput.value = 'POST';
        enableFormFields(true);
      } else if (mode === 'edit' && jobId) {
        const job = jobsData[jobId];
        if (!job) return;

        modalTitle.textContent = 'Edit Job';
        submitBtn.innerHTML = '<i class="fas fa-save"></i> Update Job';
        form.action = '/jobs/' + jobId;
        methodInput.value = 'PUT';
        enableFormFields(true);
        populateForm(job);
      } else if (mode === 'view' && jobId) {
        const job = jobsData[jobId];
        if (!job) return;

        modalTitle.textContent = 'View Job Details';
        submitBtn.style.display = 'none';
        form.action = '#';
        methodInput.value = 'POST';
        enableFormFields(false);
        populateForm(job);
      }

      modal.classList.add('active');
    }

    function closeJobModal() {
      const modal = document.getElementById('jobModal');
      modal.classList.remove('active');
      document.getElementById('modalSubmitBtn').style.display = '';
    }

    function enableFormFields(enabled) {
      const fields = document.getElementById('jobForm').querySelectorAll('input, select, textarea');
      fields.forEach(field => {
        if (enabled) {
          field.removeAttribute('readonly');
          field.removeAttribute('disabled');
        } else {
          field.setAttribute('readonly', true);
          field.setAttribute('disabled', true);
        }
      });
    }

    function populateForm(job) {
      document.getElementById('job_title').value = job.title || '';
      document.getElementById('job_company_name').value = job.enterprise?.name || '{{ auth()->user()->enterprise?->name ?? '' }}';
      document.getElementById('job_speciality').value = job.speciality || '';
      document.getElementById('job_employment_type').value = job.employment_type || '';
      document.getElementById('job_description').value = job.description || '';
      document.getElementById('job_salary_min').value = job.salary_min || '';
      document.getElementById('job_salary_max').value = job.salary_max || '';
      document.getElementById('job_deadline').value = job.deadline ? job.deadline.split('T')[0] : '';
      document.getElementById('job_requirements').value = job.requirements || '';
      document.getElementById('job_department').value = job.department || '';
      document.getElementById('job_location').value = job.location || '';
      document.getElementById('job_status').value = job.status || 'Draft';
      document.getElementById('job_benefits').value = job.benefits || '';
    }

    function confirmDelete(event, jobTitle) {
      event.preventDefault();
      const form = event.target.closest('form');

      Swal.fire({
        title: 'Delete Job?',
        text: `Are you sure you want to delete "${jobTitle}"? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280'
      }).then((result) => {
        if (result.isConfirmed) {
          form.submit();
        }
      });

      return false;
    }

    // Close modal when clicking outside
    document.getElementById('jobModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeJobModal();
      }
    });

    // Handle session messages
    document.addEventListener('DOMContentLoaded', function() {
      @if (session('success'))
        Swal.fire({
          icon: 'success',
          title: 'Success',
          text: '{{ session('success') }}',
          confirmButtonColor: '#6366f1'
        });
      @endif

      @if (session('error'))
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: '{{ session('error') }}',
          confirmButtonColor: '#6366f1'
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
          confirmButtonColor: '#6366f1'
        });
        openJobModal('create');
      @endif
    });
  </script>
</body>
</html>
