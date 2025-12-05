<?php
// filepath: c:\xampp\htdocs\Project2\apply.php
session_start();
if (!isset($_SESSION['pid']) || $_SESSION['user_type'] !== 'applicant') {
    header("Location: login.php");
    exit();
}

$job_id = $_GET['job_id'] ?? $_POST['job_id'] ?? null;
$pid = $_SESSION['pid'];

if (!$job_id) {
    echo "No job selected.";
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Get applicant's aid from applicant table
$aid = null;
$stmt = $conn->prepare("SELECT aid FROM applicant WHERE pid = ?");
$stmt->bind_param("i", $pid);
$stmt->execute();
$stmt->bind_result($aid);
$stmt->fetch();
$stmt->close();

if (!$aid) {
    $conn->close();
    echo "Applicant record not found.";
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cover_letter = $_POST['cover_letter'] ?? '';
    $expected_salary = $_POST['expected_salary'] ?? '';
    $relocate = $_POST['relocate'] ?? '';
    $disability = $_POST['disability'] ?? '';
    $employment_status = $_POST['employment_status'] ?? '';

    // Handle resume upload
    $resume = null;
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
        if ($ext === 'pdf') {
            if (!is_dir("applicant_resumes")) mkdir("applicant_resumes");
            $resume = "resume_" . $aid . "_" . time() . ".pdf";
            move_uploaded_file($_FILES['resume']['tmp_name'], "applicant_resumes/" . $resume);
        }
    }

    // Prevent duplicate applications
    $stmt = $conn->prepare("SELECT Ap_id FROM applictions WHERE aid = ? AND job_id = ?");
    $stmt->bind_param("ii", $aid, $job_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        $conn->close();
        header("Location: welcome_A.php?error=already_applied");
        exit();
    }
    $stmt->close();

    // Insert application
    $stmt = $conn->prepare("INSERT INTO applictions (aid, job_id, applied_at, status, cover_letter, expected_salary, relocate, disability, employment_status, resume) VALUES (?, ?, NOW(), 'Pending', ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "iissssss",
        $aid,
        $job_id,
        $cover_letter,
        $expected_salary,
        $relocate,
        $disability,
        $employment_status,
        $resume
    );
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: welcome_A.php?success=applied");
        exit();
    } else {
        $message = "Could not submit application. Please try again.";
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Apply for Job</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
    main { max-width: 500px; margin: 40px auto; background: #fff; padding: 30px 24px; border-radius: 12px; box-shadow: 0 0 10px rgba(0,0,0,0.08);}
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
    <h1>Apply for Job</h1>
    <?php if ($message): ?>
      <div class="error"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="job_id" value="<?php echo htmlspecialchars($job_id); ?>">
      <label for="cover_letter">Cover Letter *</label>
      <textarea id="cover_letter" name="cover_letter" rows="5" required></textarea>
      <label for="expected_salary">Expected Salary *</label>
      <input type="text" id="expected_salary" name="expected_salary" required>
      <label for="relocate">Are you willing to relocate? *</label>
      <select id="relocate" name="relocate" required>
        <option value="" disabled selected>Select</option>
        <option value="Yes">Yes</option>
        <option value="No">No</option>
      </select>
      <label for="disability">Do you have a disability? *</label>
      <select id="disability" name="disability" required>
        <option value="" disabled selected>Select</option>
        <option value="No">No</option>
        <option value="Yes">Yes</option>
      </select>
      <label for="employment_status">Current Employment Status *</label>
      <select id="employment_status" name="employment_status" required>
        <option value="" disabled selected>Select</option>
        <option value="Employed">Employed</option>
        <option value="Unemployed">Unemployed</option>
        <option value="Student">Student</option>
        <option value="Other">Other</option>
      </select>
      <label for="resume">Resume (PDF) *</label>
      <input type="file" id="resume" name="resume" accept="application/pdf" required>
      <button type="submit">Submit Application</button>
    </form>
    <a href="welcome_A.php" style="display:block;text-align:center;margin-top:18px;color:#0077cc;">&larr; Back to Jobs</a>
  </main>
</body>
</html>
