<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: /website/login.php");
    exit;
}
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
    .content-section {
      text-align: center;
      margin: 20px;
    }
    .content-section h1 {
      font-size: 50px;
      color: #98643c;
      font-family: "Alata", sans-serif;
    }
    .contact-info {
      font-size: 20px;
      color: #c09464;
      margin: 20px;
      line-height: 1.6;
    }
    .contact-info p {
      margin: 10px 0;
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

    .footer a:hover {
      color: #000000;
    }
  </style>
</head>
<body>
  <header>
    <img src="/website/media/logo2.png" alt="Logo">
  </header>
  <div class="content-section">
    <h1>CONTACT US</h1>
    <div class="contact-info">
      <p><strong>Phone Number:</strong> +123 456 7890</p>
      <p><strong>Email:</strong> rrsadmin@gmail.com</p>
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
