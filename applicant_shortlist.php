<?php
// filepath: c:\xampp\htdocs\Project2\applicant_shortlist.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle status update (fix table name)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ap_id'], $_POST['status'])) {
    $ap_id = intval($_POST['ap_id']);
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE applictions SET status = ? WHERE Ap_id = ?");
    $stmt->bind_param("si", $status, $ap_id);
    $stmt->execute();
    $stmt->close();
    echo "<script>alert('Status updated!');window.location='applicant_shortlist.php';</script>";
    exit();
}

// Fetch from the view instead of the raw tables
$sql = "SELECT * FROM shortlisted_applicants_view";
$result = $conn->query($sql);

$applications = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $applications[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>FairHireSA | Applicant Shortlist Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f7fafd;
      color: #333;
    }
    /* HEADER */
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
    /* MAIN CONTAINER */
    .container {
      max-width: 900px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      min-height: 80vh;
    }
    h1 {
      color: #0077cc;
      margin-bottom: 20px;
      font-weight: 700;
      text-align: center;
    }
    /* SEARCH BAR */
    .search-bar {
      margin-bottom: 20px;
      text-align: right;
    }
    .search-bar input {
      width: 250px;
      padding: 10px 15px;
      border-radius: 8px;
      border: 1.5px solid #ccc;
      font-size: 1em;
      transition: border-color 0.3s;
    }
    .search-bar input:focus {
      border-color: #0077cc;
      outline: none;
    }
    /* TABLE */
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.95em;
      min-width: 600px;
      flex-grow: 1;
    }
    thead {
      background-color: #0077cc;
      color: white;
    }
    thead th {
      padding: 14px 12px;
      text-align: left;
    }
    tbody tr {
      border-bottom: 1px solid #ddd;
    }
    tbody tr:nth-child(even) {
      background: #f9fbfd;
    }
    tbody td {
      padding: 12px 10px;
      vertical-align: middle;
    }
    /* Buttons */
    .btn {
      padding: 8px 14px;
      font-size: 0.9em;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s;
      color: white;
    }
    .btn.shortlist {
      background-color: #28a745;
      margin-right: 8px;
    }
    .btn.shortlist:hover {
      background-color: #218838;
    }
    .btn.reject {
      background-color: #dc3545;
    }
    .btn.reject:hover {
      background-color: #c82333;
    }
    .btn.back {
      background-color: #6c757d;
    }
    .btn.back:hover {
      background-color: #5a6268;
    }
    .btn.done {
      background-color: #0077cc;
    }
    .btn.done:hover {
      background-color: #005fa3;
    }
    /* Status badges */
    .status {
      font-weight: 700;
      padding: 6px 12px;
      border-radius: 12px;
      color: white;
      display: inline-block;
    }
    .status.Pending {
      background-color: #ffc107;
      color: #212529;
    }
    .status.Shortlisted {
      background-color: #28a745;
    }
    .status.Rejected {
      background-color: #dc3545;
    }
    /* Action buttons in table cells */
    tbody td:last-child {
      display: flex;
      gap: 8px;
      align-items: center;
      height: 70px;
    }
    @media (max-width: 900px) {
      table {
        min-width: unset;
        font-size: 0.9em;
      }
      .search-bar input {
        width: 100%;
        margin-bottom: 12px;
      }
      header {
        flex-direction: column;
        align-items: flex-start;
      }
      nav a {
        margin: 10px 0 0;
      }
      tbody td:last-child {
        height: auto;
        align-items: center;
      }
    }
    /* Container for bottom buttons */
    #bottomButtons {
      display: flex;
      justify-content: flex-end;
      gap: 15px;
      margin-top: 20px;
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
      transition: background 0.2s, color 0.2s;
      cursor: pointer;
      outline: none;
      display: inline-block;
    }
    .footer-btn:hover, .footer-btn:focus, .footer-btn:active {
      background-color: #005fa3;
      color: #fff;
    }
    @media (max-width: 900px) {
      .dashboard-sections {
        flex-direction: column;
        gap: 18px;
      }
      .section {
        min-width: unset;
      }
    }
  </style>
</head>
<body>
  <!-- HEADER -->
 
  <!-- HEADER -->
  <header>
    <div class="logo">
      <img src="job-fair-logo-template-find-job-job-fair-business-people-icon-isolated-white-background-job-fair-logo-template-find-job-job-277432656.webp" alt="FairHireSA Logo" />
      <span class="logo-text">FairHireSA</span>
    </div>
    <nav>
      <a href="welcome_m.php">Dashboard</a>
      <a href="update_jobs.php"><i class="bi bi-plus-circle" style="margin-right:6px;"></i>Post Job</a>
      <a href="view_applicants.php"><i class="bi bi-people-fill" style="margin-right:6px;"></i>View Applicants</a>
      <a href="update_jobs.php"><i class="bi bi-pencil-square" style="margin-right:6px;"></i>Update Jobs</a>
      <a class="logout" href="login.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
  </header>
  <div class="container">
    <h1>Applicant Shortlist Dashboard</h1>
    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Search by Application ID, Qualification, or Skills..." />
    </div>
    <table id="applicantsTable" aria-label="Shortlisted Applicants">
      <thead>
        <tr>
          <th>Application ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Cell Number</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($applications)): ?>
          <tr>
            <td colspan="5" style="text-align:center; padding:20px; color:#777;">
              No shortlisted applicants found.
            </td>
          </tr>
        <?php else: foreach ($applications as $app): ?>
          <tr>
            <td><?php echo htmlspecialchars($app['applicant_id']); ?></td>
            <td><?php echo htmlspecialchars($app['applicant_name']); ?></td>
            <td><?php echo htmlspecialchars($app['email']); ?></td>
            <td><?php echo htmlspecialchars($app['cellno']); ?></td>
            <td>
              <span class="status Shortlisted">Shortlisted</span>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
    <div id="bottomButtons">
      <button id="backBtn" class="btn back">Back</button>
      <button id="doneBtn" class="btn done">Done</button>
    </div>
  </div>
  <script>
    // Search/filter functionality
    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('input', function() {
      const filter = this.value.toLowerCase();
      const rows = document.querySelectorAll('#applicantsTable tbody tr');
      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
      });
    });
    // Back button action
    document.getElementById('backBtn').addEventListener('click', () => {
      window.history.back();
    });
    // Done button action
    document.getElementById('doneBtn').addEventListener('click', () => {
      alert('You have completed reviewing applicants.');
    });
  </script>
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
    document.getElementById('footerModal').onclick = function(e) {
      if(e.target === this) this.style.display = 'none';
    }
  </script>
</body>
</html>

