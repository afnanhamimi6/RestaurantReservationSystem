<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: /website/login.php");
    exit;
}

include 'db.php';

$customer_id = $_SESSION['customer_id'];

$sql = "SELECT d.name AS dish_name, d.type AS dish_type, d.price AS dish_price
        FROM orders o
        INNER JOIN dish d ON o.dish_id = d.id
        WHERE o.customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

$total_price = 0;

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RRS</title>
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
        .cart-table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 80%;
            max-width: 800px;
            font-size: 20px;
        }
        .cart-table, .cart-table th, .cart-table td {
            border: 2px solid #98643c;
        }
        .cart-table th, .cart-table td {
            padding: 15px;
            text-align: left;
            font-size: 20px;
            color: #c09464;
        }
        .cart-table th {
            background-color: #c09464;
            color: white;
            font-size: 20px;
        }
        .cart-table .total-row td {
            text-align: right;
            font-weight: bold;
            background-color: #c09464;
            color: white;
            font-size: 20px;
        }
        .cart-actions button {
            background-color: #c09464;
            color: white;
            font-family: "Alata";
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 20px;
            margin-top: 10px;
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
        a:hover {
            color: #000000;
        }
    </style>
</head>
<body>
    <header>
        <img src="/website/media/logo2.png" alt="Logo">
    </header>
    <div class="content">
        <h1>ORDERS</h1>
        <table class="cart-table">
            <colgroup>
                <col style="width: 33%;">
                <col style="width: 33%;">
                <col style="width: 33%;">
            </colgroup>
            <thead>
                <tr>
                    <th>Dish Name</th>
                    <th>Dish Type</th>
                    <th>Dish Price</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['dish_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['dish_type']) . '</td>';
                        echo '<td>RM ' . number_format($row['dish_price'], 2) . '</td>';
                        echo '</tr>';

                        $total_price += $row['dish_price'];
                    }
                } else {
                    echo '<tr><td colspan="3">No orders found.</td></tr>';
                }
                ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="2">Total Price</td>
                    <td>RM <?php echo number_format($total_price, 2); ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="cart-actions">
            <form action="order_summary.php" method="POST">
                <select name="payment_method" required>
                    <option value="" disabled selected>Select Payment Method</option>
                    <option value="debit">Debit</option>
                    <option value="fpx">FPX</option>
                    <option value="cash">Cash</option>
                </select>
                <input type="hidden" name="total_price" value="<?php echo number_format($total_price, 2); ?>">
                <button type="submit">Pay</button>
            </form>
        </div>
    </div>
    <div class="footer">
        <a href="pickcuisine.php"><b>HOME</b></a>
        <a href="contact.php"><b>CONTACT</b></a>
        <a href="account.php"><b>ACCOUNT</b></a>
        <a href="orders.php"><b>ORDERS</b></a>
    </div>
</body>
</html>
