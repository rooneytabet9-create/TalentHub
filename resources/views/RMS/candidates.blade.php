<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | Candidates</title>
  <link rel="stylesheet" href="/css/styles.css" />
</head>
<body>
  <div class="page shell" data-page="candidates">
    @include('RMS.includes.header')

    <main class="module-shell">
      <section class="module-header">
        <div>
          <span class="eyebrow">Candidate Management</span>
          <h1>View and manage all candidates</h1>
          <p>Track candidate profiles, qualifications, and their progress through the hiring pipeline.</p>
        </div>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <h2>Candidate Profiles</h2>
          <span id="candidate-count">{{ $profiles->count() }} entries</span>
        </div>
        <div class="table-scroll">
          <table class="data-table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Headline</th>
                <th>Skills</th>
                <th>Status</th>
                <th>Portfolio</th>
                <th>Last Updated</th>
              </tr>
            </thead>
            <tbody id="candidate-list">
              @forelse ($profiles as $profile)
                <tr>
                  <td>{{ $profile->user->name }}</td>
                  <td>{{ $profile->headline ?? 'Developer' }}</td>
                  <td>{{ \Illuminate\Support\Str::limit($profile->skills, 50) }}</td>
                  <td><span class="badge badge-published">{{ ucfirst($profile->status) }}</span></td>
                  <td>
                    @if ($profile->portfolio_url)
                      <a href="{{ $profile->portfolio_url }}" target="_blank">View</a>
                    @else
                      —
                    @endif
                  </td>
                  <td>{{ $profile->updated_at->format('M d') }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center">No candidate profiles have been posted yet.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <h2>Candidate Summary</h2>
        </div>
        <div id="candidate-summary" class="metrics-grid">
          <div class="metric-card" style="border-left: 4px solid #6f5dff;">
            <span>Total</span>
            <strong>{{ $profiles->count() }}</strong>
          </div>
          <div class="metric-card" style="border-left: 4px solid #42d7ff;">
            <span>Published</span>
            <strong>{{ $profiles->where('status', 'published')->count() }}</strong>
          </div>
          <div class="metric-card" style="border-left: 4px solid #7c9aff;">
            <span>Draft</span>
            <strong>{{ $profiles->where('status', 'draft')->count() }}</strong>
          </div>
          <div class="metric-card" style="border-left: 4px solid #d3b3ff;">
            <span>Private</span>
            <strong>{{ $profiles->where('status', 'private')->count() }}</strong>
          </div>
        </div>
      </section>
    </main>
  </div>
  <script src="script.js"></script>
</body>
</html>
