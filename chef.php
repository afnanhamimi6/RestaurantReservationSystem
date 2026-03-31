<?php
session_start();

if (!isset($_SESSION['table_number']) || !isset($_SESSION['ordered_dishes'])) {
    echo "No order details available.";
    exit;
}

$table_number = $_SESSION['table_number'];
$ordered_dishes = $_SESSION['ordered_dishes'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RRS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Alata&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #ffffff;
            margin: 0;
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
            width: 15%;
            font-size: 18px;
            text-align: center;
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
        .summary-details {
            text-align: center;
            margin: 20px;
            font-size: 18px;
            color: #98643c;
        }
        .summary-details p {
            margin: 0;
            color: #c09464;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="content">
        <h1>ORDERED FOOD</h1>

        <div class="summary-details">
            <p>Table: <?php echo $table_number; ?></p>
        </div>

        <table class="summary-table">
            <tr>
                <th>Dish Name</th>
            </tr>
            <?php
            if (!empty($ordered_dishes)) {
                foreach ($ordered_dishes as $dish) {
                    echo '<tr>';
                    echo '<td>' . $dish['name'] . '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="3">No orders found.</td></tr>';
            }
            ?>
        </table>
    </div>
</body>
</html>
