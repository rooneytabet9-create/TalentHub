<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | Applications</title>
  <link rel="stylesheet" href="/css/styles.css" />
</head>
<body>
  <div class="page shell" data-page="applications">
    @include('RMS.includes.header')

    <main class="module-shell">
      <section class="module-header">
        <div>
          <span class="eyebrow">Application Management</span>
          <h1>Track and evaluate job applications</h1>
          <p>Review applications, move candidates through stages, and prepare for interviews.</p>
        </div>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <h2>Applications</h2>
          <span id="app-count">{{ $applications->count() }} entries</span>
        </div>
        <div class="table-scroll">
          <table class="data-table">
            <thead>
              <tr>
                <th>Candidate</th>
                <th>Job Position</th>
                <th>Status</th>
                <th>Cover Letter</th>
                <th>Decision</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="application-list">
              @forelse ($applications as $application)
                <tr>
                  <td>{{ $application->developerProfile->user->name }}</td>
                  <td>{{ $application->job->title }}</td>
                  <td><span class="badge badge-screened">{{ ucfirst($application->status) }}</span></td>
                  <td>{{ \Illuminate\Support\Str::limit($application->cover_letter, 60) ?: 'No letter' }}</td>
                  <td>{{ ucfirst($application->status) }}</td>
                  <td>
                    @if(auth()->check() && auth()->user()->isEnterprise())
                      <form method="POST" action="{{ route('applications.status', $application) }}" style="display:inline-flex; gap:0.5rem;">
                        @csrf
                        <select name="status" onchange="this.form.submit()">
                          <option value="pending" {{ $application->status === 'pending' ? 'selected' : '' }}>Pending</option>
                          <option value="review" {{ $application->status === 'review' ? 'selected' : '' }}>Review</option>
                          <option value="interview" {{ $application->status === 'interview' ? 'selected' : '' }}>Interview</option>
                          <option value="accepted" {{ $application->status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                          <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                      </form>
                    @else
                      <button class="button button-secondary button-sm" disabled>View</button>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center">No applications have been submitted yet.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <h2>Pipeline Board</h2>
          <p>Review and move candidates through the hiring process.</p>
        </div>
        <div class="view-toggles">
          <button class="toggle-button active" data-view="board">Board View</button>
          <button class="toggle-button" data-view="list">List View</button>
        </div>
        <div id="pipeline-board" class="pipeline-board">
          @foreach(['pending' => 'Applied', 'review' => 'Review', 'interview' => 'Interview', 'accepted' => 'Accepted', 'rejected' => 'Rejected'] as $status => $label)
            <div class="pipeline-column">
              <h3>{{ $label }}</h3>
              @foreach($applications->where('status', $status) as $application)
                <article class="candidate-card">
                  <h3>{{ $application->developerProfile->user->name }}</h3>
                  <span>{{ $application->job->title }}</span>
                </article>
              @endforeach
            </div>
          @endforeach
        </div>
      </section>
    </main>

    <footer class="page-footer">
      <p>Applications module tracks candidate progression, evaluations, and movement through the hiring pipeline.</p>
    </footer>
  </div>
  <script src="script.js"></script>
</body>
</html>
