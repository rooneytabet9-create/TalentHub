<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | Jobs</title>
  <link rel="stylesheet" href="/css/styles.css" />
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
      margin-bottom: 2rem;
      padding-bottom: 1.5rem;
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
      background: white;
      color: #6366f1;
      border: 1px solid #6366f1;
    }

    .button-secondary:hover {
      background: #f5f7ff;
    }

    .button-large {
      padding: 0.85rem 1.5rem;
      font-size: 1rem;
    }

    /* ===== JOBS BOARD LAYOUT ===== */
    .jobs-layout {
      display: grid;
      grid-template-columns: 380px 1fr;
      gap: 2rem;
      align-items: start;
      margin-top: 1rem;
    }

    /* Left Sidebar: Filtering and Card List */
    .jobs-sidebar {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .filters-card {
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .filter-group {
      display: flex;
      flex-direction: column;
      gap: 0.4rem;
      margin-bottom: 1rem;
    }

    .filter-group label {
      font-size: 0.8rem;
      font-weight: 700;
      color: #555;
    }

    .filter-group input,
    .filter-group select {
      width: 100%;
      padding: 0.65rem 0.85rem;
      border: 1px solid #dcdcdc;
      border-radius: 8px;
      font-size: 0.9rem;
      color: #1b1b1b;
      background: #f9f9f9;
      transition: all 0.2s;
    }

    .filter-group input:focus,
    .filter-group select:focus {
      outline: none;
      border-color: #6366f1;
      background: white;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .filter-row-dates {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;
    }

    .job-cards-list {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      max-height: 850px;
      overflow-y: auto;
      padding-right: 0.25rem;
    }

    .job-summary-card {
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      padding: 1.25rem;
      cursor: pointer;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .job-summary-card:hover {
      transform: translateY(-2px);
      border-color: #6366f1;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.08);
    }

    .job-summary-card.active {
      border-color: #6366f1;
      background: #f5f6ff;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.08);
    }

    .job-summary-header {
      display: flex;
      gap: 0.85rem;
      align-items: center;
      margin-bottom: 0.75rem;
    }

    .job-summary-avatar {
      width: 40px;
      height: 40px;
      background: #f3f4f6;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      color: #6366f1;
      font-size: 1.1rem;
      border: 1px solid #e5e7eb;
      flex-shrink: 0;
    }

    .job-summary-title {
      font-size: 1rem;
      font-weight: 700;
      color: #1b1b1b;
      margin-bottom: 0.15rem;
    }

    .job-summary-company {
      font-size: 0.85rem;
      color: #666;
      font-weight: 500;
    }

    .job-summary-meta {
      font-size: 0.85rem;
      color: #777;
      margin-bottom: 0.75rem;
      display: flex;
      gap: 0.5rem;
    }

    .job-summary-desc-preview {
      font-size: 0.85rem;
      color: #555;
      line-height: 1.5;
      margin-bottom: 0.75rem;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .job-summary-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 0.75rem;
      color: #999;
    }

    /* Right Panel: Active Details (matches mock image design) */
    .jobs-detail-panel {
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 16px;
      padding: 2.5rem;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
      min-height: 600px;
      position: sticky;
      top: 2rem;
    }

    .job-details-content {
      display: none;
    }

    .job-details-content.active {
      display: block;
      animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(5px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .job-details-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 2rem;
    }

    .job-title-display {
      font-size: 2.25rem;
      font-weight: 800;
      color: #1b1b1b;
      letter-spacing: -0.75px;
      margin-bottom: 1.25rem;
      line-height: 1.15;
    }

    .job-company-row {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .company-avatar-large {
      width: 54px;
      height: 54px;
      background: #f1f3f9;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 1.4rem;
      color: #6366f1;
      border: 1px solid #e2e8f0;
      flex-shrink: 0;
    }

    .company-name-display {
      font-size: 1.15rem;
      font-weight: 700;
      color: #1b1b1b;
    }

    .company-location-display {
      font-size: 0.95rem;
      color: #888;
      font-weight: 500;
      margin-top: 0.2rem;
    }

    .icon-button-share {
      width: 44px;
      height: 44px;
      background: #f3f4f6;
      border: none;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      cursor: pointer;
      color: #4b5563;
      transition: background 0.2s;
    }

    .icon-button-share:hover {
      background: #e5e7eb;
    }

    /* Badges section styling (like image) */
    .details-badges-section {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
      padding: 1.5rem 0;
      border-top: 1px solid #f0f0f0;
      border-bottom: 1px solid #f0f0f0;
      margin-bottom: 2rem;
    }

    .badge-group-row {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    .badge-title {
      font-size: 0.85rem;
      font-weight: 700;
      color: #9e9e9e;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .badge-pills-row {
      display: flex;
      gap: 0.75rem;
      flex-wrap: wrap;
    }

    .pill-badge {
      display: inline-flex;
      align-items: center;
      padding: 0.5rem 1rem;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 600;
      gap: 0.4rem;
    }

    .pill-blue {
      background-color: #e0f2fe;
      color: #0369a1;
    }

    .pill-purple {
      background-color: #faf5ff;
      color: #6b21a8;
    }

    .pill-pink {
      background-color: #fff1f2;
      color: #be123c;
    }

    .pill-gray {
      background-color: #f3f4f6;
      color: #374151;
    }

    /* Description Box (clickable expander) */
    .job-description-section {
      margin-bottom: 2.5rem;
    }

    .description-section-title {
      display: block;
      font-size: 0.85rem;
      font-weight: 700;
      color: #9e9e9e;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 0.75rem;
    }

    .expandable-description-box {
      cursor: pointer;
      background: #fafafc;
      border: 1px dashed #cbd5e1;
      border-radius: 12px;
      padding: 1.5rem;
      transition: background 0.2s, border-color 0.2s;
    }

    .expandable-description-box:hover {
      background: #f5f5f9;
      border-color: #6366f1;
    }

    .description-text {
      font-size: 0.95rem;
      line-height: 1.7;
      color: #374151;
      transition: max-height 0.3s ease;
    }

    .description-text.collapsed {
      max-height: 140px;
      overflow: hidden;
      position: relative;
    }

    .description-text.collapsed::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 60px;
      background: linear-gradient(to top, #fafafc, transparent);
      pointer-events: none;
      transition: background 0.2s;
    }

    .expandable-description-box:hover .description-text.collapsed::after {
      background: linear-gradient(to top, #f5f5f9, transparent);
    }

    .read-more-indicator {
      font-size: 0.8rem;
      font-weight: 700;
      color: #6366f1;
      margin-top: 0.75rem;
      text-align: center;
    }

    /* Application Form Wrapper */
    .apply-section-container {
      margin-top: 2rem;
    }

    .apply-trigger-btn {
      width: 100%;
      padding: 1rem;
      font-size: 1.05rem;
      font-weight: 700;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
    }

    .apply-form-wrapper {
      display: none;
      background: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 14px;
      padding: 2rem;
      margin-top: 1.5rem;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
      animation: slideDown 0.3s ease-out;
    }

    .apply-form-wrapper.active {
      display: block;
    }

    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .form-header-row {
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid #f1f5f9;
    }

    .form-header-row h3 {
      font-size: 1.25rem;
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 0.25rem;
    }

    .form-header-row p {
      font-size: 0.9rem;
      color: #64748b;
    }

    .form-grid-fields {
      display: grid;
      gap: 1.25rem;
    }

    .form-field-item {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    .form-field-item label {
      font-size: 0.9rem;
      font-weight: 600;
      color: #334155;
    }

    .required-star {
      color: #ef4444;
    }

    .help-text-label {
      font-size: 0.75rem;
      font-weight: 500;
      color: #64748b;
    }

    .form-field-item input[type="text"],
    .form-field-item input[type="email"],
    .form-field-item textarea {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      font-size: 0.95rem;
      color: #1e293b;
      background: #f8fafc;
      transition: all 0.2s;
    }

    .form-field-item input:focus,
    .form-field-item textarea:focus {
      outline: none;
      border-color: #6366f1;
      background: white;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    .form-field-item textarea {
      min-height: 120px;
      resize: vertical;
    }

    .file-dropzone {
      position: relative;
      border: 2px dashed #cbd5e1;
      border-radius: 8px;
      padding: 1.5rem;
      text-align: center;
      background: #f8fafc;
      cursor: pointer;
      transition: border-color 0.2s, background 0.2s;
    }

    .file-dropzone:hover {
      border-color: #6366f1;
      background: #f5f6ff;
    }

    .file-dropzone input[type="file"] {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      cursor: pointer;
    }

    .dropzone-text {
      font-size: 0.9rem;
      font-weight: 500;
      color: #64748b;
    }

    .form-actions-row {
      display: flex;
      justify-content: flex-end;
      gap: 0.75rem;
      margin-top: 1.5rem;
      padding-top: 1rem;
      border-top: 1px solid #f1f5f9;
    }

    .empty-detail-placeholder {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100%;
      color: #64748b;
      text-align: center;
      padding: 6rem 2rem;
    }

    .empty-detail-placeholder h3 {
      font-size: 1.25rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      color: #1e293b;
    }

    .text-center {
      text-align: center;
      color: #999;
      padding: 2rem 1rem;
    }

    /* responsive grid collapse */
    @media (max-width: 1024px) {
      .jobs-layout {
        grid-template-columns: 1fr;
      }
      .jobs-detail-panel {
        position: static;
      }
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
    }
  </style>
</head>
<body>
  <div class="page shell" data-page="jobs">
    @include('RMS.includes.header') 

    <main class="module-shell">
      <section class="module-header">
        <div>
          <span class="eyebrow">Job Board & Careers</span>
          <h1>Find your next opportunity</h1>
          <p>Explore open positions, search through key departments and arrangements, and apply directly.</p>
        </div>
      </section>

      <!-- Alert notifications -->
      @if (session('success'))
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; border: 1px solid #a7f3d0; margin-bottom: 1.5rem; font-weight: 500;">
          {{ session('success') }}
        </div>
      @endif

      @if (session('error'))
        <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; border: 1px solid #fca5a5; margin-bottom: 1.5rem; font-weight: 500;">
          {{ session('error') }}
        </div>
      @endif

      @if (session('warning'))
        <div style="background-color: #fef3c7; color: #92400e; padding: 1rem; border-radius: 8px; border: 1px solid #fde68a; margin-bottom: 1.5rem; font-weight: 500;">
          {{ session('warning') }}
        </div>
      @endif

      <div class="jobs-layout">
        <!-- Left Column: Search & Job List -->
        <div class="jobs-sidebar">
          <form method="GET" action="{{ route('jobs') }}" class="filters-card">
            <h3 style="margin-bottom: 1rem;">Filter Postings</h3>

            <div class="filter-group">
              <label for="q">Keyword / Job Title</label>
              <input type="text" name="q" id="q" placeholder="e.g. Software Engineer" value="{{ request('q') }}">
            </div>

            <div class="filter-group">
              <label for="department">Department</label>
              <select name="department" id="department">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                  <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
              </select>
            </div>

            <div class="filter-group">
              <label for="remote">Work Arrangement</label>
              <select name="remote" id="remote">
                <option value="">All Arrangements</option>
                <option value="yes" {{ request('remote') == 'yes' ? 'selected' : '' }}>Remote</option>
                <option value="no" {{ request('remote') == 'no' ? 'selected' : '' }}>In Person / Hybrid</option>
              </select>
            </div>

            <div class="filter-group">
              <label for="employment_type">Employment Type</label>
              <select name="employment_type" id="employment_type">
                <option value="">All Types</option>
                <option value="Full Time" {{ request('employment_type') == 'Full Time' ? 'selected' : '' }}>Full Time</option>
                <option value="Part Time" {{ request('employment_type') == 'Part Time' ? 'selected' : '' }}>Part Time</option>
                <option value="Contract" {{ request('employment_type') == 'Contract' ? 'selected' : '' }}>Contract</option>
                <option value="Internship" {{ request('employment_type') == 'Internship' ? 'selected' : '' }}>Internship</option>
              </select>
            </div>

            <div class="filter-row-dates">
              <div class="filter-group">
                <label for="posted_from">Posted From</label>
                <input type="date" name="posted_from" id="posted_from" value="{{ request('posted_from') }}">
              </div>
              <div class="filter-group">
                <label for="deadline_to">Deadline To</label>
                <input type="date" name="deadline_to" id="deadline_to" value="{{ request('deadline_to') }}">
              </div>
            </div>

            <button type="submit" class="button button-primary" style="width: 100%; margin-top: 0.5rem;">Apply Filters</button>
            @if(request()->anyFilled(['q', 'department', 'remote', 'employment_type', 'posted_from', 'deadline_to']))
              <a href="{{ route('jobs') }}" class="button button-secondary" style="width: 100%; margin-top: 0.5rem; text-align: center; display: block; border-color: #6366f1;">Clear Filters</a>
            @endif
          </form>

          <div class="job-cards-list">
            @forelse ($jobs as $index => $job)
              <div class="job-summary-card {{ $index === 0 ? 'active' : '' }}" data-job-id="{{ $job->id }}">
                <div class="job-summary-header">
                  <div class="job-summary-avatar">
                    {{ substr($job->enterprise?->name ?? 'T', 0, 1) }}
                  </div>
                  <div style="min-width: 0;">
                    <h3 class="job-summary-title" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $job->title }}</h3>
                    <p class="job-summary-company" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $job->enterprise?->name ?? 'TalentHub Partner' }}</p>
                  </div>
                </div>
                <p class="job-summary-meta">
                  <span>📍 {{ $job->location ?? 'Remote' }}</span> • 
                  <span>💼 {{ $job->employment_type ?? 'Full Time' }}</span>
                </p>
                <p class="job-summary-desc-preview">
                  {{ Str::limit(strip_tags($job->description), 90) }}
                </p>
                <div class="job-summary-footer">
                  <span class="posted-date">Posted {{ $job->created_at->diffForHumans() }}</span>
                </div>
              </div>
            @empty
              <div class="text-center" style="padding: 3rem 1rem; background: white; border-radius: 8px; border: 1px solid #e0e0e0;">
                <p style="color: #666; font-weight: 500;">No jobs found matching the criteria.</p>
              </div>
            @endforelse
          </div>
        </div>

        <!-- Right Column: Active Job Details (styled like the image) -->
        <div class="jobs-detail-panel">
          @forelse ($jobs as $index => $job)
            <div id="job-details-{{ $job->id }}" class="job-details-content {{ $index === 0 ? 'active' : '' }}">
              
              <!-- Back icon/title section from image -->
              <div class="job-details-header">
                <div style="min-width: 0; flex: 1; padding-right: 1rem;">
                  <h2 class="job-title-display">{{ $job->title }}</h2>
                  <div class="job-company-row">
                    <div class="company-avatar-large">
                      {{ substr($job->enterprise?->name ?? 'T', 0, 1) }}
                    </div>
                    <div>
                      <h4 class="company-name-display">{{ $job->enterprise?->name ?? 'TalentHub Partner' }}</h4>
                      <p class="company-location-display">📍 {{ $job->location ?? 'Remote' }}</p>
                    </div>
                  </div>
                </div>
                <button class="icon-button-share" title="Share job">
                  ↑
                </button>
              </div>

              <!-- Badges structure from image -->
              <div class="details-badges-section">
                <div class="badge-group-row">
                  <span class="badge-title">Work arrangement</span>
                  <div class="badge-pills-row">
                    <span class="pill-badge pill-blue">
                      🌐 {{ str_contains(strtolower($job->location ?? ''), 'remote') ? 'Remote' : 'In Person' }}
                    </span>
                    <span class="pill-badge pill-purple">
                      💼 {{ $job->employment_type ?? 'Contract' }}
                    </span>
                  </div>
                </div>

                <div class="badge-group-row">
                  <span class="badge-title">Experience level</span>
                  <div class="badge-pills-row">
                    <span class="pill-badge pill-pink">
                      💼 
                      @if(str_contains(strtolower($job->requirements), 'senior') || str_contains(strtolower($job->title), 'senior'))
                        Senior Level
                      @elseif(str_contains(strtolower($job->requirements), 'junior') || str_contains(strtolower($job->title), 'junior'))
                        Junior Level
                      @elseif(str_contains(strtolower($job->requirements), 'lead') || str_contains(strtolower($job->title), 'lead'))
                        Lead Level
                      @else
                        Mid Level
                      @endif
                    </span>
                  </div>
                </div>

                <div class="badge-group-row">
                  <span class="badge-title">Education</span>
                  <div class="badge-pills-row">
                    <span class="pill-badge pill-gray">
                      📖 
                      @if(str_contains(strtolower($job->requirements), 'master'))
                        Master's
                      @elseif(str_contains(strtolower($job->requirements), 'phd'))
                        PhD
                      @else
                        Bachelor's
                      @endif
                    </span>
                  </div>
                </div>
              </div>

              <!-- Description from image (expandable text) -->
              <div class="job-description-section">
                <span class="description-section-title">Job description</span>
                <div class="expandable-description-box" onclick="toggleDescription(this)">
                  <div class="description-text collapsed">
                    {!! nl2br(e($job->description)) !!}
                    @if($job->requirements)
                      <br><br>
                      <strong>Requirements:</strong><br>
                      {!! nl2br(e($job->requirements)) !!}
                    @endif
                    @if($job->benefits)
                      <br><br>
                      <strong>Benefits:</strong><br>
                      {!! nl2br(e($job->benefits)) !!}
                    @endif
                  </div>
                  <div class="read-more-indicator">Click description text to expand and read full posting details</div>
                </div>
              </div>

              <!-- Application form panel -->
              <div class="apply-section-container">
                <button class="button button-primary button-large apply-trigger-btn" onclick="toggleApplyForm({{ $job->id }})">
                  Apply for this position
                </button>

                <div id="apply-form-wrapper-{{ $job->id }}" class="apply-form-wrapper">
                  <div class="form-header-row">
                    <h3>Submit Application</h3>
                    <p>Enter your details and upload your CV to apply for {{ $job->title }} at {{ $job->enterprise?->name ?? 'TalentHub Partner' }}.</p>
                  </div>
                  <form method="POST" action="{{ route('jobs.apply', $job) }}" enctype="multipart/form-data" class="credential-apply-form">
                    @csrf
                    <input type="hidden" name="credential_apply" value="1">
                    
                    <div class="form-grid-fields">
                      <div class="form-field-item">
                        <label for="name-{{ $job->id }}">Name or Title <span class="required-star">*</span></label>
                        <input type="text" name="name" id="name-{{ $job->id }}" placeholder="e.g. John Doe" value="{{ auth()->check() ? auth()->user()->name : '' }}" required>
                      </div>

                      <div class="form-field-item">
                        <label for="email-{{ $job->id }}">Email Address <span class="required-star">*</span></label>
                        <input type="email" name="email" id="email-{{ $job->id }}" placeholder="e.g. john.doe@example.com" value="{{ auth()->check() ? auth()->user()->email : '' }}" required>
                      </div>

                      <div class="form-field-item">
                        <label for="subject-{{ $job->id }}">Subject <span class="required-star">*</span></label>
                        <input type="text" name="subject" id="subject-{{ $job->id }}" value="Application for {{ $job->title }}" required>
                      </div>

                      <div class="form-field-item">
                        <label for="description-{{ $job->id }}">Pitch / Cover Letter <span class="required-star">*</span></label>
                        <textarea name="description" id="description-{{ $job->id }}" placeholder="Describe why you are a great fit for this role..." required></textarea>
                      </div>

                      <div class="form-field-item">
                        <label for="cv-{{ $job->id }}">CV Document <span class="required-star">*</span> <span class="help-text-label">(PDF, DOC, DOCX - Max 2MB)</span></label>
                        <div class="file-dropzone">
                          <input type="file" name="cv" id="cv-{{ $job->id }}" accept=".pdf,.doc,.docx" required>
                          <div class="dropzone-text">Click to choose or drag CV file here</div>
                        </div>
                      </div>
                    </div>

                    <div class="form-actions-row">
                      <button type="button" class="button button-secondary" onclick="toggleApplyForm({{ $job->id }})">Cancel</button>
                      <button type="submit" class="button button-primary">Submit Application</button>
                    </div>
                  </form>
                </div>
              </div>

            </div>
          @empty
            <div class="empty-detail-placeholder">
              <div style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1rem;">💼</div>
              <h3>Select a Job Posting</h3>
              <p>Choose an available job from the list on the left to view details and apply.</p>
            </div>
          @endforelse
        </div>
      </div>
    </main>
  </div>
  
  <script>
    // Job detail switching logic
    document.querySelectorAll('.job-summary-card').forEach(card => {
      card.addEventListener('click', () => {
        const jobId = card.dataset.jobId;
        
        // Remove active class from all summary cards
        document.querySelectorAll('.job-summary-card').forEach(c => c.classList.remove('active'));
        // Add active class to clicked card
        card.classList.add('active');

        // Hide all job detail contents
        document.querySelectorAll('.job-details-content').forEach(detail => {
          detail.classList.remove('active');
        });

        // Show active job detail content
        const targetDetail = document.getElementById(`job-details-${jobId}`);
        if (targetDetail) {
          targetDetail.classList.add('active');
        }
      });
    });

    // Expand/collapse description logic
    function toggleDescription(box) {
      const text = box.querySelector('.description-text');
      const indicator = box.querySelector('.read-more-indicator');
      
      if (text.classList.contains('collapsed')) {
        text.classList.remove('collapsed');
        indicator.textContent = 'Click description text to collapse';
      } else {
        text.classList.add('collapsed');
        indicator.textContent = 'Click description text to expand and read full posting details';
      }
    }

    // Toggle Apply Form visibility
    function toggleApplyForm(jobId) {
      const formWrapper = document.getElementById(`apply-form-wrapper-${jobId}`);
      if (formWrapper) {
        formWrapper.classList.toggle('active');
        if (formWrapper.classList.contains('active')) {
          formWrapper.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
      }
    }

    // Handle file input text change
    document.querySelectorAll('.file-dropzone input[type="file"]').forEach(input => {
      input.addEventListener('change', () => {
        const dropzoneText = input.parentElement.querySelector('.dropzone-text');
        if (input.files && input.files.length > 0) {
          dropzoneText.textContent = `Selected CV file: ${input.files[0].name}`;
          dropzoneText.style.color = '#10b981';
          dropzoneText.style.fontWeight = '600';
        } else {
          dropzoneText.textContent = 'Click to choose or drag CV file here';
          dropzoneText.style.color = '#64748b';
          dropzoneText.style.fontWeight = '500';
        }
      });
    });
  </script>
</body>
</html>
