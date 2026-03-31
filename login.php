<?php
session_start();

if (isset($_SESSION['customer_id'])) {
    header("Location: pickcuisine.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RRS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background-color: #ffffff;
    }
    .container {
      display: flex;
      justify-content: space-around;
      align-items: center;
      height: 100vh;
    }
    .left {
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .right {
      background-color: #c09464;
      color: #ffffff;
      padding: 20px;
      border-radius: 10px;
      width: 600px;
      text-align: center;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .form-label {
      display: block;
      color: #ffffff;
      margin-bottom: 5px;
      text-align: left;
    }
    .form-input {
      width: 96%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .btn {
      display: block;
      width: 100%;
      padding: 15px;
      background-color: #98643c;
      color: white;
      font-size: 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .btn:hover {
      background-color: #7c5f47;
    }
    .message {
      margin-bottom: 20px;
      padding: 10px;
      background-color: #4caf50;
      color: white;
      border-radius: 5px;
    }
    a {
      color: #ffffff;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="left">
      <img src="/website/media/logo.png" alt="Chef" width="625">
    </div>
    <div class="right">
      <h2>Welcome Back!</h2>
      <p>Don't have an account yet? <a href="signup.html">Sign Up</a></p>
      <div id="message-container"></div> <!-- Placeholder for the success message -->
      <form action="process_login.php" method="POST">
        <div class="form-group">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" class="form-input" required>
        </div>
        <div class="form-group">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-input" required>
        </div>
        <button type="submit" class="btn">Login</button>
      </form>
    </div>
  </div>
</body>
</html>
