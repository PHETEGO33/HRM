<?php
// filepath: c:\xampp\htdocs\Project2\job_application.php
session_start();
if (!isset($_SESSION['pid']) || $_SESSION['user_type'] !== 'applicant') {
    header("Location: hr_login.html");
    exit();
}

$job_id = $_GET['job_id'] ?? null;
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

// Get applicant's aid
$aid = null;
$stmt = $conn->prepare("SELECT aid FROM applicant WHERE pid = ?");
$stmt->bind_param("i", $_SESSION['pid']);
$stmt->execute();
$stmt->bind_result($aid);
$stmt->fetch();
$stmt->close();

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $aid) {
    $cover_letter = trim($_POST['cover_letter'] ?? '');
    $expected_salary = trim($_POST['expected_salary'] ?? '');
    $relocate = $_POST['relocate'] ?? '';
    $disability = $_POST['disability'] ?? '';
    $employment_status = $_POST['employment_status'] ?? '';

    if (!$cover_letter || !$expected_salary || !$relocate || !$disability || !$employment_status) {
        $message = "All fields are required.";
    } else {
        // Prevent duplicate applications
        $stmt = $conn->prepare("SELECT Ap_id FROM applictions WHERE aid = ? AND job_id = ?");
        $stmt->bind_param("ii", $aid, $job_id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->close();
            $message = "You have already applied for this job.";
        } else {
            $stmt->close();
            $applied_at = date('Y-m-d H:i:s');
            $status = "Pending";
            $stmt = $conn->prepare("INSERT INTO applictions (aid, job_id, applied_at, status, cover_letter, expected_salary, relocate, disability, employment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisssssss", $aid, $job_id, $applied_at, $status, $cover_letter, $expected_salary, $relocate, $disability, $employment_status);
            if ($stmt->execute()) {
                $stmt->close();
                // Send email to applicant
                $applicant_email = "";
                $applicant_name = "";
                $get_email = $conn->prepare("SELECT email, name FROM persons WHERE pid = ?");
                $get_email->bind_param("i", $_SESSION['pid']);
                $get_email->execute();
                $get_email->bind_result($applicant_email, $applicant_name);
                $get_email->fetch();
                $get_email->close();

                $subject = "FairHireSA: Job Application Received";
                $body = "Dear $applicant_name,\n\nThank you for applying for the job (ID: $job_id) on FairHireSA.\n\nWe have received your application and will notify you about the next steps.\n\nBest regards,\nFairHireSA Team";
                $headers = "From: no-reply@fairhiresa.com";

                mail($applicant_email, $subject, $body, $headers);

                $message = "Application submitted successfully! A confirmation email has been sent.";
            } else {
                $message = "Error: " . $stmt->error;
                $stmt->close();
            }
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Apply for Job | FairHireSA</title>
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
      <div class="<?php echo strpos($message, 'success') !== false ? 'message' : 'error'; ?>">
        <?php echo htmlspecialchars($message); ?>
      </div>
    <?php endif; ?>
    <form action="apply.php" method="post">
      <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
      <label>Cover Letter*</label>
      <textarea name="cover_letter" required></textarea>
      <label>Expected Salary*</label>
      <input type="text" name="expected_salary" required>
      <label>Are you willing to relocate?*</label>
      <select name="relocate" required>
        <option value="Yes">Yes</option>
        <option value="No">No</option>
      </select>
      <label>Do you have a disability?*</label>
      <select name="disability" required>
        <option value="No">No</option>
        <option value="Yes">Yes</option>
      </select>
      <label>Employment Status*</label>
      <select name="employment_status" required>
        <option value="Employed">Employed</option>
        <option value="Unemployed">Unemployed</option>
        <option value="Student">Student</option>
        <option value="Other">Other</option>
      </select>
      <button type="submit">Submit Application</button>
    </form>
    <a href="view_jobs_A.php" style="display:block;text-align:center;margin-top:18px;color:#0077cc;">← Back to Jobs</a>
  </main>
</body>
</html>