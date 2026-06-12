<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub | Schedule Interview</title>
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

    .grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2rem;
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
    }

    .panel-card-header h2 {
      font-size: 1.25rem;
      font-weight: 700;
      color: #1b1b1b;
      margin-bottom: 0.5rem;
    }

    .panel-card-header p {
      color: #666;
      font-size: 0.9rem;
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

    .form-hint {
      font-size: 0.8rem;
      color: #999;
      margin-top: 0.25rem;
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

    .badge-scheduled {
      background: #e9d5ff;
      color: #6b21a8;
    }

    .badge-completed {
      background: #d1fae5;
      color: #047857;
    }

    .badge-cancelled {
      background: #fee2e2;
      color: #dc2626;
    }

    .badge-pending {
      background: #fef3c7;
      color: #d97706;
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

    .text-center {
      text-align: center;
      color: #999;
      padding: 2rem 1rem;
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

    /* Google Calendar Section */
    .google-calendar-section {
      margin-top: 2rem;
    }

    .google-calendar-embed {
      width: 100%;
      height: 500px;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
    }

    .google-calendar-link {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem 1.25rem;
      background: #f5f7ff;
      border: 1px solid #6366f1;
      border-radius: 6px;
      color: #6366f1;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.2s;
      margin-top: 1rem;
    }

    .google-calendar-link:hover {
      background: #6366f1;
      color: white;
    }

    .google-calendar-link i {
      font-size: 1.1rem;
    }

    .success-message {
      background: #d1fae5;
      color: #047857;
      padding: 1rem;
      border-radius: 6px;
      margin-bottom: 1.5rem;
      border-left: 4px solid #047857;
    }

    .alert-message {
      background: #fee2e2;
      color: #dc2626;
      padding: 1rem;
      border-radius: 6px;
      margin-bottom: 1.5rem;
      border-left: 4px solid #dc2626;
    }

    /* Generate Google Calendar Link button */
    .generate-cal-link {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.6rem 1.2rem;
      background: #4285f4;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 0.85rem;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.2s;
    }

    .generate-cal-link:hover {
      background: #3367d6;
      transform: translateY(-1px);
    }

    @media (max-width: 1024px) {
      .grid-2 {
        grid-template-columns: 1fr;
      }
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

      .form-row {
        grid-template-columns: 1fr;
      }

      .google-calendar-embed {
        height: 350px;
      }
    }
  </style>
</head>
<body>
  <div class="page shell" data-page="enterprise-interviews">
    @include('admin.enterprises.includes.header')

    <main class="module-shell">
      <section class="module-header">
        <div>
          <h2 style="font-size:2rem;font-weight:700;color:#1b1b1b;margin-bottom:0.25rem;">Hello, {{ auth()->user()->enterprise?->name ?? auth()->user()->company_name ?? auth()->user()->name }} !</h2>
          <span class="eyebrow">Interview Management</span>
          <h1>Schedule Interviews</h1>
          <p>Schedule interviews with candidates and sync with Google Calendar.</p>
        </div>
      </section>

      @if (session('success'))
        <div class="success-message">
          <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
      @endif

      @if (session('error'))
        <div class="alert-message">
          <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
      @endif

      <div class="grid-2">
        <!-- Schedule Interview Form -->
        <section class="panel-card">
          <div class="panel-card-header">
            <h2>
              <i class="fas fa-calendar-plus"></i> Schedule New Interview
            </h2>
            <p>Fill in the details to schedule an interview</p>
          </div>

          <form id="scheduleForm" onsubmit="handleScheduleSubmit(event)">
            <div class="form-group">
              <label for="candidate_name">
                <i class="fas fa-user"></i> Candidate Name
              </label>
              <input type="text" id="candidate_name" required placeholder="Enter candidate name">
            </div>

            <div class="form-group">
              <label for="position">
                <i class="fas fa-briefcase"></i> Position
              </label>
              <input type="text" id="position" required placeholder="e.g., Senior Laravel Developer">
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="interview_date">
                  <i class="fas fa-calendar"></i> Interview Date
                </label>
                <input type="date" id="interview_date" required min="{{ date('Y-m-d') }}">
              </div>

              <div class="form-group">
                <label for="interview_time">
                  <i class="fas fa-clock"></i> Interview Time
                </label>
                <input type="time" id="interview_time" required>
              </div>
            </div>

            <div class="form-group">
              <label for="interview_duration">
                <i class="fas fa-hourglass-half"></i> Duration (minutes)
              </label>
              <select id="interview_duration">
                <option value="30">30 minutes</option>
                <option value="45">45 minutes</option>
                <option value="60" selected>1 hour</option>
                <option value="90">1.5 hours</option>
                <option value="120">2 hours</option>
              </select>
            </div>

            <div class="form-group">
              <label for="interview_type">
                <i class="fas fa-video"></i> Interview Type
              </label>
              <select id="interview_type" required>
                <option value="in-person">In Person</option>
                <option value="phone">Phone Call</option>
                <option value="video">Video Call</option>
              </select>
            </div>

            <div class="form-group">
              <label for="meeting_link">
                <i class="fas fa-link"></i> Meeting Link (optional)
              </label>
              <input type="url" id="meeting_link" placeholder="e.g., Google Meet, Zoom link">
            </div>

            <div class="form-group">
              <label for="interview_notes">
                <i class="fas fa-sticky-note"></i> Interview Notes
              </label>
              <textarea id="interview_notes" rows="3" placeholder="Topics to discuss, requirements, etc."></textarea>
              <p class="form-hint">Optional: Add reminders or talking points for the interview</p>
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
              <button type="submit" class="button button-primary" style="width: 100%;">
                <i class="fas fa-check"></i> Schedule & Add to Google Calendar
              </button>
              <button type="button" class="generate-cal-link" style="width: 100%; justify-content: center;" onclick="generateGoogleCalendarLink()">
                <i class="fab fa-google"></i> Generate Google Calendar Link
              </button>
            </div>
          </form>
        </section>

        <!-- Google Calendar Embed + Scheduled Interviews -->
        <div>
          <section class="panel-card">
            <div class="panel-card-header">
              <h2>
                <i class="fab fa-google"></i> Google Calendar
              </h2>
              <p>Your scheduled interviews synced with Google Calendar</p>
            </div>
            <iframe
              src="https://calendar.google.com/calendar/embed?src=en.cm%23holiday%40group.v.calendar.google.com&ctz=Europe%2FParis"
              class="google-calendar-embed"
              frameborder="0"
              scrolling="no"
            ></iframe>
            <a href="https://calendar.google.com" target="_blank" rel="noopener" class="google-calendar-link">
              <i class="fab fa-google"></i> Open Google Calendar in new tab
            </a>
          </section>

          <section class="panel-card">
            <div class="panel-card-header">
              <h2>
                <i class="fas fa-history"></i> Upcoming Interviews
              </h2>
              <p id="scheduledCount">0 scheduled</p>
            </div>

            <div class="table-scroll">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Candidate</th>
                    <th>Position</th>
                    <th>Date & Time</th>
                    <th>Type</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody id="scheduledInterviewsBody">
                  <tr>
                    <td colspan="5">
                      <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>No interviews scheduled yet</h3>
                        <p>Use the form to schedule your first interview</p>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>
        </div>
      </div>

      <!-- Interview Notes History -->
      <section class="panel-card" style="margin-top: 2rem;">
        <div class="panel-card-header">
          <h2>
            <i class="fas fa-file-alt"></i> Interview Notes & History
          </h2>
          <p>Review all interview details and notes</p>
        </div>

        <div class="table-scroll">
          <table class="data-table" id="interviewHistoryTable">
            <thead>
              <tr>
                <th>Candidate</th>
                <th>Scheduled Date/Time</th>
                <th>Notes</th>
              </tr>
            </thead>
            <tbody id="interviewHistoryBody">
              <tr>
                <td colspan="3">
                  <div class="empty-state">
                    <p><i class="fas fa-sticky-note"></i> No interview notes recorded yet</p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // Store scheduled interviews in memory (would be DB-backed in production)
    let scheduledInterviews = JSON.parse(localStorage.getItem('talentHub_interviews') || '[]');

    function renderInterviews() {
      const tbody = document.getElementById('scheduledInterviewsBody');
      const countSpan = document.getElementById('scheduledCount');
      const historyBody = document.getElementById('interviewHistoryBody');

      countSpan.textContent = scheduledInterviews.length + ' scheduled';

      if (scheduledInterviews.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="5">
              <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No interviews scheduled yet</h3>
                <p>Use the form to schedule your first interview</p>
              </div>
            </td>
          </tr>
        `;
      } else {
        tbody.innerHTML = scheduledInterviews.map((interview, index) => `
          <tr>
            <td><strong>${interview.candidateName}</strong></td>
            <td>${interview.position}</td>
            <td>
              <i class="fas fa-calendar"></i> ${interview.date}
              <br>
              <i class="fas fa-clock"></i> ${interview.time} (${interview.duration} min)
            </td>
            <td>
              <span style="display: inline-block; padding: 0.25rem 0.5rem; background: #f0f0f0; border-radius: 4px; font-size: 0.85rem;">
                ${getTypeIcon(interview.type)} ${formatType(interview.type)}
              </span>
            </td>
            <td><span class="badge badge-scheduled">Scheduled</span></td>
          </tr>
        `).join('');
      }

      // History with notes
      const withNotes = scheduledInterviews.filter(i => i.notes);
      if (withNotes.length === 0) {
        historyBody.innerHTML = `
          <tr>
            <td colspan="3">
              <div class="empty-state">
                <p><i class="fas fa-sticky-note"></i> No interview notes recorded yet</p>
              </div>
            </td>
          </tr>
        `;
      } else {
        historyBody.innerHTML = withNotes.map(interview => `
          <tr>
            <td><strong>${interview.candidateName}</strong></td>
            <td>${interview.date} at ${interview.time}</td>
            <td style="font-size: 0.9rem; max-width: 500px; word-wrap: break-word;">${interview.notes}</td>
          </tr>
        `).join('');
      }
    }

    function getTypeIcon(type) {
      const icons = {
        'video': '<i class="fas fa-video"></i>',
        'phone': '<i class="fas fa-phone"></i>',
        'in-person': '<i class="fas fa-map-marker"></i>'
      };
      return icons[type] || '';
    }

    function formatType(type) {
      const types = {
        'video': 'Video',
        'phone': 'Phone',
        'in-person': 'In Person'
      };
      return types[type] || type;
    }

    function handleScheduleSubmit(event) {
      event.preventDefault();

      const interview = {
        id: Date.now(),
        candidateName: document.getElementById('candidate_name').value,
        position: document.getElementById('position').value,
        date: formatDate(document.getElementById('interview_date').value),
        time: document.getElementById('interview_time').value,
        duration: document.getElementById('interview_duration').value,
        type: document.getElementById('interview_type').value,
        meetingLink: document.getElementById('meeting_link').value,
        notes: document.getElementById('interview_notes').value
      };

      scheduledInterviews.push(interview);
      localStorage.setItem('talentHub_interviews', JSON.stringify(scheduledInterviews));

      renderInterviews();

      // Generate Google Calendar link
      const calLink = buildGoogleCalendarLink(interview);

      Swal.fire({
        icon: 'success',
        title: 'Interview Scheduled!',
        html: `
          <p style="margin-bottom: 15px;">Interview with <strong>${interview.candidateName}</strong> has been scheduled.</p>
          <a href="${calLink}" target="_blank" rel="noopener" class="generate-cal-link" style="display: inline-flex; padding: 8px 16px; text-decoration: none;">
            <i class="fab fa-google"></i> Add to Google Calendar
          </a>
        `,
        confirmButtonColor: '#6366f1',
        showConfirmButton: true,
        confirmButtonText: 'Close'
      });

      // Reset form
      document.getElementById('scheduleForm').reset();
    }

    function buildGoogleCalendarLink(interview) {
      const [year, month, day] = interview.date.split('-');
      const [hours, minutes] = (interview.time || '09:00').split(':');

      const startDate = new Date(year, month - 1, day, parseInt(hours), parseInt(minutes));
      const endDate = new Date(startDate.getTime() + (parseInt(interview.duration) * 60 * 1000));

      const formatCalDate = (date) => {
        return date.toISOString().replace(/[-:]/g, '').replace(/\.\d{3}/, '');
      };

      const params = new URLSearchParams({
        action: 'TEMPLATE',
        text: `Interview: ${interview.candidateName} - ${interview.position}`,
        dates: `${formatCalDate(startDate)}/${formatCalDate(endDate)}`,
        details: `Interview Type: ${formatType(interview.type)}${interview.meetingLink ? '\\n\\nMeeting Link: ' + interview.meetingLink : ''}${interview.notes ? '\\n\\nNotes: ' + interview.notes : ''}`,
        location: interview.meetingLink || (interview.type === 'in-person' ? 'Office' : 'Remote')
      });

      return `https://calendar.google.com/calendar/render?${params.toString()}`;
    }

    function generateGoogleCalendarLink() {
      const candidateName = document.getElementById('candidate_name').value;
      const position = document.getElementById('position').value;
      const dateVal = document.getElementById('interview_date').value;
      const timeVal = document.getElementById('interview_time').value;
      const duration = document.getElementById('interview_duration').value;
      const type = document.getElementById('interview_type').value;
      const meetingLink = document.getElementById('meeting_link').value;
      const notes = document.getElementById('interview_notes').value;

      if (!candidateName || !dateVal || !timeVal) {
        Swal.fire({
          icon: 'warning',
          title: 'Missing Information',
          text: 'Please fill in at least the candidate name, interview date, and time.',
          confirmButtonColor: '#6366f1'
        });
        return;
      }

      const interview = {
        candidateName, position,
        date: formatDate(dateVal),
        time: timeVal,
        duration, type,
        meetingLink, notes
      };

      const calLink = buildGoogleCalendarLink(interview);

      Swal.fire({
        icon: 'info',
        title: 'Google Calendar Link',
        html: `
          <p style="margin-bottom: 15px;">Click below to add this interview to your Google Calendar:</p>
          <a href="${calLink}" target="_blank" rel="noopener" class="generate-cal-link" style="display: inline-flex; padding: 8px 16px; text-decoration: none;">
            <i class="fab fa-google"></i> Open Google Calendar
          </a>
        `,
        confirmButtonColor: '#6366f1',
        showConfirmButton: true,
        confirmButtonText: 'Close'
      });
    }

    function formatDate(dateStr) {
      if (!dateStr) return '';
      const d = new Date(dateStr + 'T00:00:00');
      const month = String(d.getMonth() + 1).padStart(2, '0');
      const day = String(d.getDate()).padStart(2, '0');
      return `${d.getFullYear()}-${month}-${day}`;
    }

    // Initial render
    renderInterviews();

    // Set minimum date to today
    document.addEventListener('DOMContentLoaded', function() {
      const today = new Date().toISOString().split('T')[0];
      const dateInput = document.getElementById('interview_date');
      if (dateInput) {
        dateInput.setAttribute('min', today);
      }
    });
  </script>
</body>
</html>
