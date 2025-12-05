<?php
// filepath: c:\xampp\htdocs\Project2\login.php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$login_error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $role = $_POST['mng'] ?? '';

    if (!$user || !$pass || !$role) {
        $login_error = "Please fill in all fields and select your role.";
    } else {
        // Handle special case for 'admin' manager login
        if ($user === "admin" && $pass === "admin" && $role === "manager") {
            $_SESSION['username'] = "admin";
            $_SESSION['user_type'] = "manager";
            header("Location: welcome_m.php");
            exit();
        }

        // Handle applicant login (plain text password check)
        $stmt = $conn->prepare("SELECT pid, password, role, username, email FROM persons WHERE (username = ? OR email = ?) AND role = ?");
        $stmt->bind_param("sss", $user, $user, $role);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($pid, $dbPassword, $dbRole, $dbUsername, $dbEmail);
            $stmt->fetch();

            // Plain text password check
            if ($pass === $dbPassword) {
                $_SESSION['pid'] = $pid;
                $_SESSION['username'] = $dbUsername;
                $_SESSION['user_type'] = $dbRole;
                
                if ($dbRole === "manager") {
                    header("Location: welcome_m.php");
                    exit();
                } elseif ($dbRole === "applicant") {
                    header("Location: welcome_A.php");
                    exit();
                } else {
                    $login_error = "Unknown user role.";
                }
            } else {
                $login_error = "Invalid username/email, password, or role.";
            }
        } else {
            $login_error = "User not registered or incorrect role selected.";
        }
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8" />
 <title>FairHireSA | Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
 <style>
 @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');

 body {
 margin: 0;
 font-family: 'Montserrat', sans-serif;
 background: #f0f4f9;
 display: flex;
 flex-direction: column;
min-height: 100vh;
 color: #333;
 } 

 header {
background-color:  rgba(0, 0, 0, 0.7);
 color: white;
padding: 15px 30px;
 display: flex;
 align-items: center;
 gap: 15px;
 }

 .logo img {
 height: 40px;
 }

 .logo-text {
 font-weight: 700;
 font-size: 1.6rem;
 user-select: none;
 }

 main {
 flex-grow: 1;
 max-width: 520px;
 margin: 60px auto;
 background: white;
 padding: 50px 60px;
 border-radius: 16px;
 box-shadow: 0 12px 32px rgba(0,0,0,0.12);
 text-align: center;
 }

 main h1 {
 margin-bottom: 30px;
 color: #0077cc;
 font-weight: 700;
 font-size: 2rem;
 }

 form {
 display: flex;
 flex-direction: column;
 gap: 28px;
 }

 label {
 font-weight: 600;
 text-align: left;
 }

 input[type="text"],
 input[type="password"] {
 padding: 16px 18px;
 font-size: 1.1rem;
 border: 1.5px solid #ccc;
 border-radius: 10px;
 transition: border-color 0.3s;
 }

 input[type="text"]:focus,
 input[type="password"]:focus {
 border-color: #0077cc;
  outline: none;
 box-shadow: 0 0 8px rgba(0,119,204,0.3);
 }
 button {
 background-color: #0077cc;
 color: white;
 font-weight: 700;
 font-size: 1.2rem;
 border: none;
 border-radius: 12px;
 padding: 14px;
 cursor: pointer;
 transition: background-color 0.3s;
 user-select: none;
 }

 button:hover {
 background-color: #005fa3;
 }

 .error-message,
 .login-error {
 color: #dc3545;
 font-size: 0.9rem;
 text-align: left;
 }

 .login-error {
 text-align: center;
 margin-bottom: 20px;
 }

 .links {
 margin-top: 20px;
 font-size: 0.9rem;
 }

 .links a {
 color: #0077cc;
 text-decoration: none;
}

 .links a:hover {
 text-decoration: underline;
 }

 footer {
 background-color: #000 !important;
 color: white;
 text-align: center;
 padding: 24px 20px 10px 20px;
 font-size: 0.95rem;
 user-select: none;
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

  .role-select {
   display: flex;
   justify-content: center;
   gap: 30px;
   margin-bottom: 10px;
   margin-top: 10px;
  }

  .role-select label {
   font-weight: 600;
   margin-right: 6px;
  }
 </style>
</head>
<body>
 <header>
  <div class="logo">
   <img src="job-fair-logo-template-find-job-job-fair-business-people-icon-isolated-white-background-job-fair-logo-template-find-job-job-277432656.webp" alt="FairHireSA Logo" />
  </div>
  <div class="logo-text">FairHireSA</div>
  <nav style="margin-left: auto;">
   <a href="index.php" style="color: white; text-decoration: none; font-weight: 600; margin-left: 20px;">Home</a>
  </nav>
 </header>

 <main>
  <h1>Login</h1>

  <?php if ($login_error): ?>
   <div class="login-error"><?= htmlspecialchars($login_error) ?></div>
  <?php endif; ?>

  <form id="loginForm" action="login.php" method="POST" novalidate>
   <div>
    <div class="role-select">
     <label>
      <input type="radio" id="mng" name="mng" value="manager" required <?= (isset($_POST['mng']) && $_POST['mng']==='manager' ? 'checked' : '') ?> />
      Manager
     </label>
     <label>
      <input type="radio" id="appl" name="mng" value="applicant" <?= (isset($_POST['mng']) && $_POST['mng']==='applicant' ? 'checked' : '') ?> />
      Applicant
     </label>
   </div>
    <label for="username">Username or Email:</label>
 <input type="text" id="username" name="username" required placeholder="Enter your username or email"
       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" />
    <div class="error-message" id="usernameError">Please enter your username.</div>
   </div>
   <div>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required placeholder="Enter your password" />
    <div class="error-message" id="passwordError">Please enter your password.</div>
   </div>
   <button type="submit">Log In</button>
  </form>
 <div class="links">
 Don't have an account? <a href="register.php">Register here</a>.
 </div>
 </main>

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

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

 <script>
 const form = document.getElementById('loginForm');

 form.addEventListener('submit', (e) => {
 // client-side validations
 e.preventDefault();

 // hide error messages first
 document.getElementById('usernameError').style.display = 'none';
 document.getElementById('passwordError').style.display = 'none';

 let valid = true;
 const username = form.username.value.trim();
 const password = form.password.value.trim();
 const role = form.mng.value;

 if (!username) {
 document.getElementById('usernameError').style.display = 'block';
 valid = false;
 }

 if (!password) {
 document.getElementById('passwordError').style.display = 'block';
 valid = false;

}

 if (!role) {
 alert('Please select Manager or Applicant.');
 valid = false;

}

 if (valid) {
 form.submit();  // submit to login.php
 }
 });
 </script>

</body>
</html>