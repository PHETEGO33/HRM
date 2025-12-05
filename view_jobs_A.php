<?php
// filepath: c:\xampp\htdocs\Project2\view_jobs_A.php

session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Get applicant's aid from session
$aid = null;
if (isset($_SESSION['pid'])) {
    $pid = $_SESSION['pid'];
    $stmt = $conn->prepare("SELECT aid FROM applicant WHERE pid = ?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $stmt->bind_result($aid);
    $stmt->fetch();
    $stmt->close();
}

// Handle application submission
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['job_id']) && $aid) {
    $job_id = intval($_POST['job_id']);
    // Prevent duplicate applications
    $stmt = $conn->prepare("SELECT ap_id FROM applications WHERE aid = ? AND job_id = ?");
    $stmt->bind_param("ii", $aid, $job_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        $message = "You have already applied for this job.";
    } else {
        $stmt->close();
        $applied_at = date('Y-m-d H:i:s');
        $status = "Pending";
        $stmt = $conn->prepare("INSERT INTO applications (aid, job_id, applied_at, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $aid, $job_id, $applied_at, $status);
        if ($stmt->execute()) {
            $message = "Application submitted successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Fetch active jobs
$jobs = [];
$result = $conn->query("SELECT job_id, tittle, description, location, employment_type FROM jobs WHERE status='Open'");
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
    main {
      flex-grow: 1;
      max-width: 1000px;
      margin: 30px auto 0 auto;
      padding: 20px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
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
    .action-btn {
      background: #0077cc;
      color: #fff;
      border: none;
      border-radius: 6px;
      padding: 6px 12px;
      margin-right: 6px;
      cursor: pointer;
      font-size: 0.95rem;
      font-weight: 600;
    }
    .action-btn:hover {
      background: #005fa3;
    }
    .action-btn:focus {
      outline: none;
      box-shadow: 0 0 0 2px rgba(0, 119, 204, 0.5);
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
    }
    .back-btn:hover {
      background: #005fa3;
    }
    .message {
      margin: 18px 0 0 0;
      text-align: center;
      font-weight: bold;
      color: #007700;
    }
    @media (max-width: 900px) {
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
      <a href="welcome_A.php"><i class="bi bi-house-fill" style="margin-right: 6px;"></i> Dashboard</a>
      <a href="view_jobs_A.php"><i class="bi bi-people-fill" style="margin-right:6px;"></i>Apply</a>
      <a href="Applicant_status.php"><i class="bi bi-pencil-square" style="margin-right:6px;"></i>Status</a>
      <a href="login.php"><i class="bi bi-box-arrow-right" style="margin-right: 6px;"></i> Logout</a>
    </nav>
  </header>

  <!-- CONTENT -->
  <main>
    <h1>Available Jobs</h1>
    <p style="text-align:center; color:#555; margin-bottom:18px;">
      Click <b>Apply</b> next to a job to submit your application.
    </p>
    <?php if ($message): ?>
      <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php
if (isset($_GET['success']) && $_GET['success'] === 'applied') {
    echo '<div class="message">Application submitted successfully!</div>';
}
if (isset($_GET['error'])) {
    $msg = "An error occurred.";
    if ($_GET['error'] === 'already_applied') $msg = "You have already applied for this job.";
    elseif ($_GET['error'] === 'no_applicant') $msg = "Applicant record not found.";
    elseif ($_GET['error'] === 'apply_failed') $msg = "Could not submit application. Please try again.";
    elseif ($_GET['error'] === 'missing_job') $msg = "No job selected.";
    echo '<div class="message" style="color:red;">' . htmlspecialchars($msg) . '</div>';
}
?>
    <table class="jobs-table">
      <thead>
        <tr>
          <th>Title</th>
          <th>Description</th>
          <th>Location</th>
          <th>Type</th>
          <th>Action</th>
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
              <?php if ($aid): ?>
                <a href="job_application.php?job_id=<?php echo $job['job_id']; ?>" class="action-btn">Apply</a>
              <?php else: ?>
                <span style="color:#888;">Login to apply</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
    <!-- Back Button -->
    <form action="welcome_A.php" method="get" style="margin-top:20px;">
      <button class="back-btn" type="submit">← Back to Dashboard</button>
    </form>
  </main>
  <footer style="background:#222; color:#fff; padding:24px 0 12px 0; text-align:center; margin-top:40px; position:relative;">
    <div class="footer-icons" style="margin-bottom:10px;">
      <a href="https://facebook.com" target="_blank" aria-label="Facebook" style="color:#fff;margin:0 8px;font-size:1.3em;"><i class="bi bi-facebook"></i></a>
      <a href="https://twitter.com" target="_blank" aria-label="Twitter" style="color:#fff;margin:0 8px;font-size:1.3em;"><i class="bi bi-twitter"></i></a>
      <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn" style="color:#fff;margin:0 8px;font-size:1.3em;"><i class="bi bi-linkedin"></i></a>
      <a href="mailto:info@fairhiresa.com" aria-label="Email" style="color:#fff;margin:0 8px;font-size:1.3em;"><i class="bi bi-envelope-fill"></i></a>
    </div>
    <div style="margin-bottom:10px;">
      <button class="footer-btn" onclick="showFooterModal('about')" style="background:none;border:none;color:#ffd700;font-weight:bold;cursor:pointer;margin:0 6px;">About Us</button>
      <button class="footer-btn" onclick="showFooterModal('feedback')" style="background:none;border:none;color:#ffd700;font-weight:bold;cursor:pointer;margin:0 6px;">Feedback</button>
      <button class="footer-btn" onclick="showFooterModal('help')" style="background:none;border:none;color:#ffd700;font-weight:bold;cursor:pointer;margin:0 6px;">Help</button>
      <button class="footer-btn" onclick="showFooterModal('privacy')" style="background:none;border:none;color:#ffd700;font-weight:bold;cursor:pointer;margin:0 6px;">Privacy & Policy</button>
      <button class="footer-btn" onclick="showFooterModal('terms')" style="background:none;border:none;color:#ffd700;font-weight:bold;cursor:pointer;margin:0 6px;">Terms & Conditions</button>
    </div>
    <div style="margin-top:12px; color:#bbb;">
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
