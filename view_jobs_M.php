<?php
// filepath: c:\xampp\htdocs\Project2\view_jobs_M.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all jobs (open and closed)
$jobs = [];
$result = $conn->query("SELECT job_id, tittle, description, location, employment_type, status FROM jobs ORDER BY job_id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $jobs[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Available Jobs | FairHireSA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    header {
      background-color: rgba(0, 0, 0, 0.7);
      padding: 15px 30px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
    }
    .logo {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .logo img {
      height: 45px;
    }
    .logo-text {
      font-weight: 700;
      font-size: 1.8rem;
      letter-spacing: 1px;
      user-select: none;
      color: #fff;
    }
    nav {
      display: flex;
      gap: 24px;
    }
    nav a {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      font-size: 1.1rem;
      transition: color 0.2s;
    }
    nav a:hover {
      color: #ffd700;
      text-decoration: underline;
    }
    .logout {
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      margin-left: 24px;
    }
    .logout:hover {
      text-decoration: underline;
    }
    .container {
      max-width: 1000px;
      margin: 30px auto 0 auto;
      padding: 20px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      flex-grow: 1;
    }
    h1 {
      color: #0077cc;
      font-size: 2.2rem;
      margin-bottom: 10px;
      text-align: center;
    }
    .jobs-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      background: #fff;
    }
    .jobs-table th, .jobs-table td {
      border: 1px solid #e0e0e0;
      padding: 10px 8px;
      text-align: left;
    }
    .jobs-table th {
      background: #0077cc;
      color: #fff;
    }
    .status-open {
      color: #28a745;
      font-weight: bold;
    }
    .status-closed {
      color: #dc3545;
      font-weight: bold;
    }
    .back-btn {
      background: #0077cc;
      color: white;
      border: none;
      border-radius: 6px;
      padding: 6px 12px;
      cursor: pointer;
      font-size: 0.95rem;
      font-weight: 600;
      margin-top: 18px;
    }
    .back-btn:hover {
      background: #005fa3;
    }
    footer {
      background-color: #000;
      color: white;
      text-align: center;
      padding: 24px 20px 10px 20px;
      font-size: 0.95rem;
      user-select: none;
      margin-top: auto;
    }
    .footer-icons {
      margin-bottom: 10px;
    }
    .footer-icons a {
      color: #fff;
      margin: 0 10px;
      font-size: 1.5em;
      transition: color 0.2s;
    }
    .footer-icons a:hover {
      color: #0077cc;
    }
    .footer-btn {
      background-color: #0077cc;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 8px 18px;
      margin: 6px 8px 0 8px;
      font-weight: 600;
      font-size: 0.9rem;
      transition: background-color 0.2s, color 0.2s;
      cursor: pointer;
      outline: none;
      display: inline-block;
    }
    .footer-btn:hover, .footer-btn:focus, .footer-btn:active {
      background-color: #005fa3;
      color: #fff;
    }
    @media (max-width: 900px) {
      .container {
        padding: 10px;
      }
      .jobs-table { font-size: 0.9em; }
      header { flex-direction: column; align-items: flex-start; }
      nav a { margin: 10px 0 0; }
    }
  </style>
