<?php
session_start(); // Start the session at the top of your PHP file

include 'db.php'; // Include your database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to fetch customer by email
    $sql = "SELECT * FROM customer WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $customer = $result->fetch_assoc();
        
        // Verify the password
        if (password_verify($password, $customer['password'])) {
            // Password is correct, set session
            $_SESSION['customer_id'] = $customer['id'];
            
            // Redirect to the pickcuisine.php page
            header("Location: /website/pickcuisine.php");
            exit;
        } else {
            // Invalid password
            echo '<script>alert("Invalid password. Please try again."); window.history.back();</script>';
        }
    } else {
        // No user found with the provided email
        echo '<script>alert("No user found with the provided email. Please try again."); window.history.back();</script>';
    }
}
$conn->close();
?>
