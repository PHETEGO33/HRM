<?php
session_start();
if (!isset($_SESSION['pid']) || !isset($_SESSION['username']) || $_SESSION['user_type'] !== 'applicant') {
    header("Location: login.html");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all jobs from the jobs table
$jobs = [];
$result = $conn->query("SELECT job_id, tittle, description, location, employment_type, job_image FROM jobs ORDER BY job_id DESC");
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Interactive Job Listings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    header {
      background: rgba(0, 0, 0, 0.7);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      color: white;
    }
    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .logo img {
      height: 45px;
      border-radius: 5px;
    }
    .logo-text {
      font-weight: 700;
      font-size: 1.8rem;
    }
    nav {
      display: flex;
      gap: 20px;
    }
    nav a {
      color: #fff;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.2s;
    }
    nav a:hover {
      color: #ffd700;
    }
    .logout {
      color: #fff;
      font-weight: bold;
    }
    .job-card {
      transition: transform 0.3s, box-shadow 0.3s;
      cursor: pointer;
    }
    .job-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    .job-listing img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 8px;
    }
    .btn-apply {
      background-color: #198754;
      color: white;
      transition: background-color 0.3s;
    }
    .btn-apply:hover {
      background-color: #146c43;
    }
    .save-job {
      position: absolute;
      top: 10px;
      right: 10px;
      background: white;
      padding: 6px;
      border-radius: 50%;
      cursor: pointer;
      transition: transform 0.2s;
    }
    .save-job:hover {
      transform: scale(1.2);
    }
    .hidden {
      display: none !important;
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
      width: 100%;
      display: flex;
      justify-content: center;
      gap: 24px;
    }
    .footer-icons a {
      color: #fff;
      font-size: 1.7em;
      transition: color 0.2s;
    }
    .footer-icons a:hover {
      color: #0077cc;
    }
    .footer-btn-group {
      width: 100%;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px;
      margin-bottom: 8px;
    }
    .footer-btn {
      background-color: #0077cc;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 8px 18px;
      font-weight: 600;
      font-size: 0.95rem;
      transition: background 0.2s, color 0.2s;
      cursor: pointer;
      outline: none;
      margin: 4px 0;
    }
    .footer-btn:hover, .footer-btn:focus, .footer-btn:active {
      background-color: #005fa3;
      color: #fff;
    }
    @media (max-width: 600px) {
      footer { padding: 18px 0 10px 0; font-size: 0.85rem; }
      .footer-btn { font-size: 0.85rem; padding: 7px 10px; }
      .footer-icons a { font-size: 1.2em; }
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
      <a href="welcome_A.php">Home</a>
      <a href="view_jobs_A.php">View Jobs</a>
      <a href="Applicant_status.php">Check Application Status</a>
      <a href="profile.php" class="profile-link" style="display:flex;align-items:center;gap:7px;">
        <?php
          // Fetch profile image for navbar
          $profile_img = "profile_images/default.png";
          if (isset($_SESSION['pid'])) {
            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
            $pid = $_SESSION['pid'];
            $stmt = $conn->prepare("SELECT profile_image FROM persons WHERE pid=?");
            $stmt->bind_param("i", $pid);
            $stmt->execute();
            $stmt->bind_result($img);
            if ($stmt->fetch() && $img) $profile_img = "profile_images/" . htmlspecialchars($img);
            $stmt->close();
            $conn->close();
          }
        ?>
        <img src="<?php echo $profile_img; ?>" alt="Profile" style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid #fff;">
        <i class="bi bi-person-circle"></i> Profile
      </a>
      <a class="logout" href="index.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
  </header>

<div class="container py-5">
  <h1 class="text-center mb-4">Available Jobs</h1>

  <!-- Search Bar -->
  <div class="row mb-4">
    <div class="col-md-8 offset-md-2">
      <div class="input-group">
        <input type="text" id="jobSearch" class="form-control" placeholder="Search by title or location...">
        <button class="btn btn-primary" id="searchBtn">
          <i class="bi bi-search"></i> Search
        </button>
      </div>
    </div>
  </div>

  <!-- Job Listings -->
  <div class="row g-4" id="jobList">
    <?php if (empty($jobs)): ?>
      <div class="col"><div class="job-listing">No jobs posted yet.</div></div>
    <?php else: foreach ($jobs as $job): ?>
      <div class="col-md-4 job-card"
           data-title="<?php echo htmlspecialchars($job['tittle']); ?>"
           data-location="<?php echo htmlspecialchars($job['location']); ?>">
        <div class="job-listing h-100 p-3 border rounded bg-white position-relative">
          <span class="save-job"><i class="bi bi-heart"></i></span>
          <?php
            $img = !empty($job['job_image']) ? 'job_images/' . htmlspecialchars($job['job_image']) : 'job_images/default.jpg';
          ?>
          <img src="<?php echo $img; ?>" alt="Job Image" onerror="this.src='job_images/default.jpg'">
          <div class="job-title fw-bold mt-2 fs-5"><?php echo htmlspecialchars($job['tittle']); ?></div>
          <div class="job-meta text-muted"><?php echo htmlspecialchars($job['employment_type']); ?> | <?php echo htmlspecialchars($job['location']); ?></div>
          <div class="job-desc mt-2"><?php echo htmlspecialchars($job['description']); ?></div>
          <button class="btn btn-apply mt-3" data-bs-toggle="modal" data-bs-target="#jobModal<?php echo $job['job_id']; ?>">View Details</button>
        </div>
      </div>
      <!-- Modal for this job -->
      <div class="modal fade" id="jobModal<?php echo $job['job_id']; ?>" tabindex="-1" aria-labelledby="jobModalLabel<?php echo $job['job_id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"><?php echo htmlspecialchars($job['tittle']); ?></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <?php echo htmlspecialchars($job['description']); ?>
              <br><br>
              <strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?><br>
              <strong>Type:</strong> <?php echo htmlspecialchars($job['employment_type']); ?>
            </div>
            <div class="modal-footer">
              <a href="apply.php?job_id=<?php echo $job['job_id']; ?>" class="btn btn-success">Apply Now</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>

<?php
if (isset($_GET['success']) && $_GET['success'] === 'applied') {
    echo '<div class="alert alert-success text-center">Application submitted successfully!</div>';
}
if (isset($_GET['error'])) {
    echo '<div class="alert alert-danger text-center">Error: ' . htmlspecialchars($_GET['error']) . '</div>';
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Search functionality
  const searchBtn = document.getElementById('searchBtn');
  const searchInput = document.getElementById('jobSearch');
  const jobCards = document.querySelectorAll('.job-card');

  function searchJobs() {
    const query = searchInput.value.toLowerCase();
    jobCards.forEach(card => {
      const title = card.getAttribute('data-title').toLowerCase();
      const location = card.getAttribute('data-location').toLowerCase();
      if (title.includes(query) || location.includes(query)) {
        card.classList.remove('hidden');
      } else {
        card.classList.add('hidden');
      }
    });
  }

  searchBtn.addEventListener('click', searchJobs);
  searchInput.addEventListener('keyup', searchJobs);
</script>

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
</body>
</html>