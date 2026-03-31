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
  <title>Restaurant Reservation System RRS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Alata&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: "poppins", sans-serif;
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
    .menu-section {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin: 20px;
    }
    .menu-item {
      width: 60%;
      border: 1px solid #c09464; 
      padding: 20px;
      margin: 10px;
      border-radius: 10px;
      background-color: #FFFFFF;
    }   
    .menu-item img {
      width: 200px;
      margin-left: auto;
      margin-right: auto;
      display: block;
    }
    .footer {
      display: flex;
      justify-content: space-around;
      background-color: #c09464;
      padding: 8px;
      position: sticky;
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
    h2{
      font-size: 40px;
      color: #98643c;
      text-align: center;
      font-family: "Alata", sans-serif;
    }
    p{
      font-size: 20px;
      color: #c09464;
      text-align: center;
    }
    a{
      text-decoration: 0;
      color: #98643c;
      
    }
    a:hover{
      color: #000000;
    }
    h1 {
        color: #98643c;
        font-size: 50px;
        font-family: "Alata", sans-serif;
    }
</style>
</head>
<body>
  <header>
    <img src="/website/media/logo2.png" alt="Logo">
  </header>
  <div class="menu-section">
    <h1>PICK CUISINE</h1>
    <div class="menu-item">
      <a href="malaymenu.php"><img src="/website/media/nasilemakdash.png" alt="Nasi Lemak"></a>
      <h2><a href="malaymenu.php">MALAY</a></h2>
      <p>Malay cuisine features bold flavors and aromatic spices like lemongrass and turmeric, often combined with coconut milk. Key dishes include Nasi Lemak, Rendang, and Satay. It emphasizes rice, noodles, and a variety of proteins, creating a vibrant and diverse culinary experience.</p>
    </div>
    <div class="menu-item">
      <a href="arabmenu.php"><img src="/website/media/shawarmadash.png" alt="Shawarma"></a>
      <h2><a href="arabmenu.php">ARABIC</a></h2>
      <p>Arabic cuisine features a rich tapestry of flavors, incorporating fragrant spices, herbs, and fresh ingredients. It emphasizes dishes such as hummus, kebabs, and shawarma. Staples include lentils, rice, lamb, and a variety of fresh vegetables. Arabic cuisine is known for its balance of textures and flavors, offering a delightful culinary experience.</p>
    </div>
    <div class="menu-item">
      <a href="japanmenu.php"><img src="/website/media/ramendash.png" alt="Ramen"></a>
      <h2><a href="japanmenu.php">JAPANESE</a></h2>
      <p>Japanese cuisine is known for its emphasis on seasonal ingredients, simplicity, and presentation. Key elements include rice, fresh seafood, and vegetables, often served raw, grilled, or steamed. Signature dishes include sushi, tempura, and ramen. The cuisine focuses on balance, harmony, and the natural flavors of ingredients.</p>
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
