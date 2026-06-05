<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | Offers</title>
  <link rel="stylesheet" href="/css/styles.css" />
</head>
<body>
  <div class="page shell" data-page="offers">
    @include('RMS.includes.header')

    <main class="module-shell">
      <section class="module-header"> 
        <div>
          <span class="eyebrow">Offer Management</span>
          <h1>Create and track job offers</h1>
          <p>Manage offer letters, negotiate terms, and track candidate acceptance status.</p>
        </div>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <h2>Active Offers</h2>
          <span id="offer-count">6 entries</span>
        </div>
        <div class="table-scroll"> 
          <table class="data-table">
            <thead>
              <tr>
                <th>Candidate</th>
                <th>Position</th>
                <th>Status</th>
                <th>Salary</th>
                <th>Sent Date</th>
                <th>Deadline</th>
              </tr>
            </thead>
            <tbody id="offer-list">
              <tr>
                <td>Sarah Johnson</td>
                <td>Senior Backend Engineer</td>
                <td><span class="badge badge-pending">Pending</span></td>
                <td>$145,000</td>
                <td>Apr 18</td>
                <td>Apr 25</td>
              </tr>
              <tr>
                <td>Michael Chen</td>
                <td>Product Designer</td>
                <td><span class="badge badge-published">Accepted</span></td>
                <td>$95,000</td>
                <td>Apr 12</td>
                <td>Apr 19</td>
              </tr>
              <tr>
                <td>David Thompson</td>
                <td>HR Business Partner</td>
                <td><span class="badge badge-published">Accepted</span></td>
                <td>$88,000</td>
                <td>Apr 10</td>
                <td>Apr 17</td>
              </tr>
              <tr>
                <td>Emma Davis</td>
                <td>Senior Backend Engineer</td>
                <td><span class="badge badge-pending">Pending</span></td>
                <td>$150,000</td>
                <td>Apr 15</td>
                <td>Apr 22</td>
              </tr>
              <tr>
                <td>James Wilson</td>
                <td>QA Automation Engineer</td>
                <td><span class="badge badge-draft">Declined</span></td>
                <td>$78,000</td>
                <td>Apr 8</td>
                <td>Apr 15</td>
              </tr>
              <tr>
                <td>Lisa Martinez</td>
                <td>Product Designer</td>
                <td><span class="badge badge-pending">Pending</span></td>
                <td>$92,000</td>
                <td>Apr 16</td>
                <td>Apr 23</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="panel-card">
        <div class="panel-card-header">
          <h2>Offer Summary</h2>
        </div>
        <div id="offer-summary" class="metrics-grid">
          <div class="metric-card" style="border-left: 4px solid #6f5dff;">
            <span>Total Sent</span>
            <strong>6</strong>
          </div>
          <div class="metric-card" style="border-left: 4px solid #64e2ab;">
            <span>Accepted</span>
            <strong>2</strong>
          </div>
          <div class="metric-card" style="border-left: 4px solid #42d7ff;">
            <span>Pending</span>
            <strong>3</strong>
          </div>
          <div class="metric-card" style="border-left: 4px solid #ff6b6b;">
            <span>Declined</span>
            <strong>1</strong>
          </div>
        </div>
      </section>
    </main>
  </div>
  <script src="script.js"></script>
</body>
</html>
