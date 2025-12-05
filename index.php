<?php
// filepath: c:\xampp\htdocs\Project2\index.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all jobs from the jobs table
$jobs = [];
$result = $conn->query("SELECT tittle, description, location, employment_type FROM jobs ORDER BY job_id DESC");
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
  <meta charset="UTF-8" />
  <title>FairHireSA | Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap');
    body, html {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      font-family: 'Montserrat', sans-serif;
      color: rgb(10, 57, 212);
      background: linear-gradient(rgba(240, 245, 248, 0.7), rgba(233, 237, 240, 0.7));
      background-size: cover;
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
      color: rgb(10, 57, 212);
      text-decoration: underline;
    }
    .main-section {
      flex: 1 1 auto;
      min-height: 100vh;
      width: 100vw;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      align-items: center;
      background: linear-gradient(rgba(240, 245, 248, 0.7), rgba(233, 237, 240, 0.7));
      padding: 0;
    }
    .jobs-section {
      background: #fff;
      border-radius: 16px;
      padding: 40px 20px;
      margin: 0 auto;
      width: 100%;
      max-width: 1400px;
      box-shadow: 0 4px 18px rgba(0,0,0,0.13);
      min-height: 80vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .jobs-section h2 {
      color: rgb(10, 57, 212);
      margin-bottom: 32px;
      font-size: 2.2rem;
      font-weight: 700;
      text-align: center;
      text-shadow: 0 2px 8px rgba(0,0,0,0.18);
    }
    .job-listing {
      background: rgba(0,0,0,0.04);
      border-radius: 10px;
      padding: 18px 20px;
      margin-bottom: 18px;
      color: #222;
      box-shadow: 0 2px 8px rgba(0,0,0,0.10);
      position: relative;
      transition: box-shadow 0.2s;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .job-listing:hover {
      box-shadow: 0 8px 24px rgba(10,57,212,0.13);
      background: rgba(10,57,212,0.05);
    }
    .job-title {
      font-size: 1.2rem;
      font-weight: 700;
      color: rgb(10, 57, 212);
      margin-bottom: 8px;
    }
    .job-meta {
      font-size: 1rem;
      margin-bottom: 6px;
      color: #0077cc;
    }
    .job-desc {
      font-size: 1rem;
      color: #222;
      margin-bottom: 12px;
    }
    .btn-primary {
      background-color: #0077cc;
      border: none;
      font-weight: 600;
      border-radius: 8px;
      transition: background 0.2s;
    }
    .btn-primary:hover {
      background-color: #005fa3;
    }
    @media (max-width: 1200px) {
      .jobs-section {
        max-width: 100%;
        padding: 30px 5px;
      }
      .job-listing img {
        height: 120px;
      }
    }
    @media (max-width: 900px) {
      .jobs-section {
        padding: 18px 2px;
      }
      .job-listing img {
        height: 100px;
      }
    }
    @media (max-width: 768px) {
      .jobs-section {
        padding: 10px 2px;
      }
      .job-listing img {
        height: 80px;
      }
      .job-title {
        font-size: 1rem;
      }
      .job-meta, .job-desc {
        font-size: 0.9rem;
      }
    }
    @media (max-width: 480px) {
      .jobs-section h2 {
        font-size: 1.3rem;
      }
      .job-listing img {
        height: 60px;
      }
      .job-title {
        font-size: 0.95rem;
      }
      .job-meta, .job-desc {
        font-size: 0.85rem;
      }
      .btn-primary {
        font-size: 0.95rem;
        padding: 8px 0;
      }
    }
    footer {
      background-color: #000;
      padding: 18px 30px;
      text-align: center;
      font-size: 0.95rem;
      user-select: none;
      color: #fff;
      margin-top: auto;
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
      <a href="index.php">Home</a>
      <a href="login.php">Post a Job</a>
      <a href="login.php">View Jobs</a>
      <a href="login.php">
        <i class="bi bi-person-circle" style="margin-right:6px;"></i>Login
      </a>
    </nav>
  </header>
  <!-- MAIN SECTION --> 
  <h1 style="text-align: center;"> <strong>Welcome To FairHire SA</strong></h1>
  <P style="text-align: center;">Eliminating nepotism, promoting fairness. </P>
  <p style="text-align: center;">Get your qualified chance at employment.</p>
  <section class="main-section">
    <div class="jobs-section">
      <h2>All Job Listings</h2>
      <div class="container-fluid">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
          <?php if (empty($jobs)): ?>
            <div class="col"><div class="job-listing">No jobs posted yet.</div></div>
          <?php else: foreach ($jobs as $job): ?>
            <div class="col">
              <div class="job-listing h-100 d-flex flex-column">
                <!-- You can add a default image or use a field from your DB if you have one -->
                <img src="software-engineer.jpeg.jpg" alt="Job Image">
                <div class="job-title"><?php echo htmlspecialchars($job['tittle']); ?></div>
                <div class="job-meta"><?php echo htmlspecialchars($job['employment_type']); ?> | <?php echo htmlspecialchars($job['location']); ?></div>
                <div class="job-desc"><?php echo htmlspecialchars($job['description']); ?></div>
                <a href="hr_login.html" class="btn btn-primary mt-auto">Apply</a>
              </div>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </div>
  </section>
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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

