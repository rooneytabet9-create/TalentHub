const navPages = [
  { href: 'dashboard.html', title: 'Dashboard' },
  { href: 'jobs.html', title: 'Jobs' },
  { href: 'candidates.html', title: 'Candidates' },
  { href: 'applications.html', title: 'Applications' },
  { href: 'interviews.html', title: 'Interviews' },
  { href: 'offers.html', title: 'Offers' },
  { href: 'reports.html', title: 'Reports' }
];

const sample = {
  pipeline: [
    { stage: 'Applied', value: 98, color: '#6f5dff' },
    { stage: 'Screened', value: 62, color: '#42d7ff' },
    { stage: 'Interview', value: 28, color: '#7c9aff' },
    { stage: 'Offer', value: 16, color: '#d3b3ff' },
    { stage: 'Hired', value: 5, color: '#64e2ab' },
  ],
  activity: [
    'New application submitted for Product Designer.',
    'Interview scheduled for Senior Backend Engineer.',
    'Offer sent to Marketing Manager candidate.',
    'Job posting for UX Researcher closed automatically.',
  ],
  jobs: [
    { title: 'Senior Backend Engineer', dept: 'Engineering', location: 'Hybrid', status: 'Published', applicants: 42, deadline: 'Jun 4' },
    { title: 'Product Designer', dept: 'Design', location: 'Remote', status: 'Published', applicants: 18, deadline: 'May 29' },
    { title: 'HR Business Partner', dept: 'Human Resources', location: 'On-site', status: 'Pending Approval', applicants: 9, deadline: 'Jun 7' },
    { title: 'QA Automation Engineer', dept: 'Quality', location: 'Hybrid', status: 'Draft', applicants: 0, deadline: 'TBD' },
  ],
  jobWorkflow: [
    { title: 'Draft', detail: 'Create job requisition', subtitle: 'FR41' },
    { title: 'Approval', detail: 'Awaiting HR review', subtitle: 'FR42' },
    { title: 'Published', detail: 'Visible on careers page', subtitle: 'FR43' },
    { title: 'Closed', detail: 'Applications no longer accepted', subtitle: 'FR48' },
  ],
  candidates: [
    { name: 'Amina Johnson', role: 'Product Designer', status: 'Shortlisted', tags: 'UX, Figma' },
    { name: 'Marco Silva', role: 'Senior Backend Engineer', status: 'Interview Scheduled', tags: 'Node.js, AWS' },
    { name: 'Lina Chen', role: 'HR Business Partner', status: 'Under Review', tags: 'Recruiting, Policy' },
  ],
  status: [
    { label: 'Under Review', count: 58 },
    { label: 'Shortlisted', count: 21 },
    { label: 'Interview Scheduled', count: 14 },
    { label: 'Offer Extended', count: 9 },
  ],
  applications: [
    { candidate: 'Amina Johnson', job: 'Product Designer', stage: 'Screened', score: '4.5/5' },
    { candidate: 'Marco Silva', job: 'Senior Backend Engineer', stage: 'Interview', score: '4.2/5' },
    { candidate: 'Elena Park', job: 'HR Business Partner', stage: 'Applied', score: 'N/A' },
  ],
  interviews: [
    { title: 'Senior Backend Engineer', candidate: 'Marco Silva', time: 'Tue 10:00 AM', type: 'Technical Interview' },
    { title: 'Product Designer', candidate: 'Amina Johnson', time: 'Wed 2:00 PM', type: 'Screening' },
  ],
  interviewRounds: [
    { title: 'Round 1', detail: 'HR screen' },
    { title: 'Round 2', detail: 'Technical interview' },
    { title: 'Round 3', detail: 'Final decision' },
  ],
  offers: [
    { candidate: 'Marco Silva', position: 'Senior Backend Engineer', salary: '$132k', status: 'Sent', response: 'Pending' },
    { candidate: 'Amina Johnson', position: 'Product Designer', salary: '$110k', status: 'Accepted', response: 'Accepted' },
  ],
  offerWorkflow: [
    { title: 'Draft Offer', detail: 'Create offer from candidate data' },
    { title: 'Approval', detail: 'Manager approval pending' },
    { title: 'Send to Candidate', detail: 'Email with secure response link' },
  ]
};

function renderDashboard() {
  document.getElementById('pipeline-summary').innerHTML = sample.pipeline.map(item => `
    <div class="metric-card" style="border-left: 4px solid ${item.color};">
      <span>${item.stage}</span>
      <strong>${item.value}</strong>
      <div class="progress-bar"><span style="width: ${Math.min(item.value, 100)}%"></span></div>
    </div>
  `).join('');

  document.getElementById('activity-feed').innerHTML = sample.activity.map(item => `<li>${item}</li>`).join('');
}
const el = document.querySelector('button.swal2-confirm.button-primary.swal2-styled');
if (el) {
  await setElementStyles(el, {
    'background-color': 'red',
    'border-color': 'red'
  });
  data = { success: true };
} else {
  data = { success: false, error: 'Element not found' };
}

