<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['user_type'] !== 'manager') {
    header("Location: hr_login.html");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all jobs
$jobs = [];
$result = $conn->query("SELECT job_id, tittle, employment_type, location FROM jobs ORDER BY job_id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $jobs[] = $row;
    }
}
$conn->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_job_id'])) {
    $delete_id = intval($_POST['delete_job_id']);
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
    $stmt = $conn->prepare("DELETE FROM jobs WHERE job_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header("Location: welcome_m.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manager Dashboard | FairHireSA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap CSS and Icons CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap');
    body {
      font-family: 'Montserrat', 'Segoe UI', sans-serif;
      background-color: #f0f4f8;
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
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
    .dashboard-sections {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      justify-content: space-between;
      margin-top: 30px;
    }
    .section {
      flex: 1 1 45%;
      background: #f7fafd;
      border-radius: 10px;
      padding: 24px 18px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.07);
      min-width: 300px;
    }
    .section h2 {
      margin-top: 0;
      color: #0077cc;
      font-size: 1.3rem;
    }
    .section a, .section button {
      color: #0077cc;
      font-weight: 600;
      text-decoration: none;
      background: none;
      border: none;
      cursor: pointer;
      padding: 0;
      font-size: 1rem;
      transition: color 0.2s;
    }
    .section a:hover, .section button:hover {
      color: #005fa3;
      text-decoration: underline;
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
      transition: background 0.2s;
    }
    .action-btn:hover {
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
  <header>
    <div class="logo">
      <img src="job-fair-logo-template-find-job-job-fair-business-people-icon-isolated-white-background-job-fair-logo-template-find-job-job-277432656.webp" alt="FairHireSA Logo" />
      <span class="logo-text">FairHireSA</span>
    </div>
    <nav>
      <a href="welcome_m.php">Dashboard</a>
      <a href="view_jobs_M.php">View Jobs</a>
      <a href="update_jobs.php">Update Jobs</a>
      <a href="applicant_shortlist.php">Shortlist Applicants</a>
      <a href="view_applicants.php">View Applicants</a>
      <a class="logout" href="login.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
  </header>

  <main>
    <h1>Welcome, Manager <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    <div class="dashboard-sections">
      <!-- Section: Post a New Job -->
      <div class="section">
        <h2>📢 Post a New Job</h2>
        <p><a href="update_jobs.php">Click here to post a new vacancy</a></p>
      </div>
      <!-- Section: View Applications -->
      <div class="section">
        <h2>📄 Review Applications</h2>
        <p><a href="applicant_shortlist.php">Click here to view submitted applications</a></p>
      </div>
    </div>

    <!-- Section: Manage Jobs -->
    <div class="section" style="margin-top:40px;">
      <h2>🗂️ Manage Your Posted Jobs</h2>
      <table class="jobs-table">
        <thead>
          <tr>
            <th>Job Title</th>
            <th>Type</th>
            <th>Location</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($jobs)): ?>
            <tr><td colspan="4" style="text-align:center;">No jobs posted yet.</td></tr>
          <?php else: foreach ($jobs as $job): ?>
            <tr>
              <td><?php echo htmlspecialchars($job['tittle']); ?></td>
              <td><?php echo htmlspecialchars($job['employment_type']); ?></td>
              <td><?php echo htmlspecialchars($job['location']); ?></td>
              <td>
                <a href="edit_job.php?job_id=<?php echo $job['job_id']; ?>" class="action-btn">
                  <i class="bi bi-pencil-square"></i> Update
                </a>
                <form method="post" action="welcome_m.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this job?');">
                  <input type="hidden" name="delete_job_id" value="<?php echo $job['job_id']; ?>">
                  <button type="submit" class="action-btn" style="background:#dc3545;">
                    <i class="bi bi-trash"></i> Delete
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="footer-icons">
      <a href="https://facebook.com" target="_blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
      <a href="https://twitter.com" target="_blank" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
      <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
      <a href="mailto:info@fairhiresa.com" aria-label="Email"><i class="bi bi-envelope-fill"></i></a>
    </div>
    <div>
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

  <!-- Modals -->
  <div class="modal fade" id="aboutModal" tabindex="-1" aria-labelledby="aboutModalLabel" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="aboutModalLabel">About Us</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">FairHireSA is dedicated to promoting fairness and transparency in employment opportunities across South Africa.</div>
    </div></div>
  </div>
  <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="feedbackModalLabel">Feedback</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">We value your feedback! Please email us at feedback@fairhiresa.com or use our contact form.</div>
    </div></div>
  </div>
  <div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="helpModalLabel">Help</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">For assistance, visit our Help Center or contact our support team at help@fairhiresa.com.</div>
    </div></div>
  </div>
  <div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="privacyModalLabel">Privacy & Policy</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">Your privacy is important to us. Read our full privacy policy on our website for more details.</div>
    </div></div>
  </div>
  <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="termsModalLabel">Terms & Conditions</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">By using FairHireSA, you agree to our terms and conditions. Please review them carefully.</div>
    </div></div>
  </div>
  <!-- Bootstrap JS (for modals, if you use them) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>