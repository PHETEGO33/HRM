<?php
session_start();
if (!isset($_SESSION['pid'])) {
    header("Location: login.html");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fairhire";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$pid = $_SESSION['pid'];
$stmt = $conn->prepare("SELECT * FROM persons WHERE pid = ?");
$stmt->bind_param("i", $pid);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo "<h1>Welcome, " . htmlspecialchars($row['name']) . "!</h1>";
    echo "<p><strong>Username:</strong> " . htmlspecialchars($row['username']) . "</p>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($row['email']) . "</p>";
    echo "<p><strong>Role:</strong> " . htmlspecialchars($row['role']) . "</p>";
    echo "<p><strong>Skills:</strong> " . htmlspecialchars($row['skills']) . "</p>";
    echo "<p><strong>Qualification:</strong> " . htmlspecialchars($row['qualification']) . "</p>";
} else {
    echo "User data not found.";
}

$stmt->close();
$conn->close();
?>