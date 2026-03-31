<?php
session_start(); 

if (!isset($_SESSION['customer_id'])) {
    header("Location: /website/login.php");
    exit;
}

include 'db.php';

$feedback_submitted = false;
$feedback_error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $service_feedback = $_POST['service'] ?? null;
    $dishes_feedback = $_POST['dishes'] ?? null;

    if ($service_feedback && $dishes_feedback) {
        // Save feedback to the database
        $customer_id = $_SESSION['customer_id'];
        $insert_feedback_query = "INSERT INTO feedback (customer_id, service_feedback, dishes_feedback) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insert_feedback_query);
        $stmt->bind_param("iss", $customer_id, $service_feedback, $dishes_feedback);

        if ($stmt->execute()) {
            $feedback_submitted = true;
        } else {
            $feedback_error = "Error submitting feedback: " . $conn->error;
        }

        $stmt->close();
        $conn->close();
    } else {
        $feedback_error = "Please answer all the questions.";
    }
}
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
            margin-bottom: 20px;
            font-family: "Alata", sans-serif;
            font-size: 50px;
        }
        .feedback-table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 80%;
            max-width: 800px;
            font-size: 20px;
            color: #c09464;
        }
        .feedback-table, .feedback-table th, .feedback-table td {
            border: 2px solid #98643c;
        }
        .feedback-table th, .feedback-table td {
            padding: 15px;
            text-align: center;
        }
        .feedback-table th {
            background-color: #c09464;
            color: #ffffff;
        }
        .submit-button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #c09464;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
        }
        .submit-button:hover {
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
        a {
            text-decoration: none;
            color: #98643c;
        }
        a:hover {
            color: #000000;
        }
        .message {
            color: green;
            font-size: 18px;
            margin-top: 20px;
        }
        .error {
            color: red;
            font-size: 18px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <header>
        <img src="/website/media/logo2.png" alt="Logo">
    </header>

    <div class="content">
        <h1>FEEDBACK</h1>

        <!-- Feedback Submission Form -->
        <?php if ($feedback_submitted): ?>
            <p class="message">Feedback successfully submitted!</p>
        <?php elseif ($feedback_error): ?>
            <p class="error"><?php echo $feedback_error; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <table class="feedback-table">
                <thead>
                    <tr>
                        <th>QUESTIONS</th>
                        <th>Strongly Disagree</th>
                        <th>Disagree</th>
                        <th>Mixed Feelings</th>
                        <th>Agree</th>
                        <th>Strongly Agree</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1- Are you satisfied with our service?</td>
                        <td><input type="radio" name="service" value="strongly_disagree" required></td>
                        <td><input type="radio" name="service" value="disagree"></td>
                        <td><input type="radio" name="service" value="mixed"></td>
                        <td><input type="radio" name="service" value="agree"></td>
                        <td><input type="radio" name="service" value="strongly_agree"></td>
                    </tr>
                    <tr>
                        <td>2- Are you satisfied with the dishes served?</td>
                        <td><input type="radio" name="dishes" value="strongly_disagree" required></td>
                        <td><input type="radio" name="dishes" value="disagree"></td>
                        <td><input type="radio" name="dishes" value="mixed"></td>
                        <td><input type="radio" name="dishes" value="agree"></td>
                        <td><input type="radio" name="dishes" value="strongly_agree"></td>
                    </tr>
                </tbody>
            </table>
            <button class="submit-button" type="submit">Submit Feedback</button>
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
