<?php
// login.php
session_start();

// Connect to database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "guitar_shop";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

// Validate input
if (empty($email) || empty($pass)) {
    die("Please enter both email and password.");
}

// Prepare SQL (phone removed)
$sql = "SELECT id, name, email, password_hash FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Validate password
if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    if (password_verify($pass, $row['password_hash'])) {
        // Correct login
        session_regenerate_id(true);
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['name'];
        $_SESSION['username'] = $row['name']; // optional legacy support
        $_SESSION['user_email'] = $row['email'];

        header("Location: index.php");
        exit();
    } else {
        echo "Incorrect password.";
    }
} else {
    echo "User not found.";
}

$stmt->close();
$conn->close();
?>