</head>
<body>
  <!-- HEADER -->
  <header>
    <div class="logo">
      <img src="job-fair-logo-template-find-job-job-fair-business-people-icon-isolated-white-background-job-fair-logo-template-find-job-job-277432656.webp" alt="FairHireSA Logo" />
      <span class="logo-text">FairHireSA</span>
    </div>
    <nav>
      <a href="welcome_m.php"><i class="bi bi-house-fill" style="margin-right: 6px;"></i> Dashboard</a>
      <a href="applicant_shortlist.php"><i class="bi bi-people-fill" style="margin-right:6px;"></i>Applications</a>
      <a href="update_jobs.php"><i class="bi bi-pencil-square" style="margin-right:6px;"></i>Post Jobs</a>
      <a href="view_applicants.php"><i class="bi bi-person-lines-fill" style="margin-right:6px;"></i> View Applicants</a>
      <a href="login.php"><i class="bi bi-box-arrow-right" style="margin-right: 6px;"></i> Logout</a>
    </nav>
  </header>

  <!-- CONTENT -->
  <div class="container">
    <h1>All Jobs (Open & Closed)</h1>
    <table class="jobs-table">
      <thead>
        <tr>
          <th>Title</th>
          <th>Description</th>
          <th>Location</th>
          <th>Type</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($jobs)): ?>
          <tr><td colspan="5" style="text-align:center;">No jobs posted yet.</td></tr>
        <?php else: foreach ($jobs as $job): ?>
          <tr>
            <td><?php echo htmlspecialchars($job['tittle']); ?></td>
            <td><?php echo htmlspecialchars($job['description']); ?></td>
            <td><?php echo htmlspecialchars($job['location']); ?></td>
            <td><?php echo htmlspecialchars($job['employment_type']); ?></td>
            <td>
              <?php if ($job['status'] === 'Open'): ?>
                <span class="status-open">Open</span>
              <?php else: ?>
                <span class="status-closed">Closed</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
    <!-- Back Button -->
    <form action="welcome_m.php" method="get">
      <button class="back-btn" type="submit">← Back to Dashboard</button>
    </form>
  </div>
  <footer>
    <div class="footer-icons">
      <a href="https://facebook.com" target="_blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
      <a href="https://twitter.com" target="_blank" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
      <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
      <a href="mailto:info@fairhiresa.com" aria-label="Email"><i class="bi bi-envelope-fill"></i></a>
    </div>
    <div>
      <button class="footer-btn" onclick="showFooterModal('about')">About Us</button>
      <button class="footer-btn" onclick="showFooterModal('feedback')">Feedback</button>
      <button class="footer-btn" onclick="showFooterModal('help')">Help</button>
      <button class="footer-btn" onclick="showFooterModal('privacy')">Privacy & Policy</button>
      <button class="footer-btn" onclick="showFooterModal('terms')">Terms & Conditions</button>
    </div>
    <div style="margin-top:12px;">
      &copy; 2025 FairHireSA. All rights reserved.
    </div>
  </footer>
  <!-- Simple Modal for Footer Info -->
  <div id="footerModal" style="display:none;position:fixed;z-index:9999;left:0;top:0;width:100vw;height:100vh;background:rgba(0,0,0,0.45);align-items:center;justify-content:center;">
    <div style="background:#fff;color:#222;max-width:400px;width:90%;border-radius:10px;padding:28px 20px;position:relative;box-shadow:0 8px 32px rgba(0,0,0,0.18);">
      <button onclick="document.getElementById('footerModal').style.display='none'" style="position:absolute;top:10px;right:16px;background:none;border:none;font-size:1.5rem;cursor:pointer;">&times;</button>
      <div id="footerModalContent"></div>
    </div>
  </div>
  <script>
    function showFooterModal(type) {
      const modal = document.getElementById('footerModal');
      const content = document.getElementById('footerModalContent');
      let html = '';
      if(type === 'about') {
        html = "<h3>About Us</h3><p>FairHireSA is dedicated to promoting fairness and transparency in employment opportunities across South Africa.</p>";
      } else if(type === 'feedback') {
        html = "<h3>Feedback</h3><p>We value your feedback! Please email us at feedback@fairhiresa.com or use our contact form.</p>";
      } else if(type === 'help') {
        html = "<h3>Help</h3><p>For assistance, visit our Help Center or contact our support team at help@fairhiresa.com.</p>";
      } else if(type === 'privacy') {
        html = "<h3>Privacy & Policy</h3><p>Your privacy is important to us. Read our full privacy policy on our website for more details.</p>";
      } else if(type === 'terms') {
        html = "<h3>Terms & Conditions</h3><p>By using FairHireSA, you agree to our terms and conditions. Please review them carefully.</p>";
      }
      content.innerHTML = html;
      modal.style.display = 'flex';
    }
    // Close modal on background click
    document.getElementById('footerModal').onclick = function(e) {
      if(e.target === this) this.style.display = 'none';
    }
  </script>
</body>
</html>
