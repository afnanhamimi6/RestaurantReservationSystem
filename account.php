<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: /website/login.php");
    exit;
}

include 'db.php';

$customer_name = isset($_SESSION['customer_first_name']) ? $_SESSION['customer_first_name'] : 'Afnan';
$customer_email = isset($_SESSION['customer_email']) ? $_SESSION['customer_email'] : 'afnan@gmail.com';
$customer_phone = isset($_SESSION['customer_phone']) ? $_SESSION['customer_phone'] : '01131686735';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RRS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Alata&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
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
            margin-bottom: 20px;
            font-size: 50px;
            font-family: "Alata", sans-serif;
        }
        .account-form {
            max-width: 600px;
            margin: 0 auto;
            text-align: left;
        }
        .account-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 20px;
            color: #98643c;
        }
        .account-form input[type="text"], 
        .account-form input[type="email"], 
        .account-form input[type="tel"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #98643c;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 20px;
            color: #000000;
        }
        .account-form button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #c09464;
            color: #ffffff;
            font-family: "Alata";
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 20px;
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

        a{
            text-decoration: none;
            color: #98643c;
        }

        a:hover{
            color: #000000;
        }
    </style>
</head>
<body>
    <header>
        <img src="/website/media/logo2.png" alt="Logo">
    </header>
    <div class="content">
        <h1>ACCOUNT</h1>
        <form class="account-form">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($customer_name); ?>" readonly>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($customer_email); ?>" readonly>
            
            <label for="phone">Telephone:</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($customer_phone); ?>" readonly>
            
            <a href="logout.php"><button type="button">Sign Out</button></a>
        </form>
    </div>
    <div class="footer">
        <a href="pickcuisine.php"><b>HOME</b></a>
        <a href="contact.php"><b>CONTACT</b></a>
        <a href="account.php"><b>ACCOUNT</b></a>
        <a href="orders.php"><b>ORDERS</b></a>
    </div>
</body>
</html>
