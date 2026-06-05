<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub | Enterprise Dashboard</title>
  <link rel="stylesheet" href="/css/styles.css" />
</head>
<body>
  <div class="page shell" data-page="enterprise-dashboard">
    <header class="topbar">
      <div class="brand">TalentHub<span class="rms-badge">Enterprise</span></div>
      <nav class="nav-links">
        <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a>
        <a href="{{ route('jobs') }}" @class(['active' => request()->routeIs('jobs')])>Jobs</a>
        <a href="{{ route('applications') }}" @class(['active' => request()->routeIs('applications')])>Applicants</a>
        <a href="{{ route('reports') }}" @class(['active' => request()->routeIs('reports')])>Reports</a>
      </nav>
      <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit" class="logout-button">Logout</button>
      </form>
    </header>
    @include('partials.logout-confirmation')

    <main class="module-shell">
      <section class="module-header">
        <div>
          <span class="eyebrow">Enterprise Dashboard</span>
          <h1>Manage job postings, applicants, and reporting</h1>
          <p>From here you can create new job posts, review applications, and generate enterprise reports.</p>
        </div>
        <a class="button button-primary" href="{{ route('jobs.create') }}">Create Job Post</a>
      </section>

      <section class="panel-card stats-grid">
        <article class="stat-card">
          <span>Open Jobs</span>
          <strong>{{ $metrics['open_jobs'] }}</strong>
        </article>
        <article class="stat-card">
          <span>Total Applications</span>
          <strong>{{ $metrics['total_applications'] }}</strong>
        </article>
        <article class="stat-card">
          <span>Published Jobs</span>
          <strong>{{ $metrics['published_jobs'] }}</strong>
        </article>
        <article class="stat-card">
          <span>Recent Applicants</span>
          <strong>{{ $metrics['recent_applicants'] }}</strong>
        </article>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <div>
            <h2>Your Job Posts</h2>
            <span>{{ $jobs->count() }} postings</span>
          </div>
        </div>
        <div class="table-scroll">
          <table class="data-table">
            <thead>
              <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Applicants</th>
                <th>Posted</th>
                <th>Deadline</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($jobs as $job)
                <tr>
                  <td>{{ $job->title }}</td>
                  <td><span class="badge {{ $job->status === 'Published' ? 'badge-published' : ($job->status === 'Pending Approval' ? 'badge-pending' : 'badge-draft') }}">{{ $job->status }}</span></td>
                  <td>{{ $job->applications->count() }}</td>
                  <td>{{ $job->created_at->format('M d, Y') }}</td>
                  <td>{{ $job->deadline?->format('M d, Y') ?? 'Flexible' }}</td>
                  <td><a href="{{ route('jobs.show', $job) }}" class="button button-secondary button-sm">View</a></td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center">No job posts yet. Create your first posting.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <div>
            <h2>Manage Applicants</h2>
            <span>{{ $applications->count() }} total applications</span>
          </div>
        </div>
        <div class="table-scroll">
          <table class="data-table">
            <thead>
              <tr>
                <th>Candidate</th>
                <th>Position</th>
                <th>Status</th>
                <th>Applied</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recentApplicants as $application)
                <tr>
                  <td>{{ $application->developerProfile->user->name }}</td>
                  <td>{{ $application->job->title }}</td>
                  <td><span class="badge badge-screened">{{ ucfirst($application->status) }}</span></td>
                  <td>{{ $application->created_at->format('M d, Y') }}</td>
                  <td><a href="{{ route('applications') }}" class="button button-secondary button-sm">View All</a></td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center">No recent applicants yet.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

      <section class="panel-card report-grid">
        <article class="report-card">
          <h2>Application Status</h2>
          <ul class="status-list">
            @foreach($statusCounts as $key => $count)
              <li><strong>{{ ucfirst($key) }}:</strong> {{ $count }}</li>
            @endforeach
          </ul>
        </article>
        <article class="report-card">
          <h2>Reporting</h2>
          <p>Use the reports page to view candidate pipelines, offer acceptance, and hiring metrics.</p>
          <a href="{{ route('reports') }}" class="button button-primary">View Reports</a>
        </article>
      </section>
    </main>
  </div>
</body>
</html>
