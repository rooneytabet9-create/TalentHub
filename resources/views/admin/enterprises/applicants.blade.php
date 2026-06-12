<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub | All My Candidates</title>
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

    .search-bar {
      padding: 0.75rem 1rem;
      border: 1px solid #e0e0e0;
      border-radius: 6px;
      font-size: 0.9rem;
      width: 100%;
      max-width: 300px;
      transition: border-color 0.2s;
    }

    .search-bar:focus {
      outline: none;
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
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

    .badge-pending {
      background: #fef3c7;
      color: #d97706;
    }

    .badge-review {
      background: #dbeafe;
      color: #1e40af;
    }

    .badge-interview {
      background: #e9d5ff;
      color: #6b21a8;
    }

    .badge-accepted {
      background: #d1fae5;
      color: #047857;
    }

    .badge-rejected {
      background: #fee2e2;
      color: #dc2626;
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

    .empty-state {
      text-align: center;
      padding: 3rem 2rem;
      color: #999;
    }

    .empty-state i {
      font-size: 3rem;
      color: #ddd;
      margin-bottom: 1rem;
      display: block;
    }

    .empty-state h3 {
      font-size: 1.25rem;
      color: #1b1b1b;
      margin-bottom: 0.5rem;
    }

    /* View Candidate Modal */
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
      max-width: 600px;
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

    .modal-body .detail-row {
      display: flex;
      justify-content: space-between;
      padding: 0.75rem 0;
      border-bottom: 1px solid #f0f0f0;
    }

    .modal-body .detail-label {
      font-weight: 600;
      color: #666;
    }

    .modal-body .detail-value {
      color: #1b1b1b;
      text-align: right;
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

      .search-bar {
        max-width: 100%;
      }

      .panel-card-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .header-actions {
        width: 100%;
        flex-direction: column;
      }

      .modal-container {
        max-width: 95%;
      }
    }
  </style>
</head>
<body>
  <div class="page shell" data-page="enterprise-applicants">
    @include('admin.enterprises.includes.header')

    <main class="module-shell">
      <section class="module-header">
        <div>
          <h2 style="font-size:2rem;font-weight:700;color:#1b1b1b;margin-bottom:0.25rem;">Hello, {{ auth()->user()->enterprise?->name ?? auth()->user()->company_name ?? auth()->user()->name }} !</h2>
          <span class="eyebrow">Recruitment</span>
          <h1>All My Candidates</h1>
          <p>Review and manage all candidates who applied to your job postings.</p>
        </div>
        <div class="header-actions" style="margin-top: 1rem;">
          <a href="{{ route('admin.enterprises.interviews') }}" class="button button-primary">
            <i class="fas fa-calendar"></i> Schedule Interview
          </a>
        </div>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <div>
            <h2>Candidates</h2>
            <span>{{ count($applications ?? []) }} candidate(s)</span>
          </div>
          <input
            type="text"
            class="search-bar"
            id="searchInput"
            placeholder="Search by candidate name..."
            onkeyup="filterTable()"
          >
        </div>

        <div class="table-scroll">
          <table class="data-table" id="candidatesTable">
            <thead>
              <tr>
                <th>Name</th>
                <th>Position Applied</th>
                <th>Status</th>
                <th>Applied Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="tableBody">
              @forelse($applications ?? [] as $application)
                @php
                  $candidate = $application->developerProfile?->user;
                  $job = $application->job;
                @endphp
                <tr data-name="{{ strtolower($candidate?->name ?? '') }}">
                  <td><strong>{{ $candidate?->name ?? 'N/A' }}</strong></td>
                  <td>{{ $job?->title ?? 'N/A' }}</td>
                  <td>
                    <span class="badge badge-{{ strtolower($application->status ?? 'pending') }}">
                      {{ ucfirst($application->status ?? 'Pending') }}
                    </span>
                  </td>
                  <td>{{ $application->created_at?->format('M d, Y') ?? 'N/A' }}</td>
                  <td>
                    <div class="action-buttons">
                      <button onclick="viewCandidate({{ $application->id }})" class="button button-secondary button-sm" title="View Profile">
                        <i class="fas fa-eye"></i> View
                      </button>
                      <a href="{{ route('admin.enterprises.interviews') }}" class="button button-primary button-sm" title="Schedule Interview">
                        <i class="fas fa-calendar-check"></i> Schedule
                      </a>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5">
                    <div class="empty-state">
                      <i class="fas fa-inbox"></i>
                      <h3>No candidates yet</h3>
                      <p>Check back later when candidates apply to your job postings</p>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  {{-- Candidate View Modal --}}
  <div class="modal-overlay" id="candidateModal">
    <div class="modal-container">
      <div class="modal-header">
        <h2 id="candidateModalTitle">Candidate Details</h2>
        <button class="modal-close" onclick="closeCandidateModal()">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="modal-body" id="candidateModalBody">
        <p class="text-center">Loading...</p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    const applicationsData = @json($applications ?? []);

    function viewCandidate(applicationId) {
      const application = applicationsData.find(a => a.id === applicationId);
      if (!application) return;

      const candidate = application.developer_profile?.user;
      const job = application.job;

      document.getElementById('candidateModalTitle').textContent = candidate?.name ?? 'Candidate Details';

      let html = `
        <div class="detail-row">
          <span class="detail-label">Name</span>
          <span class="detail-value">${candidate?.name ?? 'N/A'}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Email</span>
          <span class="detail-value">${candidate?.email ?? 'N/A'}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Position Applied</span>
          <span class="detail-value">${job?.title ?? 'N/A'}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Status</span>
          <span class="detail-value"><span class="badge badge-${(application.status ?? 'pending').toLowerCase()}">${application.status ?? 'Pending'}</span></span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Applied Date</span>
          <span class="detail-value">${application.created_at ? new Date(application.created_at).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' }) : 'N/A'}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Cover Letter</span>
          <span class="detail-value" style="max-width: 300px;">${application.cover_letter ?? 'No cover letter provided'}</span>
        </div>
      `;

      document.getElementById('candidateModalBody').innerHTML = html;
      document.getElementById('candidateModal').classList.add('active');
    }

    function closeCandidateModal() {
      document.getElementById('candidateModal').classList.remove('active');
    }

    document.getElementById('candidateModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeCandidateModal();
      }
    });

    function filterTable() {
      const searchInput = document.getElementById('searchInput').value.toLowerCase();
      const rows = document.getElementById('tableBody').getElementsByTagName('tr');

      Array.from(rows).forEach(row => {
        const name = row.getAttribute('data-name') || '';
        if (name.includes(searchInput)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }
  </script>
</body>
</html>
