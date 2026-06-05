<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | Interviews</title>
  <link rel="stylesheet" href="/css/styles.css" />
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    html, body {
      font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: #f8f9fc !important;
      color: #1b1b1b !important;
    }

    .topbar {
      background: white;
      border-bottom: 1px solid #e0e0e0;
      padding: 1.5rem 3rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .brand { font-size: 1.25rem; font-weight: 700; color: #6366f1; display: flex; align-items: center; gap: 0.5rem; }

    .rms-badge {
      background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
      color: white; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.75rem; font-weight: 600;
    }

    .nav-links { display: flex; gap: 2rem; align-items: center; }
    .nav-links a { color: #666; text-decoration: none; font-weight: 500; font-size: 0.95rem; transition: color 0.2s; position: relative; }
    .nav-links a:hover, .nav-links a.active { color: #6366f1; }
    .nav-links a.active:after { content: ''; position: absolute; bottom: -8px; left: 0; right: 0; height: 2px; background: #6366f1; }

    .logout-button { padding: 0.5rem 1rem; color: white; border: none; border-radius: 6px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: opacity 0.2s; }
    .logout-button:hover { opacity: 0.9; }

    .page { min-height: calc(100vh - 70px); }

    .module-shell { padding: 3rem; max-width: 1400px; margin: 0 auto; }

    .module-header { margin-bottom: 2.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #e0e0e0; }
    .eyebrow { display: inline-block; color: #6366f1; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.5rem; }
    .module-header h1 { font-size: 2rem; font-weight: 700; color: #1b1b1b; margin-bottom: 0.5rem; }
    .module-header p { color: #666; font-size: 1rem; }

    /* Stat summary cards */
    .stats-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 1.25rem;
      margin-bottom: 2rem;
    }

    .stat-mini {
      background: white;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 1.25rem 1.5rem;
      box-shadow: 0 2px 6px rgba(0,0,0,0.03);
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }

    .stat-mini-label { font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px; color: #9ca3af; }
    .stat-mini-value { font-size: 2rem; font-weight: 800; }
    .stat-mini.all .stat-mini-value  { color: #6366f1; }
    .stat-mini.pending .stat-mini-value { color: #d97706; }
    .stat-mini.interview .stat-mini-value { color: #1e40af; }
    .stat-mini.approved .stat-mini-value { color: #047857; }

    /* Filter bar */
    .filter-bar {
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 2rem;
      box-shadow: 0 2px 6px rgba(0,0,0,0.03);
    }

    .filter-bar-title {
      font-size: 0.85rem;
      font-weight: 700;
      color: #374151;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      margin-bottom: 1rem;
    }

    .filter-bar-form {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto;
      gap: 0.85rem;
      align-items: end;
    }

    .filter-field {
      display: flex;
      flex-direction: column;
      gap: 0.35rem;
    }

    .filter-field label { font-size: 0.78rem; font-weight: 700; color: #555; }

    .filter-field input,
    .filter-field select {
      width: 100%;
      padding: 0.6rem 0.85rem;
      border: 1px solid #dcdcdc;
      border-radius: 8px;
      font-size: 0.9rem;
      color: #1b1b1b;
      background: #f9f9f9;
      transition: all 0.2s;
    }

    .filter-field input:focus,
    .filter-field select:focus {
      outline: none;
      border-color: #6366f1;
      background: white;
      box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
    }

    .filter-actions { display: flex; gap: 0.5rem; }

    .btn {
      padding: 0.6rem 1.1rem;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.85rem;
      cursor: pointer;
      transition: all 0.2s;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      white-space: nowrap;
    }

    .btn-primary { background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%); color: white; }
    .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
    .btn-ghost { background: white; color: #6b7280; border: 1px solid #e0e0e0; }
    .btn-ghost:hover { background: #f9fafb; }

    /* Tab navigation */
    .tabs-nav {
      display: flex;
      gap: 0;
      border-bottom: 2px solid #e0e0e0;
      margin-bottom: 1.5rem;
    }

    .tab-btn {
      padding: 0.75rem 1.5rem;
      border: none;
      background: none;
      font-size: 0.9rem;
      font-weight: 600;
      color: #6b7280;
      cursor: pointer;
      position: relative;
      border-bottom: 3px solid transparent;
      margin-bottom: -2px;
      transition: color 0.2s;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .tab-btn:hover { color: #6366f1; }

    .tab-btn.active {
      color: #6366f1;
      border-bottom-color: #6366f1;
    }

    .tab-count {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: #f3f4f6;
      color: #374151;
      border-radius: 999px;
      font-size: 0.75rem;
      font-weight: 700;
      min-width: 1.4rem;
      height: 1.4rem;
      padding: 0 0.35rem;
    }

    .tab-btn.active .tab-count { background: #ede9fe; color: #6366f1; }

    /* Table panel */
    .panel-card {
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      padding: 0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
      overflow: hidden;
    }

    .panel-card-header {
      padding: 1.25rem 1.75rem;
      border-bottom: 1px solid #f0f0f0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .panel-card-header h2 { font-size: 1rem; font-weight: 700; color: #1b1b1b; }
    .panel-card-header span { color: #9ca3af; font-size: 0.85rem; }

    .table-scroll { overflow-x: auto; }

    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead { background: #f9f9f9; }

    .data-table th {
      padding: 0.85rem 1rem;
      text-align: left;
      font-weight: 700;
      color: #374151;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      border-bottom: 2px solid #e5e7eb;
      white-space: nowrap;
    }

    .data-table td {
      padding: 1rem;
      border-bottom: 1px solid #f3f4f6;
      color: #1b1b1b;
      font-size: 0.92rem;
      vertical-align: middle;
    }

    .data-table tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover { background: #fafbff; }

    /* Candidate cell */
    .candidate-cell { display: flex; align-items: center; gap: 0.75rem; }
    .candidate-avatar {
      width: 36px; height: 36px;
      background: #ede9fe;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      color: #6366f1;
      font-size: 0.9rem;
      flex-shrink: 0;
    }

    .candidate-name { font-weight: 600; color: #1b1b1b; font-size: 0.92rem; }
    .candidate-email { font-size: 0.78rem; color: #9ca3af; margin-top: 0.1rem; }

    /* Badge styles */
    .badge {
      display: inline-flex;
      align-items: center;
      padding: 0.3rem 0.75rem;
      border-radius: 999px;
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.2px;
      gap: 0.3rem;
    }

    .badge-pending   { background: #fef3c7; color: #d97706; }
    .badge-interview { background: #dbeafe; color: #1e40af; }
    .badge-accepted  { background: #d1fae5; color: #047857; }
    .badge-rejected  { background: #fee2e2; color: #b91c1c; }

    /* Tab content containers */
    .tab-content { display: none; }
    .tab-content.active { display: block; animation: fadeIn 0.25s ease; }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(4px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      color: #9ca3af;
    }
    .empty-state-icon { font-size: 3rem; margin-bottom: 1rem; }
    .empty-state h3 { font-size: 1.1rem; font-weight: 700; color: #374151; margin-bottom: 0.5rem; }

    .job-title-link { color: #6366f1; text-decoration: none; font-weight: 600; }
    .job-title-link:hover { text-decoration: underline; }

    .dept-tag {
      display: inline-block;
      background: #f3f4f6;
      color: #374151;
      border-radius: 4px;
      padding: 0.2rem 0.6rem;
      font-size: 0.78rem;
      font-weight: 600;
    }

    .date-cell { font-size: 0.85rem; color: #6b7280; white-space: nowrap; }

    @media (max-width: 1024px) {
      .filter-bar-form { grid-template-columns: 1fr 1fr; }
      .filter-actions { grid-column: span 2; }
    }

    @media (max-width: 768px) {
      .topbar { flex-direction: column; gap: 1rem; padding: 1rem; }
      .nav-links { flex-wrap: wrap; gap: 1rem; }
      .module-shell { padding: 1rem; }
      .filter-bar-form { grid-template-columns: 1fr; }
      .tabs-nav { overflow-x: auto; }
      .tab-btn { white-space: nowrap; }
    }
  </style>
</head>
<body>
  <div class="page shell" data-page="interviews">
    @include('RMS.includes.header')

    <main class="module-shell">
      <section class="module-header">
        <div>
          <span class="eyebrow">Interview Management</span>
          <h1>Schedule and manage hiring interviews</h1>
          <p>Search, filter, and track all interview stages — pending, in progress, and approved.</p>
        </div>
      </section>

      <!-- Stat Summary -->
      <div class="stats-row">
        <div class="stat-mini all">
          <span class="stat-mini-label">Total Interviews</span>
          <span class="stat-mini-value">{{ $counts['all'] }}</span>
        </div>
        <div class="stat-mini pending">
          <span class="stat-mini-label">Pending</span>
          <span class="stat-mini-value">{{ $counts['pending'] }}</span>
        </div>
        <div class="stat-mini interview">
          <span class="stat-mini-label">Scheduled</span>
          <span class="stat-mini-value">{{ $counts['interview'] }}</span>
        </div>
        <div class="stat-mini approved">
          <span class="stat-mini-label">Approved</span>
          <span class="stat-mini-value">{{ $counts['accepted'] }}</span>
        </div>
      </div>

      <!-- Search & Filter Bar -->
      <div class="filter-bar">
        <p class="filter-bar-title">🔍 Search & Filter Interviews</p>
        <form method="GET" action="{{ route('interviews') }}" class="filter-bar-form">
          <div class="filter-field">
            <label for="q">Keyword (Candidate / Job Title)</label>
            <input type="text" name="q" id="q" placeholder="e.g. John Doe or Software Engineer" value="{{ request('q') }}">
          </div>

          <div class="filter-field">
            <label for="status">Status</label>
            <select name="status" id="status">
              <option value="">All Statuses</option>
              <option value="pending"   {{ request('status') == 'pending'   ? 'selected' : '' }}>Pending</option>
              <option value="interview" {{ request('status') == 'interview' ? 'selected' : '' }}>Scheduled / Interview</option>
              <option value="accepted"  {{ request('status') == 'accepted'  ? 'selected' : '' }}>Approved / Accepted</option>
            </select>
          </div>

          <div class="filter-field">
            <label for="department">Department</label>
            <select name="department" id="department">
              <option value="">All Departments</option>
              @foreach($departments as $dept)
                <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
              @endforeach
            </select>
          </div>

          <div class="filter-field">
            <label for="from_date">Applied From</label>
            <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}">
          </div>

          <div class="filter-field">
            <label for="to_date">Applied To</label>
            <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}">
          </div>

          <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Apply</button>
            @if(request()->anyFilled(['q','status','department','from_date','to_date']))
              <a href="{{ route('interviews') }}" class="btn btn-ghost">Clear</a>
            @endif
          </div>
        </form>
      </div>

      <!-- Tab Navigation -->
      <div class="tabs-nav">
        <button class="tab-btn active" data-tab="all" onclick="switchTab('all', this)">
          All Interviews <span class="tab-count">{{ $counts['all'] }}</span>
        </button>
        <button class="tab-btn" data-tab="pending" onclick="switchTab('pending', this)">
          Pending <span class="tab-count">{{ $counts['pending'] }}</span>
        </button>
        <button class="tab-btn" data-tab="scheduled" onclick="switchTab('scheduled', this)">
          Scheduled <span class="tab-count">{{ $counts['interview'] }}</span>
        </button>
        <button class="tab-btn" data-tab="approved" onclick="switchTab('approved', this)">
          Approved <span class="tab-count">{{ $counts['accepted'] }}</span>
        </button>
      </div>

      <!-- ALL Interviews Tab -->
      <div id="tab-all" class="tab-content active">
        <div class="panel-card">
          <div class="panel-card-header">
            <h2>All Interviews</h2>
            <span>{{ $counts['all'] }} {{ Str::plural('record', $counts['all']) }}</span>
          </div>
          <div class="table-scroll">
            @if($interviews->isEmpty())
              <div class="empty-state">
                <div class="empty-state-icon">📋</div>
                <h3>No interview records found</h3>
                <p>No applications match the applied filters for interview stages.</p>
              </div>
            @else
              <table class="data-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Candidate</th>
                    <th>Job Position</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Applied On</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($interviews as $i => $app)
                    <tr>
                      <td style="color:#9ca3af; font-size: 0.82rem;">{{ $i + 1 }}</td>
                      <td>
                        <div class="candidate-cell">
                          <div class="candidate-avatar">
                            {{ substr($app->developerProfile?->user?->name ?? 'U', 0, 1) }}
                          </div>
                          <div>
                            <div class="candidate-name">{{ $app->developerProfile?->user?->name ?? 'Unknown Candidate' }}</div>
                            <div class="candidate-email">{{ $app->developerProfile?->user?->email ?? '—' }}</div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <a href="{{ route('jobs.show', $app->job) }}" class="job-title-link">{{ $app->job?->title ?? 'N/A' }}</a>
                      </td>
                      <td><span class="dept-tag">{{ $app->job?->department ?? '—' }}</span></td>
                      <td>
                        <span class="badge badge-{{ $app->status }}">
                          {{ match($app->status) {
                            'pending'   => '🕐 Pending',
                            'interview' => '📅 Scheduled',
                            'accepted'  => '✅ Approved',
                            default     => ucfirst($app->status)
                          } }}
                        </span>
                      </td>
                      <td class="date-cell">{{ $app->created_at->format('M d, Y') }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            @endif
          </div>
        </div>
      </div>

      <!-- PENDING Tab -->
      @php $pendingList = $interviews->where('status', 'pending'); @endphp
      <div id="tab-pending" class="tab-content">
        <div class="panel-card">
          <div class="panel-card-header">
            <h2>Pending Interviews</h2>
            <span>{{ $pendingList->count() }} {{ Str::plural('record', $pendingList->count()) }}</span>
          </div>
          <div class="table-scroll">
            @if($pendingList->isEmpty())
              <div class="empty-state">
                <div class="empty-state-icon">🕐</div>
                <h3>No pending interviews</h3>
                <p>All applications are up to date.</p>
              </div>
            @else
              <table class="data-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Candidate</th>
                    <th>Job Position</th>
                    <th>Department</th>
                    <th>Cover Letter</th>
                    <th>Applied On</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($pendingList as $i => $app)
                    <tr>
                      <td style="color:#9ca3af; font-size: 0.82rem;">{{ $i + 1 }}</td>
                      <td>
                        <div class="candidate-cell">
                          <div class="candidate-avatar">{{ substr($app->developerProfile?->user?->name ?? 'U', 0, 1) }}</div>
                          <div>
                            <div class="candidate-name">{{ $app->developerProfile?->user?->name ?? 'Unknown Candidate' }}</div>
                            <div class="candidate-email">{{ $app->developerProfile?->user?->email ?? '—' }}</div>
                          </div>
                        </div>
                      </td>
                      <td><a href="{{ route('jobs.show', $app->job) }}" class="job-title-link">{{ $app->job?->title ?? 'N/A' }}</a></td>
                      <td><span class="dept-tag">{{ $app->job?->department ?? '—' }}</span></td>
                      <td style="max-width: 280px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color:#555; font-size:0.85rem;">
                        {{ Str::limit($app->cover_letter ?? '—', 70) }}
                      </td>
                      <td class="date-cell">{{ $app->created_at->format('M d, Y') }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            @endif
          </div>
        </div>
      </div>

      <!-- SCHEDULED / INTERVIEW Tab -->
      @php $scheduledList = $interviews->where('status', 'interview'); @endphp
      <div id="tab-scheduled" class="tab-content">
        <div class="panel-card">
          <div class="panel-card-header">
            <h2>Scheduled Interviews</h2>
            <span>{{ $scheduledList->count() }} {{ Str::plural('record', $scheduledList->count()) }}</span>
          </div>
          <div class="table-scroll">
            @if($scheduledList->isEmpty())
              <div class="empty-state">
                <div class="empty-state-icon">📅</div>
                <h3>No scheduled interviews</h3>
                <p>No applications have been moved to the interview stage yet.</p>
              </div>
            @else
              <table class="data-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Candidate</th>
                    <th>Job Position</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Applied On</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($scheduledList as $i => $app)
                    <tr>
                      <td style="color:#9ca3af; font-size: 0.82rem;">{{ $i + 1 }}</td>
                      <td>
                        <div class="candidate-cell">
                          <div class="candidate-avatar">{{ substr($app->developerProfile?->user?->name ?? 'U', 0, 1) }}</div>
                          <div>
                            <div class="candidate-name">{{ $app->developerProfile?->user?->name ?? 'Unknown Candidate' }}</div>
                            <div class="candidate-email">{{ $app->developerProfile?->user?->email ?? '—' }}</div>
                          </div>
                        </div>
                      </td>
                      <td><a href="{{ route('jobs.show', $app->job) }}" class="job-title-link">{{ $app->job?->title ?? 'N/A' }}</a></td>
                      <td><span class="dept-tag">{{ $app->job?->department ?? '—' }}</span></td>
                      <td><span class="badge badge-interview">📅 Scheduled</span></td>
                      <td class="date-cell">{{ $app->created_at->format('M d, Y') }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            @endif
          </div>
        </div>
      </div>

      <!-- APPROVED / ACCEPTED Tab -->
      @php $approvedList = $interviews->where('status', 'accepted'); @endphp
      <div id="tab-approved" class="tab-content">
        <div class="panel-card">
          <div class="panel-card-header">
            <h2>Approved Interviews</h2>
            <span>{{ $approvedList->count() }} {{ Str::plural('record', $approvedList->count()) }}</span>
          </div>
          <div class="table-scroll">
            @if($approvedList->isEmpty())
              <div class="empty-state">
                <div class="empty-state-icon">✅</div>
                <h3>No approved interviews yet</h3>
                <p>Candidates that are accepted will appear here.</p>
              </div>
            @else
              <table class="data-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Candidate</th>
                    <th>Job Position</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Applied On</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($approvedList as $i => $app)
                    <tr>
                      <td style="color:#9ca3af; font-size: 0.82rem;">{{ $i + 1 }}</td>
                      <td>
                        <div class="candidate-cell">
                          <div class="candidate-avatar" style="background:#d1fae5; color:#047857;">{{ substr($app->developerProfile?->user?->name ?? 'U', 0, 1) }}</div>
                          <div>
                            <div class="candidate-name">{{ $app->developerProfile?->user?->name ?? 'Unknown Candidate' }}</div>
                            <div class="candidate-email">{{ $app->developerProfile?->user?->email ?? '—' }}</div>
                          </div>
                        </div>
                      </td>
                      <td><a href="{{ route('jobs.show', $app->job) }}" class="job-title-link">{{ $app->job?->title ?? 'N/A' }}</a></td>
                      <td><span class="dept-tag">{{ $app->job?->department ?? '—' }}</span></td>
                      <td><span class="badge badge-accepted">✅ Approved</span></td>
                      <td class="date-cell">{{ $app->created_at->format('M d, Y') }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            @endif
          </div>
        </div>
      </div>

    </main>
  </div>

  <script>
    function switchTab(name, btn) {
      // Deactivate all tabs and contents
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

      // Activate chosen
      btn.classList.add('active');
      const target = document.getElementById('tab-' + name);
      if (target) target.classList.add('active');
    }

    // Pre-select tab based on active filter
    @if(request('status') === 'pending')
      switchTab('pending', document.querySelector('[data-tab="pending"]'));
    @elseif(request('status') === 'interview')
      switchTab('scheduled', document.querySelector('[data-tab="scheduled"]'));
    @elseif(request('status') === 'accepted')
      switchTab('approved', document.querySelector('[data-tab="approved"]'));
    @endif
  </script>
</body>
</html>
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
  <div class="page shell" data-page="interviews">
    @include('RMS.includes.header')

    <main class="module-shell">
      <section class="module-header">
        <div>
          <span class="eyebrow">Interview Management</span>
          <h1>Schedule and manage hiring interviews</h1>
          <p>Coordinate interview rounds, confirm attendees, and track evaluation progress.</p>
        </div>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <h2>Upcoming interviews</h2>
          <span>Next 7 days</span>
        </div>
        <div class="interview-grid" id="interview-list"></div>
      </section>
    </main>

    <footer class="page-footer">
      <p>Interview management page follows the SRS: scheduling, invitations, rescheduling, and round-based evaluation.</p>
    </footer>
  </div>
  <script src="script.js"></script>
</body>
</html>
