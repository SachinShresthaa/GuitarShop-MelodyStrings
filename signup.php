<?php
// signup.php

// Connect to database
$servername = "localhost";
$username = "root";       // change if needed
$password = "";           // change if needed
$dbname = "guitar_shop";   // your database name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$pass = $_POST['password'];

// Validate inputs (simple example)
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format");
}

if (strlen($pass) < 6) {
    die("Password must be at least 6 characters");
}

// Check if email already exists
$sql = "SELECT id FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    die("Email is already registered.");
}
$stmt->close();

// Hash the password securely
$hashed_password = password_hash($pass, PASSWORD_DEFAULT);

// Insert user into DB
$sql = "INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $email, $hashed_password);

if ($stmt->execute()) {
    // Redirect to index.php after successful signup
    header("Location: index.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
