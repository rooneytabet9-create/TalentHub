<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub | Enterprise Reports</title>
  <link rel="stylesheet" href="/css/styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html,
    body {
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
    .charts-row {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 2rem;
      margin-top: 2rem;
    }

    .charts-row .card {
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      padding: 2rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      display: flex;
      flex-direction: column;
    }

    .charts-row .chart-container {
      position: relative;
      height: 350px;
      width: 100%;
    }

    @media (max-width: 768px) {
      .charts-row {
        grid-template-columns: 1fr;
      }
    }

    .module-header {
      margin-bottom: 3rem;
      padding-bottom: 2rem;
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

    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
      font-size: 0.95rem;
      color: #6366f1;
      text-decoration: none;
      font-weight: 600;
    }

    .back-link:hover {
      text-decoration: underline;
    }

    .posting-actions {
      display: flex;
      justify-content: flex-end;
      margin-top: 1.75rem;
    }

    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.7);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      z-index: 999;
    }

    .modal-overlay.active {
      display: flex;
    }

    .modal {
      background: white;
      border-radius: 14px;
      width: min(720px, 100%);
      max-height: calc(100vh - 4rem);
      overflow-y: auto;
      box-shadow: 0 20px 60px rgba(15, 23, 42, 0.25);
      padding: 2rem;
      position: relative;
    }

    .modal h3 {
      margin-bottom: 1rem;
      font-size: 1.2rem;
      color: #111827;
    }

    .modal p {
      color: #4b5563;
      margin-bottom: 1.5rem;
      line-height: 1.6;
    }

    .modal-field {
      display: grid;
      gap: 0.5rem;
      margin-bottom: 1rem;
    }

    .modal-field label {
      font-weight: 600;
      color: #111827;
    }

    .modal-field input,
    .modal-field textarea {
      width: 100%;
      border: 1px solid #d1d5db;
      border-radius: 0.5rem;
      padding: 0.85rem 1rem;
      font-size: 0.95rem;
      color: #111827;
      background: #f9fafb;
    }

    .modal-field textarea {
      min-height: 140px;
      resize: vertical;
    }

    .modal-close {
      position: absolute;
      top: 1rem;
      right: 1rem;
      width: 2.5rem;
      height: 2.5rem;
      border: none;
      border-radius: 999px;
      background: #f3f4f6;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 1.1rem;
      color: #4b5563;
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 0.75rem;
      margin-top: 1rem;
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
      background: #6366f1;
      color: #ffffff;
      border: 1px solid #6366f1;
    }

    button.button.button-secondary {
      display: block;
      margin-left: auto;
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
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>
  <div class="page shell" data-page="reports">
    @include('admin.enterprises.includes.header')

    <main class="module-shell">

      @if (session('success'))
        <div class="success-message" style="background:#d1fae5;color:#047857;padding:1rem;border-radius:6px;margin-bottom:1.5rem;border-left:4px solid #047857;">
          <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
      @endif

      @if (session('error'))
        <div class="alert-message" style="background:#fee2e2;color:#dc2626;padding:1rem;border-radius:6px;margin-bottom:1.5rem;border-left:4px solid #dc2626;">
          <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
      @endif

      <section class="module-header">
        <div>
          <h2 style="font-size:2rem;font-weight:700;color:#1b1b1b;margin-bottom:0.25rem;">Hello, {{ auth()->user()->enterprise?->name ?? auth()->user()->company_name ?? auth()->user()->name }} !</h2>
          <span class="eyebrow">Reporting & Analytics</span>
          <h1>Analyze hiring performance and pipeline health</h1>
          <p>Generate recruitment reports, export results, and check offer acceptance metrics.</p>
        </div>
      </section>

      <div class="charts-row">
        <div class="panel-card">
          <div class="panel-card-header">
            <h2><i class="fas fa-chart-bar" style="color:#6366f1;margin-right:0.5rem;"></i>Recruitment Statistics</h2>
          </div>
          <div class="chart-container">
            <canvas id="recruitmentBarChart"></canvas>
          </div>
        </div>
        <div class="panel-card">
          <div class="panel-card-header">
            <h2><i class="fas fa-chart-pie" style="color:#a855f7;margin-right:0.5rem;"></i>Applicants by Department</h2>
          </div>
          <div class="chart-container">
            <canvas id="departmentPieChart"></canvas>
          </div>
        </div>
      </div>

      <div class="panel-card" style="margin-top:2rem;">
        <div class="panel-card-header">
          <h2>Analytics & Funnel Summary</h2>
          <p>Tabular breakdown of the recruitment pipeline metrics and department distribution.</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2.5rem; margin-top: 1rem;">
          <div>
            <h3 style="font-size: 1.05rem; font-weight: 700; margin-bottom: 1rem; color: #1b1b1b; display: flex; align-items: center; gap: 0.5rem;">
              <span style="display: inline-block; width: 8px; height: 8px; background: #6366f1; border-radius: 50%;"></span>
              Recruitment Pipeline Funnel
            </h3>
            <div class="table-scroll">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Stage</th>
                    <th>Count</th>
                    <th>Conversion Rate</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><strong>Applications Received</strong></td>
                    <td>120</td>
                    <td>100.0%</td>
                  </tr>
                  <tr>
                    <td><strong>Interviews Conducted</strong></td>
                    <td>80</td>
                    <td>66.7%</td>
                  </tr>
                  <tr>
                    <td><strong>Offers Accepted</strong></td>
                    <td>45</td>
                    <td>37.5%</td>
                  </tr>
                  <tr>
                    <td><strong>Candidates Rejected</strong></td>
                    <td>35</td>
                    <td>29.2%</td>
                  </tr>
                  <tr>
                    <td><strong>Internships Registered</strong></td>
                    <td>20</td>
                    <td>16.7%</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div>
            <h3 style="font-size: 1.05rem; font-weight: 700; margin-bottom: 1rem; color: #1b1b1b; display: flex; align-items: center; gap: 0.5rem;">
              <span style="display: inline-block; width: 8px; height: 8px; background: #a855f7; border-radius: 50%;"></span>
              Department Distribution
            </h3>
            <div class="table-scroll">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Department</th>
                    <th>Applicants Count</th>
                    <th>Share Percentage</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><strong>Engineering</strong></td>
                    <td>40</td>
                    <td>40.0%</td>
                  </tr>
                  <tr>
                    <td><strong>Design</strong></td>
                    <td>20</td>
                    <td>20.0%</td>
                  </tr>
                  <tr>
                    <td><strong>Data</strong></td>
                    <td>15</td>
                    <td>15.0%</td>
                  </tr>
                  <tr>
                    <td><strong>Marketing</strong></td>
                    <td>15</td>
                    <td>15.0%</td>
                  </tr>
                  <tr>
                    <td><strong>Human Resources</strong></td>
                    <td>10</td>
                    <td>10.0%</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
  <script>
    const departmentCtx = document.getElementById('departmentPieChart');

    new Chart(departmentCtx, {
      type: 'pie',
      data: {
        labels: ['Engineering', 'Design', 'Data', 'Marketing', 'Human Resources'],
        datasets: [{
          label: 'Department Distribution',
          data: [40, 20, 15, 15, 10],
          backgroundColor: [
            '#4e73df',
            '#1cc88a',
            '#36b9cc',
            '#f6c23e',
            '#e74a3b'
          ],
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom'
          },
          title: {
            display: true,
            text: 'Department Recruitment Percentage'
          }
        }
      }
    });
  </script>
  <script>
    const recruitmentCtx = document.getElementById('recruitmentBarChart');

    new Chart(recruitmentCtx, {
      type: 'bar',
      data: {
        labels: ['Applications', 'Interviews', 'Accepted', 'Rejected', 'Internships'],
        datasets: [{
          label: 'Recruitment Overview',
          data: [120, 80, 45, 35, 20],
          backgroundColor: [
            '#4e73df',
            '#1cc88a',
            '#36b9cc',
            '#e74a3b',
            '#f6c23e'
          ],
          borderRadius: 8,
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true
          }
        },
        plugins: {
          legend: {
            display: false
          },
          title: {
            display: true,
            text: 'Recruitment Management System Analytics'
          }
        }
      }
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>
