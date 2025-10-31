<?php
// --- Database Connection Settings ---
$servername = "localhost"; 
$username = "root";      
$password = "";          
$dbname = "porfolio";  // The database we created

// --- 1. Create Connection ---
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- 2. Check if the form was submitted ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 3. Get Form Data ---
    // These names match the HTML form
    $name = $_POST['user_name'];
    $email = $_POST['user_email'];
    $message = $_POST['user_message'];

    // --- 4. Prepare and Bind (THE SECURE WAY) ---
    // This uses the 'messages' table we created
    $stmt = $conn->prepare("INSERT INTO messages (user_name, user_email, user_message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    // --- 5. Execute and Redirect ---
    if ($stmt->execute()) {
        // SUCCESS: Redirect to a success page
        // You can create a simple 'result.php' for this
        header("Location: index.html?status=success#contact");
        exit();
    } else {
        // FAILED: Redirect to an error page
        header("Location: index.html?status=error#contact");
        exit();
    }

    // --- 6. Close Everything ---
    $stmt->close();
    $conn->close();

} else {
    // If someone visits user.php directly, send them back to the form
    header("Location: index.html#contact");
    exit();
}
?>