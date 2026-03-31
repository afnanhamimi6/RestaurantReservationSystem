<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: /website/login.php");
    exit;
}

include 'db.php';

$sql = "SELECT * FROM dish WHERE type = 'japanese'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RRS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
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
            text-align: center;
            margin: 20px;
        }
        .menu-section h1 {
            color: #98643c;
            font-size: 50px;
            font-family: "Alata", sans-serif;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 5px;
            justify-items: center;
        }
        .menu-item {
            border: 2px solid #98643c;
            padding: 10px;
            border-radius: 10px;
            background-color: #ffffff;
            text-align: center;
            max-width: 200px;
        }
        .menu-item img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }
        .menu-item h2 {
            font-size: 25px;
            color: #98643c;
            margin: 10px;
        }
        .menu-item p {
            font-size: 20px;
            color: #98643c;
            margin: 0;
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
            text-decoration: 0;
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
    <div class="menu-section">
        <h1>JAPANESE</h1>
        <div class="menu-grid">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="menu-item">';
                    echo '<a href="dish.php?id=' . $row['id'] . '"><img src="' . $row['image'] . '" alt="' . $row['name'] . '"></a>';
                    echo '<h2><a href="dish.php?id=' . $row['id'] . '">' . $row['name'] . '</a></h2>';
                    echo '<p>RM ' . $row['price'] . '</p>';
                    echo '</div>';
                }
            } else {
                echo "No dishes found";
            }
            $conn->close();
            ?>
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
