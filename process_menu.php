<?php
session_start();
?>

<?php
// Database connection settings
$host = "localhost";
$db = "restaurant_db";
$user = "root";
$pass = ""; // Change this to your actual password

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch dishes based on cuisine type
if (isset($_GET['type'])) {
    $cuisine_type = $_GET['type'];
    $sql = "SELECT id, name, price, image, description FROM dish WHERE type = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $cuisine_type);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    die("Invalid cuisine type.");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Reservation System RRS</title>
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

        .search-bar {
            float: right;
        }

        .search-bar input[type="text"] {
            padding: 5px;
            margin: 5px;
            border-radius: 10px;
            border-top-right-radius: 3px;
            border-bottom-right-radius: 3px;
            border: 0;
            padding-bottom: 8px;
            padding-top: 5px;
        }

        .search-bar input[type="submit"] {
            padding: 5px;
            background-color: #98643c;
            color: white;
            border: none;
            border-radius: 10px;
            border-top-left-radius: 3px;
            border-bottom-left-radius: 3px;
            padding-bottom: 8px;
            padding-top: 5px;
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
        <img src="/media/logo2.png" alt="Logo">
        <div class="search-bar">
            <input type="text">
            <input type="submit" value="Search">
        </div>
    </header>
    
    <div class="menu-section">
        <h1><?php echo $cuisine_type; ?></h1>
        <div class="menu-grid">
            <?php
            // Display dishes
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="menu-item">';
                    echo '<a href="dish.php?id=' . $row['id'] . '"><img src="/media/' . $row['image'] . '" alt="' . $row['name'] . '"></a>';
                    echo '<h2><a href="dish.php?id=' . $row['id'] . '">' . $row['name'] . '</a></h2>';
                    echo '<p>RM ' . number_format($row['price'], 2) . '</p>';
                    echo '</div>';
                }
            } else {
                echo "No dishes available.";
            }
            ?>
        </div>
    </div>

    <div class="footer">
        <a href="pickcuisine.html"><b>HOME</b></a>
        <a href="contact.html"><b>CONTACT</b></a>
        <a href="account.html"><b>ACCOUNT</b></a>
        <a href="cart.html"><b>ORDERS</b></a>
    </div>
</body>
</html>
