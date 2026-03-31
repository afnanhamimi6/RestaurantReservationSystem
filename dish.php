<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: /website/login.php");
    exit;
}

include 'db.php';

if (isset($_GET['id'])) {
    $dish_id = $_GET['id'];

    $sql = "SELECT * FROM dish WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $dish_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $dish_name = $row['name'];
        $dish_price = $row['price'];
        $dish_image = $row['image'];
        $dish_description = $row['description'];
        $dish_type = $row['type'];
    } else {
        echo "Dish not found";
        exit;
    }
} else {
    echo "Dish ID not provided";
    exit;
}

if (isset($_POST['add_to_cart'])) {
    $customer_id = $_SESSION['customer_id'];

    // Check if customer ID exists in customers table
    $check_customer_sql = "SELECT * FROM customer WHERE id = ?";
    $stmt = $conn->prepare($check_customer_sql);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $customer_result = $stmt->get_result();

    if ($customer_result->num_rows > 0) {
        $order_date = date('Y-m-d H:i:s');

        $insert_sql = "INSERT INTO orders (customer_id, dish_id, quantity, order_date) 
                       VALUES (?, ?, 1, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("iis", $customer_id, $dish_id, $order_date);

        if ($stmt->execute()) {
            echo '<script>alert("Added to cart successfully!");</script>';
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Customer ID not found.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RRS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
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
        h1 {
            color: #98643c;
            margin-bottom: 20px;
            font-family: "Alata", sans-serif;
            font-size: 50px;
        }
        .dish-info {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }
        .dish-info img {
            width: 350px;
            height: auto;
            border-radius: 10px;
            margin: 10px;
            border: 2px solid;
            border-color: #98643c;
            display: flex;
        }
        .dish-description {
            max-width: 500px;
            text-align: center;
            margin: 10px;
            font-size: 22px;
            color: #c09464;
        }
        .dish-details button{
            color: white;
        }
        .price {
            font-size: 25px;
            color: #98643c;
            margin-top: 10px;
        }
        .add-to-cart {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 10px;
            background-color: #c09464;
            color: #98643c;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 20px;
            text-decoration: none;
            font-family: "Alata", sans-serif;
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
        .dish-details {
            text-align: center;
        }
        .header {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            background-color: #f8f8f8;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <header>
        <img src="/website/media/logo2.png" alt="Logo">
    </header>
    
    <div class="dish-details">
        <h1><?php echo htmlspecialchars($dish_name); ?></h1>
        <div class="dish-info">
            <img src="<?php echo htmlspecialchars($dish_image); ?>" alt="<?php echo htmlspecialchars($dish_name); ?>">
            <p class="dish-description"><strong>Description:</strong> <?php echo htmlspecialchars($dish_description); ?></p>
        </div>
        <div>
            <p class="price"><strong>Price:</strong> RM <?php echo htmlspecialchars($dish_price); ?></p>
            <form method="post">
                <button type="submit" class="add-to-cart" name="add_to_cart">Add to Cart</button>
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
