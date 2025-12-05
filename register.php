<?php
// filepath: c:\xampp\htdocs\Project2\register.php

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $cellno = trim($_POST['cellno'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $skills = trim($_POST['skills'] ?? '');
    $qualification = $_POST['qualification'] ?? '';
    $agree = $_POST['agree'] ?? '';
    $cert_uploaded = $_POST['cert_uploaded'] ?? '0';
    $role = "applicant"; // Only applicant registration allowed

    if (!$name || !$lastname || !$cellno || !$email || !$address || !$username || !$password || !$skills || !$qualification || !$agree) {
        $error = "Please fill in all required fields.";
    } else {
        $servername = "localhost";
        $dbuser = "root";
        $dbpass = "";
        $dbname = "fairhire";
        $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
        if ($conn->connect_error) {
            $error = "Database connection failed.";
        } else {
            // Check if username or email already exists
            $stmt = $conn->prepare("SELECT pid FROM persons WHERE username=? OR email=?");
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $error = "Username or email already exists.";
            } else {
                // Hash password
                $hashed = $password;

                // Insert into persons
                $stmt = $conn->prepare("INSERT INTO persons (username, password, name, lastname, cellno, email, address, skills, qualification, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssssssss", $username, $hashed, $name, $lastname, $cellno, $email, $address, $skills, $qualification, $role);
                if ($stmt->execute()) {
                    $pid = $stmt->insert_id;

                    // Handle certification upload
                    $cert_path = "";
                    if ($cert_uploaded === "1" && isset($_FILES['certification']) && $_FILES['certification']['error'] === UPLOAD_ERR_OK) {
                        $ext = strtolower(pathinfo($_FILES['certification']['name'], PATHINFO_EXTENSION));
                        if ($ext === "pdf") {
                            if (!is_dir("uploads")) mkdir("uploads");
                            $cert_path = "uploads/cert_" . $pid . "_" . time() . ".pdf";
                            move_uploaded_file($_FILES['certification']['tmp_name'], $cert_path);
                        }
                    }
                    $stmt2 = $conn->prepare("INSERT INTO applicant (pid, certification) VALUES (?, ?)");
                    $stmt2->bind_param("is", $pid, $cert_path);
                    $stmt2->execute();
                    $stmt2->close();

                    // Set session for applicant and redirect
                    session_start();
                    $_SESSION['pid'] = $pid;
                    $_SESSION['username'] = $username;
                    $_SESSION['user_type'] = $role;
                    header("Location: welcome_A.php");
                    exit();
                } else {
                    $error = "Registration failed. Please try again.";
                }
                $stmt->close();
            }
            $conn->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>FairHireSA | Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');
    body {
      margin: 0;
      font-family: 'Montserrat', sans-serif;
      background: #f7fafd;
      color: #333;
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
      max-width: 600px;
      background: white;
      margin: 40px auto;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    main h1 {
      margin-top: 0;
      margin-bottom: 20px;
      color: #0077cc;
      font-weight: 700;
      font-size: 2rem;
      text-align: center;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }
    label {
      font-weight: 600;
      margin-bottom: 6px;
      display: block;
    }
    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="password"],
    select {
      width: 100%;
      padding: 10px 14px;
      border: 1.5px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
      transition: border-color 0.3s;
    }
    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="tel"]:focus,
    input[type="password"]:focus,
    select:focus {
      outline: none;
      border-color: #0077cc;
      box-shadow: 0 0 8px rgba(0,119,204,0.3);
    }
    input[type="file"] {
      padding: 6px 4px;
    }
    .checkbox-container {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .checkbox-container input {
      width: 18px;
      height: 18px;
      cursor: pointer;
    }
    .error-message {
      color: #dc3545;
      font-size: 0.9rem;
      display: none;
    }
    button {
      background-color: #0077cc;
      color: white;
      font-weight: 700;
      font-size: 1.1rem;
      border: none;
      padding: 14px;
      border-radius: 12px;
      cursor: pointer;
      transition: background-color 0.3s;
      user-select: none;
    }
    button:hover {
      background-color: #005fa3;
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
    .popup {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0; top: 0;
      width: 100vw; height: 100vh;
      background: rgba(0,0,0,0.5);
      align-items: center;
      justify-content: center;
    }
    .popup-content {
      background: #fff;
      padding: 30px 24px;
      border-radius: 10px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.2);
      min-width: 300px;
      text-align: center;
    }
    .popup-content input[type="file"] {
      margin: 12px 0;
      width: 90%;
    }
    .popup-content button {
      margin-top: 12px;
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
      <a class="Login" href="login.php">Login</a>
    </nav>
  </header>
  <main>
    <h1>Create Your Account</h1>
    <?php if ($success): ?>
      <div style="color:green;text-align:center;margin-bottom:18px;"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div style="color:red;text-align:center;margin-bottom:18px;"><?php echo $error; ?></div>
    <?php endif; ?>
    <form id="registerForm" action="register.php" method="POST" enctype="multipart/form-data" novalidate>
      <div>
        <label for="name">Name *</label>
        <input type="text" id="name" name="name" required placeholder="Your name" />
      </div>
      <div>
        <label for="lastname">Last Name *</label>
        <input type="text" id="lastname" name="lastname" required placeholder="Your last name" />
      </div>
      <div>
        <label for="cellno">Cell Number *</label>
        <input type="tel" id="cellno" name="cellno" required placeholder="e.g. 0821234567" />
      </div>
      <div>
        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email" required placeholder="you@example.com" />
      </div>
      <div>
        <label for="address">Address *</label>
        <input type="text" id="address" name="address" required placeholder="Your address" />
      </div>
      <div>
        <label for="username">Username *</label>
        <input type="text" id="username" name="username" required placeholder="Choose a username" />
      </div>
      <div>
        <label for="password">Password *</label>
        <input type="password" id="password" name="password" required minlength="6" placeholder="Enter a strong password" />
      </div>
      <div>
        <label for="skills">Skills *</label>
        <input type="text" id="skills" name="skills" required placeholder="E.g. Java, Communication" />
      </div>
      <div>
        <label for="qualification">Highest Qualification *</label>
        <select id="qualification" name="qualification" required>
          <option value="" disabled selected>Select your qualification</option>
          <option>Matric</option>
          <option>Diploma</option>
          <option>Bachelor's Degree</option>
          <option>Honours Degree</option>
          <option>Master's Degree</option>
          <option>PhD</option>
        </select>
      </div>
      <div id="applicant_fields">
        <input type="hidden" name="cert_uploaded" id="cert_uploaded" value="0" />
        <input type="file" name="certification" id="certification" accept="application/pdf" style="display:none;" />
      </div>
      <div class="checkbox-container">
        <input type="checkbox" id="agree" name="agree" required />
        <label for="agree">I agree to the <a href="#" target="_blank" rel="noopener" style="color:#0077cc; text-decoration: underline;">Terms and Conditions</a> *</label>
      </div>
      <button type="submit">Register</button>
    </form>
    <!-- Applicant Certification Popup -->
    <div class="popup" id="applicantPopup">
      <div class="popup-content">
        <h3>Upload Your Certification (PDF)</h3>
        <input type="file" id="applicantCertInput" accept="application/pdf" required />
        <button type="button" onclick="submitApplicantCert()">Upload</button>
      </div>
    </div>
  </main>
  <footer>
    &copy; 2025 FairHireSA. All rights reserved.
  </footer>
  <script>
    // Always show applicant fields
    document.getElementById('applicant_fields').style.display = 'block';

    // Applicant popup submit
    function submitApplicantCert() {
      const certInput = document.getElementById('applicantCertInput');
      if (!certInput.files.length) {
        alert('Please select a PDF file.');
        return;
      }
      // Copy file to hidden input for form submission
      const mainCertInput = document.getElementById('certification');
      mainCertInput.files = certInput.files;
      document.getElementById('cert_uploaded').value = "1";
      document.getElementById('applicantPopup').style.display = 'none';
    }

    // Prevent form submission if required popup data is missing
    document.getElementById('registerForm').addEventListener('submit', function(e) {
      if (document.getElementById('cert_uploaded').value !== "1") {
        e.preventDefault();
        document.getElementById('applicantPopup').style.display = 'flex';
      }
    });
  </script>
</body>
</html>
