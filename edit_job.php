<?php
// filepath: c:\xampp\htdocs\Project2\edit_job.php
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

$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
if ($job_id <= 0) {
    echo "Invalid job ID.";
    exit();
}

$success = "";
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tittle = trim($_POST['tittle'] ?? '');
    $employment_type = trim($_POST['employment_type'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = trim($_POST['status'] ?? '');

    // Keep current image by default
    $new_job_image = $job_image;

    // Handle new image upload
    if (isset($_FILES['job_image']) && $_FILES['job_image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['job_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $allowed)) {
            if (!is_dir("job_images")) mkdir("job_images");
            $newname = "job_" . $job_id . "_" . time() . "." . $ext;
            move_uploaded_file($_FILES['job_image']['tmp_name'], "job_images/" . $newname);
            $new_job_image = $newname;
        }
    }

    if (!$tittle || !$employment_type || !$location || !$description || !$status) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("UPDATE jobs SET tittle=?, employment_type=?, location=?, description=?, status=?, job_image=? WHERE job_id=?");
        $stmt->bind_param("ssssssi", $tittle, $employment_type, $location, $description, $status, $new_job_image, $job_id);
        if ($stmt->execute()) {
            $success = "Job updated successfully!";
            $job_image = $new_job_image; // update for display
        } else {
            $error = "Failed to update job.";
        }
        $stmt->close();
    }
}

// Fetch job details
$stmt = $conn->prepare("SELECT tittle, employment_type, location, description, status, job_image FROM jobs WHERE job_id=?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$stmt->bind_result($tittle, $employment_type, $location, $description, $status, $job_image);
if (!$stmt->fetch()) {
    echo "Job not found.";
    $stmt->close();
    $conn->close();
    exit();
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Job | FairHireSA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
    main { max-width: 600px; margin: 40px auto; background: #fff; padding: 30px 24px; border-radius: 12px; box-shadow: 0 0 10px rgba(0,0,0,0.08);}
    h1 { color: #0077cc; text-align: center; }
    label { font-weight: 600; margin-bottom: 6px; display: block; }
    input, textarea, select { width: 100%; padding: 10px; margin-bottom: 18px; border-radius: 8px; border: 1.5px solid #ccc; font-size: 1rem;}
    button { background: #0077cc; color: #fff; font-weight: 700; border: none; padding: 12px; border-radius: 10px; cursor: pointer;}
    button:hover { background: #005fa3; }
    .message { color: green; text-align: center; margin-bottom: 18px; }
    .error { color: red; text-align: center; margin-bottom: 18px; }
  </style>
</head>
<body>
  <main>
    <h1>Edit Job</h1>
    <?php if ($success): ?>
      <div class="message"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
      <label for="tittle">Job Title *</label>
      <input type="text" id="tittle" name="tittle" required value="<?php echo htmlspecialchars($tittle); ?>">

      <label for="employment_type">Employment Type *</label>
      <select id="employment_type" name="employment_type" required>
        <option value="Full-time" <?php if($employment_type=="Full-time") echo "selected"; ?>>Full-time</option>
        <option value="Part-time" <?php if($employment_type=="Part-time") echo "selected"; ?>>Part-time</option>
        <option value="Contract" <?php if($employment_type=="Contract") echo "selected"; ?>>Contract</option>
        <option value="Internship" <?php if($employment_type=="Internship") echo "selected"; ?>>Internship</option>
      </select>

      <label for="location">Location *</label>
      <input type="text" id="location" name="location" required value="<?php echo htmlspecialchars($location); ?>">

      <label for="description">Job Description *</label>
      <textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($description); ?></textarea>

      <label for="status">Status *</label>
      <select id="status" name="status" required>
        <option value="Open" <?php if($status=="Open") echo "selected"; ?>>Open</option>
        <option value="Closed" <?php if($status=="Closed") echo "selected"; ?>>Closed</option>
      </select>

      <label for="job_image">Job Image</label>
      <input type="file" name="job_image" id="job_image" accept="image/*">
      <?php if (!empty($job_image)): ?>
        <div>
          <img src="job_images/<?php echo htmlspecialchars($job_image); ?>" alt="Current Image" style="max-width:120px;max-height:80px;margin-top:8px;">
          <div style="font-size:0.9em;color:#555;">Current image</div>
        </div>
      <?php endif; ?>

      <button type="submit">Update Job</button>
    </form>
    <a href="welcome_m.php" style="display:block;text-align:center;margin-top:18px;color:#0077cc;">&larr; Back to Dashboard</a>
  </main>
</body>
</html>