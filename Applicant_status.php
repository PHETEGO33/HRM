<?php
// filepath: c:\xampp\htdocs\Project2\Applicant_status.php

session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Check if applicant is logged in
if (!isset($_SESSION['pid'])) {
    die("You must be logged in as an applicant to view your application status.");
}

// Get applicant's aid
$pid = $_SESSION['pid'];
$stmt = $conn->prepare("SELECT aid FROM applicant WHERE pid = ?");
$stmt->bind_param("i", $pid);
$stmt->execute();
$stmt->bind_result($aid);
$stmt->fetch();
$stmt->close();

if (!$aid) {
    die("Applicant record not found.");
}

// Fetch all applications for this applicant from 'applictions'
$result = $conn->query("SELECT a.Ap_id, a.applied_at, a.status, j.tittle 
                        FROM applictions a
                        JOIN jobs j ON a.job_id = j.job_id
                        WHERE a.aid = $aid
                        ORDER BY a.applied_at DESC");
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
  <title>Check Application Status - FairHireSA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      font-family: 'Montserrat', sans-serif;
      background-color: #f8faff;
    }
    .main-content {
      flex: 1 0 auto;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f0f4f8;
      margin: 0;
      padding: 0;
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
      max-width: 700px;
      margin: 80px auto;
      background: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      text-align: center;
    }

    h1 {
      color: #0077cc;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 30px;
    }
    th, td {
      padding: 12px 10px;
      border-bottom: 1px solid #e0e0e0;
      text-align: left;
    }
    th {
      background: #0077cc;
      color: #fff;
    }
    .status-message {
      font-size: 1.1em;
      font-weight: bold;
      padding: 8px 0;
    }
    .Pending {
      color: #ffc107;
    }
    .Shortlisted {
      color: #28a745;
    }
    .Rejected {
      color: #dc3545;
    }
    .notfound {
      color: #6c757d;
    }
     footer {
      background-color: #000;
      color: white;
      text-align: center;
      padding: 32px 0 18px 0;
      font-size: 0.95rem;
      user-select: none;
      margin-top: auto;
      width: 100vw;
      min-height: 120px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      box-sizing: border-box;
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
  <header>
    <div class="logo">
      <img src="job-fair-logo-template-find-job-job-fair-business-people-icon-isolated-white-background-job-fair-logo-template-find-job-job-277432656.webp" alt="FairHireSA Logo" />
      <span class="logo-text">FairHireSA</span>
    </div>
    <nav>
      <a href="welcome_A.php">Dashboard</a>
      <a href="view_jobs_A.php"><i class="bi bi-plus-circle" style="margin-right:6px;"></i>Apply</a>
    
      <a class="logout" href="login.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
  </header>

  <div class="container">
    <h1>Your Application Status</h1>
    <?php if (empty($applications)): ?>
      <div class="status-message notfound">You have not applied for any jobs yet.</div>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Application ID</th>
            <th>Job Title</th>
            <th>Applied At</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($applications as $app): ?>
          <tr>
            <td><?php echo htmlspecialchars($app['Ap_id']); ?></td>
            <td><?php echo htmlspecialchars($app['tittle']); ?></td>
            <td><?php echo htmlspecialchars($app['applied_at']); ?></td>
            <td class="status-message <?php echo htmlspecialchars($app['status']); ?>">
              <?php
                if ($app['status'] === 'Pending') {
                  echo '<span style="color:#ffc107;"><i class="bi bi-clock-history"></i> Pending</span>';
                } elseif ($app['status'] === 'Shortlisted') {
                  echo '<span style="color:#28a745;"><i class="bi bi-check-circle"></i> Shortlisted</span>';
                } elseif ($app['status'] === 'Rejected') {
                  echo '<span style="color:#dc3545;"><i class="bi bi-x-circle"></i> Rejected</span>';
                } else {
                  echo htmlspecialchars($app['status']);
                }
              ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <footer>
    <div class="footer-icons">
      <a href="https://facebook.com" target="_blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
      <a href="https://twitter.com" target="_blank" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
      <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
      <a href="mailto:info@fairhiresa.com" aria-label="Email"><i class="bi bi-envelope-fill"></i></a>
    </div>
    <div class="footer-btn-group">
      <button class="footer-btn" data-bs-toggle="modal" data-bs-target="#aboutModal">About Us</button>
      <button class="footer-btn" data-bs-toggle="modal" data-bs-target="#feedbackModal">Feedback</button>
      <button class="footer-btn" data-bs-toggle="modal" data-bs-target="#helpModal">Help</button>
      <button class="footer-btn" data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy & Policy</button>
      <button class="footer-btn" data-bs-toggle="modal" data-bs-target="#termsModal">Terms & Conditions</button>
    </div>
    <div style="margin-top:12px;">
      &copy; 2025 FairHireSA. All rights reserved.
    </div>
  </footer>
</body>
</html>
