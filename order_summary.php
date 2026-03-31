<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: /website/login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

$payment_method = $_POST['payment_method'];
$total_price = $_POST['total_price'];

include 'db.php';

$customer_query = "SELECT first_name, phone FROM customer WHERE id = ?";
$stmt = $conn->prepare($customer_query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$customer_result = $stmt->get_result();

if ($customer_result->num_rows > 0) {
    $customer = $customer_result->fetch_assoc();
    $customer_name = htmlspecialchars($customer['first_name']);
    $customer_phone = htmlspecialchars($customer['phone']);
} else {
    $customer_name = "Unknown";
    $customer_phone = "Unknown";
}

$table_number = rand(1, 20); // Generates a random number between 1 and 20

$_SESSION['table_number'] = $table_number;

$_SESSION['ordered_dishes'] = [];

$sql = "SELECT d.name AS dish_name, d.type AS dish_type, d.price AS dish_price
        FROM orders o
        INNER JOIN dish d ON o.dish_id = d.id
        WHERE o.customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Store each dish in the session array
        $_SESSION['ordered_dishes'][] = [
            'name' => htmlspecialchars($row['dish_name']),
            'type' => htmlspecialchars($row['dish_type']),
            'price' => number_format($row['dish_price'], 2)
        ];
    }
} else {
    $_SESSION['ordered_dishes'][] = [
        'name' => 'No orders found',
        'type' => '',
        'price' => '0.00'
    ];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Alata&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #c09464;
            padding: 10px;
            text-align: left;
        }
        header img {
            width: 50px;
        }
        .content {
            text-align: center;
            margin: 20px;
        }
        .content h1 {
            color: #98643c;
            font-family: "Alata", sans-serif;
            font-size: 50px;
        }
        .summary-table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 60%;
            font-size: 18px;
            text-align: left;
        }
        .summary-table th, .summary-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            color: #c09464;
            font-size: 20px;
            border: 2px solid #98643c;
        }
        .summary-table th {
            background-color: #c09464;
            color: white;
            font-size: 20px;
            border: 2px solid #98643c;
        }
        .summary-table .total-row td {
            text-align: right;
            font-weight: bold;
            color: #c09464;
            font-size: 20px;
            border: 2px solid #98643c;
        }
        .summary-details {
            text-align: left;
            margin: 20px;
            font-size: 18px;
            color: #98643c;
        }
        .summary-details p {
            margin: 0;
            color: #c09464;
            font-size: 20px;
        }
        .feedback-button {
            padding: 10px 20px;
            background-color: #c09464;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 20px;
            cursor: pointer;
        }
        .feedback-button:hover {
            background-color: #98643c;
        }
        .footer {
            display: flex;
            justify-content: space-around;
            background-color: #c09464;
            padding: 8px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        .footer a {
            color: #98643c;
            text-decoration: none;
            font-size: 25px;
            border: 2px solid;
            border-radius: 10px;
            padding: 5px;
            font-family: "Alata";
        }
        p{
            color: #c09464;
            font-size: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <img src="/website/media/logo2.png" alt="Logo">
    </header>
    <div class="content">
        <h1>ORDER SUMMARY</h1>
        <div class="summary-details">
            <p>Table: <?php echo $table_number; ?></p>
            <p>Name: <?php echo $customer_name; ?></p>
            <p>Tel No: <?php echo $customer_phone; ?></p>
        </div>
        <table class="summary-table">
            <tr>
                <th>Dish Name</th>
                <th>Dish Type</th>
                <th>Price</th>
            </tr>
            <?php
            if (!empty($_SESSION['ordered_dishes'])) {
                foreach ($_SESSION['ordered_dishes'] as $dish) {
                    echo '<tr>';
                    echo '<td>' . $dish['name'] . '</td>';
                    echo '<td>' . $dish['type'] . '</td>';
                    echo '<td>RM ' . $dish['price'] . '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="3">No orders found.</td></tr>';
            }
            echo '<tr class="total-row"><td colspan="2">TOTAL</td><td>RM ' . htmlspecialchars($total_price) . '</td></tr>';
            ?>
        </table>
        <p>Paid Via: <?php echo ucfirst(htmlspecialchars($payment_method)); ?></p>

        <form action="feedback.php" method="post">
            <button class="feedback-button" type="submit">Feedback</button>
        </form>

        <?php
        $conn->close();
        ?>
    </div>
    <div class="footer">
        <a href="pickcuisine.php"><b>HOME</b></a>
        <a href="contact.php"><b>CONTACT</b></a>
        <a href="account.php"><b>ACCOUNT</b></a>
        <a href="orders.php"><b>ORDERS</b></a>
    </div>
</body>
</html>
