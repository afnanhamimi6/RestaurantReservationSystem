<?php
session_start(); // Start the session

// Check if customer is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: /website/login.php");
    exit;
}

include 'db.php'; // Include your database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dish_id = intval($_POST['dish_id']);
    $customer_id = $_SESSION['customer_id'];

    // Insert the dish into the orders table
    $sql = "INSERT INTO orders (customer_id, dish_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $customer_id, $dish_id);

    if ($stmt->execute()) {
        // Redirect to the orders page with a success message
        header("Location: orders.php?success=1");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
