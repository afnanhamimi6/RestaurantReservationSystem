<?php
// Enable detailed error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form data is received
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collecting form data with the correct field names
    $first_name = $_POST['first_name'] ?? null;
    $last_name = $_POST['last_name'] ?? null;
    $email = $_POST['email'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $password = isset($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    // Ensure all required fields are filled
    if ($first_name && $last_name && $email && $phone && $password) {
        // Database connection settings
        $host = "localhost";
        $db = "restaurant_db";
        $user = "root";
        $pass = ""; // Change this to your actual password

        // Create connection
        $conn = new mysqli($host, $user, $pass, $db);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO customer (first_name, last_name, email, phone, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $first_name, $last_name, $email, $phone, $password);

        if ($stmt->execute()) {
            // Redirect to the login page with a success message
            header("Location: login.php?status=success");
            exit(); // Make sure to exit after redirection
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    } else {
        echo "All fields are required.";
    }
} else {
    echo "No data submitted.";
}
?>
