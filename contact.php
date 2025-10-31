<?php

// --- 1. Include your connection file ---
require_once 'connection.php';

// --- 2. Get Data from HTML Form ---
$user_name = htmlspecialchars($_POST['user_name']);
$user_email = htmlspecialchars($_POST['user_email']);
$user_message = htmlspecialchars($_POST['user_message']);

// --- 3. Prepare SQL Statement (Prevents SQL Injection) ---
$stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $user_name, $user_email, $user_message);

// --- 4. Execute Statement and Give Feedback ---
if ($stmt->execute()) {
    // Success! Redirect the user back.
    header("Location: index.html?status=success#contact");
    exit();
} else {
    // Error
    echo "Error: " . $stmt->error;
}

// --- 5. Close Everything ---
$stmt->close();
$conn->close();

?>