function renderJobs() {
  document.getElementById('job-list').innerHTML = sample.jobs.map(job => `
    <tr>
      <td>${job.title}</td>
      <td>${job.dept}</td>
      <td>${job.location}</td>
      <td>${job.status}</td>
      <td>${job.applicants}</td>
      <td>${job.deadline}</td>
    </tr>
  `).join('');

  document.getElementById('job-workflow').innerHTML = sample.jobWorkflow.map(step => `
    <div class="offer-card">
      <h3>${step.title}</h3>
      <span>${step.subtitle}</span>
      <p>${step.detail}</p>
    </div>
  `).join('');
}

function renderCandidates() {
  document.getElementById('candidate-list').innerHTML = sample.candidates.map(person => `
    <article class="candidate-card">
      <h3>${person.name}</h3>
      <span>${person.role}</span>
      <p>${person.tags}</p>
      <strong>${person.status}</strong>
    </article>
  `).join('');

  document.getElementById('candidate-status').innerHTML = sample.status.map(item => `
    <div class="status-card">
      <h3>${item.label}</h3>
      <strong>${item.count}</strong>
    </div>
  `).join('');
}

function renderApplications() {
  document.getElementById('application-list').innerHTML = sample.applications.map(app => `
    <tr>
      <td>${app.candidate}</td>
      <td>${app.job}</td>
      <td>${app.stage}</td>
      <td>${app.score}</td>
      <td><button class="button button-secondary">View</button></td>
    </tr>
  `).join('');

  document.getElementById('pipeline-board').innerHTML = ['Applied', 'Screened', 'Interview', 'Offer'].map(stage => `
    <div class="pipeline-column">
      <h3>${stage}</h3>
      <div class="candidate-card">
        <h3>${sample.applications.find(app => app.stage === stage)?.candidate || 'No candidate'}</h3>
        <span>${sample.applications.find(app => app.stage === stage)?.job || 'Empty stage'}</span>
      </div>
    </div>
  `).join('');
}

function renderInterviews() {
  document.getElementById('interview-list').innerHTML = sample.interviews.map(item => `
    <article class="interview-card">
      <h3>${item.title}</h3>
      <span>${item.candidate}</span>
      <p>${item.time} • ${item.type}</p>
    </article>
  `).join('');

  document.getElementById('interview-rounds').innerHTML = sample.interviewRounds.map(item => `
    <div class="offer-card">
      <h3>${item.title}</h3>
      <p>${item.detail}</p>
    </div>
  `).join('');
}

function renderOffers() {
  document.getElementById('offer-list').innerHTML = sample.offers.map(item => `
    <tr>
      <td>${item.candidate}</td>
      <td>${item.position}</td>
      <td>${item.salary}</td>
      <td>${item.status}</td>
      <td>${item.response}</td>
    </tr>
  `).join('');

  document.getElementById('offer-workflow').innerHTML = sample.offerWorkflow.map(item => `
    <div class="offer-card">
      <h3>${item.title}</h3>
      <p>${item.detail}</p>
    </div>
  `).join('');
}

function setupViewToggle() {
  const buttons = document.querySelectorAll('.toggle-button');
  const board = document.getElementById('pipeline-board');
  if (!buttons.length || !board) return;
  buttons.forEach(button => {
    button.addEventListener('click', () => {
      buttons.forEach(btn => btn.classList.toggle('active', btn === button));
      if (button.dataset.view === 'list') {
        board.innerHTML = `
          <div class="table-scroll">
            <table class="data-table">
              <thead><tr><th>Candidate</th><th>Job</th><th>Stage</th><th>Score</th></tr></thead>
              <tbody>${sample.applications.map(app => `
                <tr><td>${app.candidate}</td><td>${app.job}</td><td>${app.stage}</td><td>${app.score}</td></tr>
              `).join('')}</tbody>
            </table>
          </div>
        `;
      } else {
        renderApplications();
      }
    });
  });
}

function setupAuthForms() {
  const loginForm = document.getElementById('login-form');
  const registerForm = document.getElementById('register-form');

  if (loginForm) {
    loginForm.addEventListener('submit', event => {
      event.preventDefault();
      window.location.href = 'dashboard.html';
    });
  }

  if (registerForm) {
    registerForm.addEventListener('submit', event => {
      event.preventDefault();
      window.location.href = 'dashboard.html';
    });
  }
}

function initPage() {
  const page = document.querySelector('[data-page]')?.dataset.page;
  if (!page) return;
  if (page === 'dashboard') renderDashboard();
  if (page === 'jobs') renderJobs();
  if (page === 'candidates') renderCandidates();
  if (page === 'applications') {
    renderApplications();
    setupViewToggle();
  }
  if (page === 'interviews') renderInterviews();
  if (page === 'offers') renderOffers();
  setupAuthForms();
}

initPage();
