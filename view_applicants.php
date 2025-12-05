<?php
// filepath: c:\xampp\htdocs\Project2\view_applicants.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle status update BEFORE fetching applicants
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Ap_id'], $_POST['new_status'])) {
    $Ap_id = intval($_POST['Ap_id']);
    $new_status = $_POST['new_status'];

    // Get applicant email for this application
    $get_email = $conn->prepare("SELECT p.email, p.name FROM applictions a
        JOIN applicant ap ON a.aid = ap.aid
        JOIN persons p ON ap.pid = p.pid
        WHERE a.Ap_id = ?");
    $get_email->bind_param("i", $Ap_id);
    $get_email->execute();
    $get_email->bind_result($email, $name);
    $get_email->fetch();
    $get_email->close();

    // Update status
    $stmt = $conn->prepare("UPDATE applictions SET status = ? WHERE Ap_id = ?");
    $stmt->bind_param("si", $new_status, $Ap_id);
    $stmt->execute();
    $stmt->close();

    // Send email if status is APPROVED
    if ($new_status === "APPROVED" && $email) {
        $subject = "FairHireSA: Application Approved";
        $body = "Dear $name,\n\nCongratulations! Your application has been APPROVED.\n\nBest regards,\nFairHireSA Team";
        $headers = "From: no-reply@fairhiresa.com";
        mail($email, $subject, $body, $headers);
    }

    // Reload page to show updated status
    header("Location: view_applicants.php");
    exit();
}

// Fetch applicants who have applied for jobs
$sql = "SELECT a.Ap_id, p.username, p.email, j.tittle AS job_title, a.status
        FROM applictions a
        JOIN applicant ap ON a.aid = ap.aid
        JOIN persons p ON ap.pid = p.pid
        JOIN jobs j ON a.job_id = j.job_id
        ORDER BY a.applied_at DESC";
$result = $conn->query($sql);

$applicants = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $applicants[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Applicants | FairHireSA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: 'Montserrat', sans-serif;
      background: #f0f4f8;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .container {
      max-width: 800px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 0 10px #ccc;
      padding: 30px;
      flex: 1 0 auto;
    }
    h2 { color: #0077cc; text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #e0e0e0; padding: 10px 8px; text-align: left; }
    th { background: #0077cc; color: #fff; }
    a { color: #0077cc; text-decoration: none; }
    a:hover { text-decoration: underline; }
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
    footer {
      background-color: #000;
      color: white;
      text-align: center;
      padding: 24px 20px 10px 20px;
      font-size: 0.95rem;
      user-select: none;
      margin-top: auto;
      width: 100%;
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
        padding: 15px;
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
      <a href="welcome_m.php">Dashboard</a>
      <a href="update_jobs.php"><i class="bi bi-plus-circle" style="margin-right:6px;"></i>Post Job</a>
      <a href="applicant_shortlist.php"><i class="bi bi-people-fill" style="margin-right:6px;"></i>Shortlist Applicants</a>
      <a href="update_jobs.php"><i class="bi bi-pencil-square" style="margin-right:6px;"></i>Update Jobs</a>
      <a class="logout" href="login.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
  </header>
  <div class="container">
    <h2><i class="bi bi-people-fill"></i> Applicants</h2>
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Job Applied</th>
          <th>Email</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($applicants)): ?>
          <tr><td colspan="4" style="text-align:center;">No applicants found.</td></tr>
        <?php else: foreach ($applicants as $app): ?>
          <tr>
            <td><?php echo htmlspecialchars($app['username']); ?></td>
            <td><?php echo htmlspecialchars($app['job_title']); ?></td>
            <td><?php echo htmlspecialchars($app['email']); ?></td>
            <td>
              <form method="post" style="display:inline;">
                <input type="hidden" name="Ap_id" value="<?php echo $app['Ap_id']; ?>">
                <select name="new_status">
                  <option value="Pending" <?php if($app['status']=='Pending') echo 'selected'; ?>>Pending</option>
                  <option value="Shortlisted" <?php if($app['status']=='Shortlisted') echo 'selected'; ?>>Shortlisted</option>
                  <option value="Rejected" <?php if($app['status']=='Rejected') echo 'selected'; ?>>Rejected</option>
                  <option value="APPROVED" <?php if($app['status']=='APPROVED') echo 'selected'; ?>>APPROVED</option>
                </select>
                <button type="submit">Update</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
    <div style="margin-top:18px;text-align:center;">
      <a href="welcome_m.php">&larr; Back to Dashboard</a>
    </div>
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