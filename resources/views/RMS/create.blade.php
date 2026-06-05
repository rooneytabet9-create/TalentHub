<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | Create Job Posting</title>
  <link rel="stylesheet" href="/css/styles.css" />
</head>
<body>
  <div class="page shell" data-page="jobs-create">
    @include('RMS.includes.header')

    <main class="module-shell">
      <section class="module-header">
        <div>
          <span class="eyebrow">Job Management</span>
          <h1>Create New Job Posting</h1>
          <p>Fill in the details below to create a new job posting.</p>
        </div>
      </section>

      <section class="panel-card">
        <form id="job-form" class="form-layout" method="POST" action="{{ route('jobs.store') }}">
          @csrf
          <div class="form-section">
            <h2>Basic Information</h2>

            <div class="form-group">
              <label for="title">Position Title *</label>
              <input type="text" id="title" name="title" required placeholder="e.g., Senior Backend Engineer" value="{{ old('title') }}" />
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="department">Department</label>
                <select id="department" name="department">
                  <option value="">Select Department</option>
                  <option value="Engineering" {{ old('department') === 'Engineering' ? 'selected' : '' }}>Engineering</option>
                  <option value="Design" {{ old('department') === 'Design' ? 'selected' : '' }}>Design</option>
                  <option value="Human Resources" {{ old('department') === 'Human Resources' ? 'selected' : '' }}>Human Resources</option>
                  <option value="Quality" {{ old('department') === 'Quality' ? 'selected' : '' }}>Quality</option>
                  <option value="Sales" {{ old('department') === 'Sales' ? 'selected' : '' }}>Sales</option>
                  <option value="Marketing" {{ old('department') === 'Marketing' ? 'selected' : '' }}>Marketing</option>
                  <option value="Operations" {{ old('department') === 'Operations' ? 'selected' : '' }}>Operations</option>
                </select>
              </div>

              <div class="form-group">
                <label for="location">Location</label>
                <select id="location" name="location">
                  <option value="">Select Location</option>
                  <option value="On-site" {{ old('location') === 'On-site' ? 'selected' : '' }}>On-site</option>
                  <option value="Remote" {{ old('location') === 'Remote' ? 'selected' : '' }}>Remote</option>
                  <option value="Hybrid" {{ old('location') === 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                </select>
              </div>
            </div>
          </div>

          <div class="form-section">
            <h2>Job Details</h2>

            <div class="form-group">
              <label for="description">Job Description *</label>
              <textarea id="description" name="description" rows="8" required placeholder="Describe the role, responsibilities, and expectations...">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
              <label for="requirements">Requirements *</label>
              <textarea id="requirements" name="requirements" rows="6" required placeholder="List required qualifications, skills, and experience...">{{ old('requirements') }}</textarea>
            </div>

            <div class="form-group">
              <label for="benefits">Benefits</label>
              <textarea id="benefits" name="benefits" rows="4" placeholder="List benefits and perks offered...">{{ old('benefits') }}</textarea>
            </div>
          </div>

          <div class="form-section">
            <h2>Timeline</h2>

            <div class="form-row">
              <div class="form-group">
                <label for="salary_min">Salary Range (Min)</label>
                <input type="number" id="salary_min" name="salary_min" placeholder="Minimum salary" value="{{ old('salary_min') }}" />
              </div>

              <div class="form-group">
                <label for="salary_max">Salary Range (Max)</label>
                <input type="number" id="salary_max" name="salary_max" placeholder="Maximum salary" value="{{ old('salary_max') }}" />
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="deadline">Application Deadline</label>
                <input type="date" id="deadline" name="deadline" value="{{ old('deadline') }}" />
              </div>

              <div class="form-group">
                <label for="status">Initial Status *</label>
                <select id="status" name="status" required>
                  <option value="Draft" {{ old('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                  <option value="Pending Approval" {{ old('status') === 'Pending Approval' ? 'selected' : '' }}>Pending Approval</option>
                  <option value="Published" {{ old('status') === 'Published' ? 'selected' : '' }}>Published</option>
                </select>
              </div>
            </div>
          </div>

          <div class="form-actions">
            <a href="{{ route('jobs') }}" class="button button-secondary">Cancel</a>
            <button type="submit" class="button button-primary">Create Job Posting</button>
          </div>
        </form>
      </section>
    </main>
  </div>
  <script src="script.js"></script>
</body>
</html>
