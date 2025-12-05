<?php
// filepath: c:\xampp\htdocs\Project2\profile.php
session_start();
if (!isset($_SESSION['pid']) || $_SESSION['user_type'] !== 'applicant') {
    header("Location: login.php");
    exit();
}
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$pid = $_SESSION['pid'];
$message = "";

// Fetch applicant info (including disability and employment_status)
$stmt = $conn->prepare("SELECT p.name, p.lastname, p.email, p.cellno, p.profile_image, a.disability, a.employment_status 
                        FROM persons p 
                        JOIN applicant a ON p.pid = a.pid 
                        WHERE p.pid=?");
$stmt->bind_param("i", $pid);
$stmt->execute();
$stmt->bind_result($name, $lastname, $email, $cellno, $profile_image, $disability, $employment_status);
$stmt->fetch();
$stmt->close();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update profile picture if uploaded
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $allowed)) {
            if (!is_dir("profile_images")) mkdir("profile_images");
            $img_name = "profile_" . $pid . "_" . time() . "." . $ext;
            move_uploaded_file($_FILES['profile_image']['tmp_name'], "profile_images/" . $img_name);
            $stmt = $conn->prepare("UPDATE persons SET profile_image=? WHERE pid=?");
            $stmt->bind_param("si", $img_name, $pid);
            $stmt->execute();
            $stmt->close();
            $profile_image = $img_name;
            $message = "Profile picture updated! ";
        } else {
            $message = "Invalid image format. Allowed: jpg, jpeg, png, gif, webp. ";
        }
    }

    // Update other fields
    $new_email = $_POST['email'] ?? $email;
    $new_cellno = $_POST['cellno'] ?? $cellno;
    $new_disability = $_POST['disability'] ?? $disability;
    $new_employment_status = $_POST['employment_status'] ?? $employment_status;

    // Update persons table
    $stmt = $conn->prepare("UPDATE persons SET email=?, cellno=? WHERE pid=?");
    $stmt->bind_param("ssi", $new_email, $new_cellno, $pid);
    $stmt->execute();
    $stmt->close();

    // Update applicant table
    $stmt = $conn->prepare("UPDATE applicant SET disability=?, employment_status=? WHERE pid=?");
    $stmt->bind_param("ssi", $new_disability, $new_employment_status, $pid);
    $stmt->execute();
    $stmt->close();

    $email = $new_email;
    $cellno = $new_cellno;
    $disability = $new_disability;
    $employment_status = $new_employment_status;
    $message .= "Profile updated!";
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile | FairHireSA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
    .profile-container {
      max-width: 500px;
      margin: 40px auto;
      background: #fff;
      padding: 32px 24px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.08);
      text-align: center;
    }
    h1 { color: #0077cc; margin-bottom: 18px; }
    .profile-pic {
      width: 120px; height: 120px; border-radius: 50%;
      object-fit: cover; border: 3px solid #0077cc; margin-bottom: 12px;
      background: #eee;
    }
    .profile-info { text-align: left; margin: 0 auto 18px auto; max-width: 320px; }
    .profile-info label { font-weight: 600; color: #555; }
    .profile-info div { margin-bottom: 10px; }
    .edit-pic-form { margin-bottom: 18px; }
    .edit-pic-form input[type="file"] { margin-bottom: 8px; }
    .message { color: #007700; margin-bottom: 12px; }
    .error { color: #c00; margin-bottom: 12px; }
    .btn { background: #0077cc; color: #fff; border: none; border-radius: 8px; padding: 8px 18px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
    .btn:hover { background: #005fa3; }
    a { color: #0077cc; text-decoration: none; }
    a:hover { text-decoration: underline; }
    input, select { width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #ccc; margin-bottom: 10px; font-size: 1rem; }
    form { margin-bottom: 0; }
  </style>
</head>
<body>
  <div class="profile-container">
    <h1>My Profile</h1>
    <?php if ($message): ?>
      <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <img class="profile-pic" src="<?php echo $profile_image ? 'profile_images/' . htmlspecialchars($profile_image) : 'profile_images/default.png'; ?>" alt="Profile Picture">
    <form class="edit-pic-form" method="POST" enctype="multipart/form-data">
      <input type="file" name="profile_image" accept="image/*">
      <div class="profile-info">
        <div><label>Name:</label> <?php echo htmlspecialchars($name . " " . $lastname); ?></div>
        <div>
          <label for="email">Email:</label>
          <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        <div>
          <label for="cellno">Cell Number:</label>
          <input type="text" name="cellno" id="cellno" value="<?php echo htmlspecialchars($cellno); ?>" required>
        </div>
        <div>
          <label for="employment_status">Employment Status:</label>
          <select name="employment_status" id="employment_status" required>
            <option value="Employed" <?php if($employment_status=="Employed") echo "selected"; ?>>Employed</option>
            <option value="Unemployed" <?php if($employment_status=="Unemployed") echo "selected"; ?>>Unemployed</option>
            <option value="Student" <?php if($employment_status=="Student") echo "selected"; ?>>Student</option>
            <option value="Other" <?php if($employment_status=="Other") echo "selected"; ?>>Other</option>
          </select>
        </div>
        <div>
          <label for="disability">Disability:</label>
          <select name="disability" id="disability" required>
            <option value="No" <?php if($disability=="No") echo "selected"; ?>>No</option>
            <option value="Yes" <?php if($disability=="Yes") echo "selected"; ?>>Yes</option>
          </select>
        </div>
        <div><label>Username:</label> <?php echo htmlspecialchars($_SESSION['username']); ?></div>
      </div>
      <button class="btn" type="submit">Update Profile</button>
    </form>
    <a href="welcome_A.php" class="btn" style="margin-top:10px;">&larr; Back to Dashboard</a>
  </div>
</body>
</html>