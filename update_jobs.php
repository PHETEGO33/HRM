<?php
// filepath: c:\xampp\htdocs\Project2\update_jobs.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle job addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_job'])) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $employment_type = trim($_POST['employment_type'] ?? '');
    $status = trim($_POST['status'] ?? '');

    if ($title && $description && $location && $employment_type && $status) {
        $stmt = $conn->prepare("INSERT INTO jobs (tittle, description, location, employment_type, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $description, $location, $employment_type, $status);
        if ($stmt->execute()) {
            echo "<script>alert('Job added successfully!');window.location='update_jobs.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error adding job: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Please fill in all fields to add a job.');</script>";
    }
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['job_id'], $_POST['status']) && !isset($_POST['add_job'])) {
    $job_id = intval($_POST['job_id']);
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE jobs SET status = ? WHERE job_id = ?");
    $stmt->bind_param("si", $status, $job_id);
    $stmt->execute();
    $stmt->close();
    header("Location: update_jobs.php");
    exit();
}

// Fetch jobs
$jobs = [];
$result = $conn->query("SELECT job_id, tittle, employment_type, location, status FROM jobs");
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
  <title>Update Jobs | FairHireSA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    html, body { height: 100%; margin: 0; padding: 0; }
    body { font-family: 'Montserrat', sans-serif; background: #f0f4f8; min-height: 100vh; display: flex; flex-direction: column; }
    .container { max-width: 800px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 0 10px #ccc; padding: 30px; flex: 1 0 auto; }
    h2 { color: #0077cc; text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #e0e0e0; padding: 10px 8px; text-align: left; }
    th { background: #0077cc; color: #fff; }
    .action-btn { background: #0077cc; color: #fff; border: none; border-radius: 6px; padding: 6px 12px; margin-right: 6px; cursor: pointer; font-size: 0.95rem; transition: background 0.2s; }
    .action-btn:hover { background: #005fa3; }
    a { color: #0077cc; text-decoration: none; }
    a:hover { text-decoration: underline; }
    header { background-color: rgba(0, 0, 0, 0.7); padding: 15px 30px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; }
    .logo { display: flex; align-items: center; gap: 12px; }
    .logo img { height: 45px; }
    .logo-text { font-weight: 700; font-size: 1.8rem; letter-spacing: 1px; user-select: none; color: #fff; }
    nav { display: flex; gap: 24px; }
    nav a { color: #fff; text-decoration: none; font-weight: 600; font-size: 1.1rem; transition: color 0.2s; }
    nav a:hover { color: #ffd700; text-decoration: underline; }
    .logout { color: #fff; text-decoration: none; font-weight: bold; margin-left: 24px; }
    .logout:hover { text-decoration: underline; }
    .add-job-form { background: #f8f9fa; border-radius: 8px; padding: 18px 20px 10px 20px; margin-bottom: 28px; box-shadow: 0 2px 8px #e0e0e0; }
    .add-job-form label { display: block; margin-bottom: 6px; font-weight: 600; }
    .add-job-form input, .add-job-form textarea, .add-job-form select { width: 100%; padding: 7px 8px; margin-bottom: 12px; border-radius: 5px; border: 1px solid #ccc; font-size: 1rem; }
    .add-job-form button { background: #0077cc; color: #fff; border: none; border-radius: 6px; padding: 8px 18px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
    .add-job-form button:hover { background: #005fa3; }
    footer { background-color: #000; color: white; text-align: center; padding: 24px 20px 10px 20px; font-size: 0.95rem; user-select: none; margin-top: auto; width: 100%; }
    .footer-icons { margin-bottom: 10px; }
    .footer-icons a { color: #fff; margin: 0 10px; font-size: 1.5em; transition: color 0.2s; }
    .footer-icons a:hover { color: #0077cc; }
    .footer-btn { background-color: #0077cc; color: #fff; border: none; border-radius: 8px; padding: 8px 18px; margin: 6px 8px 0 8px; font-weight: 600; font-size: 0.9rem; transition: background-color 0.2s, color 0.2s; cursor: pointer; outline: none; display: inline-block; }
    .footer-btn:hover, .footer-btn:focus, .footer-btn:active { background-color: #005fa3; color: #fff; }
    @media (max-width: 900px) {
      .dashboard-sections { flex-direction: column; gap: 18px; }
      .section { min-width: unset; }
      .job-card { margin: 10px 0; }
      .container { padding: 5px; }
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
      <a href="update_jobs.php"><i class="bi bi-pencil-square" style="margin-right:6px;"></i>Update Jobs</a>
      <a class="logout" href="login.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
  </header>
  <div class="container">
    <h2><i class="bi bi-plus-circle"></i> Add a New Job</h2>
    <form class="add-job-form" method="POST" action="update_jobs.php">
      <input type="hidden" name="add_job" value="1">
      <label for="title">Job Title:</label>
      <input type="text" id="title" name="title" required>
      <label for="description">Description:</label>
      <textarea id="description" name="description" required></textarea>
      <label for="location">Location:</label>
      <input type="text" id="location" name="location" required>
      <label for="employment_type">Employment Type:</label>
      <select id="employment_type" name="employment_type" required>
        <option value="">Select type</option>
        <option value="Full-time">Full-time</option>
        <option value="Part-time">Part-time</option>
        <option value="Internship">Internship</option>
        <option value="Contract">Contract</option>
      </select>
      <label for="status">Status:</label>
      <select id="status" name="status" required>
        <option value="Open">Open</option>
        <option value="Closed">Closed</option>
      </select>
      <button type="submit">Add Job</button>
    </form>

    <h2><i class="bi bi-pencil-square"></i> Update or Delete Jobs</h2>
    <table>
      <thead>
        <tr>
          <th>Job Title</th>
          <th>Type</th>
          <th>Location</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($jobs)): ?>
          <tr><td colspan="5" style="text-align:center;">No jobs found.</td></tr>
        <?php else: foreach ($jobs as $job): ?>
          <tr>
            <td><?php echo htmlspecialchars($job['tittle']); ?></td>
            <td><?php echo htmlspecialchars($job['employment_type']); ?></td>
            <td><?php echo htmlspecialchars($job['location']); ?></td>
            <td>
              <form method="POST" action="update_jobs.php" style="display:inline;">
                <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                <select name="status">
                  <option value="Open" <?php if($job['status']=="Open") echo "selected"; ?>>Open</option>
                  <option value="Closed" <?php if($job['status']=="Closed") echo "selected"; ?>>Closed</option>
                </select>
                <button type="submit" class="action-btn"><i class="bi bi-pencil-square"></i> Update</button>
              </form>
            </td>
            <td>
              <!-- You can add delete functionality here if needed -->
              <!-- <button class="action-btn"><i class="bi bi-trash"></i> Delete</button> -->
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