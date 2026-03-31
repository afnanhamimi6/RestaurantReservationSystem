<?php
include 'db.php'; // Include database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $type = $_POST['type'];

    // File upload handling
    $target_dir = "uploads/"; // Directory where uploaded files will be saved
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    // Check file size
    if ($_FILES["image"]["size"] > 500000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" ) {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            echo "The file ". htmlspecialchars( basename( $_FILES["image"]["name"])). " has been uploaded.";

            // Insert dish details into the database
            $image_path = $target_file;
            $sql = "INSERT INTO dish (name, price, description, type, image) VALUES ('$name', '$price', '$description', '$type', '$image_path')";

            if ($conn->query($sql) === TRUE) {
                echo "New dish added successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }

            // Close the database connection
            $conn->close();

            // Reload the page using JavaScript after a delay
            echo "<script>
                    setTimeout(function() {
                        window.location.href = 'add_dish.php';
                    }, 1000); // 1000 milliseconds = 1 second delay
                 </script>";
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Dish</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Alata&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #ffffff;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f8f9fa;
        }

        .form-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        .form-container h1 {
            text-align: center;
            color: #98643c;
            font-family: "Alata", sans-serif;
        }

        .form-container form {
            display: flex;
            flex-direction: column;
        }

        .form-container form label {
            margin-top: 10px;
            font-size: 16px;
            color: #98643c;
        }

        .form-container form input[type="text"],
        .form-container form input[type="number"],
        .form-container form input[type="file"],
        .form-container form textarea,
        .form-container form select {
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-container form input[type="submit"] {
            margin-top: 20px;
            padding: 10px;
            background-color: #98643c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .form-container form input[type="submit"]:hover {
            background-color: #c09464;
        }

        .message {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Add New Dish</h1>
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Include database connection file
            include 'db.php';

            // Retrieve form data
            $name = $_POST['name'];
            $price = $_POST['price'];
            $description = $_POST['description'];
            $type = $_POST['type'];

            // Handle file upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                // Define the directory to save uploaded files
                $upload_dir = 'uploads/';

                // Ensure the directory exists
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                // Get file info
                $file_tmp = $_FILES['image']['tmp_name'];
                $file_name = basename($_FILES['image']['name']);
                $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);

                // Create a unique file name
                $file_new_name = uniqid() . '.' . $file_ext;

                // Move the uploaded file to the uploads directory
                $file_path = $upload_dir . $file_new_name;
                if (move_uploaded_file($file_tmp, $file_path)) {
                    // File upload successful, create a URL for the file
                    $image_url = $file_path; // This will be used to store in the database

                    // Insert dish into database
                    $query = "INSERT INTO dish (name, price, image, description, type) VALUES (?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("sdsss", $name, $price, $image_url, $description, $type);

                    if ($stmt->execute()) {
                        echo "<p class='message' style='color: green;'>Dish added successfully!</p>";
                    } else {
                        echo "<p class='message' style='color: red;'>Error: " . $stmt->error . "</p>";
                    }

                    // Close the statement and connection
                    $stmt->close();
                    $conn->close();

                    // Reload the page using JavaScript after a delay
                    echo "<script>
                            setTimeout(function() {
                                window.location.href = 'add_dish.php';
                            }, 1000); // 1000 milliseconds = 1 second delay
                         </script>";
                } else {
                    echo "<p class='message' style='color: red;'>Error uploading file.</p>";
                }
            } else {
                echo "<p class='message' style='color: red;'>File upload error.</p>";
            }
        }
        ?>

        <form action="add_dish.php" method="post" enctype="multipart/form-data">
            <label for="name">Dish Name:</label>
            <input type="text" id="name" name="name" required><br><br>

            <label for="price">Price (RM):</label>
            <input type="number" step="0.01" id="price" name="price" required><br><br>

            <label for="description">Description:</label>
            <textarea id="description" name="description" required></textarea><br><br>

            <label for="type">Cuisine Type:</label>
            <select id="type" name="type" required>
                <option value="malay">Malay</option>
                <option value="arabic">Arabic</option>
                <option value="japanese">Japanese</option>
                <!-- Add more options as needed -->
            </select><br><br>

            <label for="image">Upload Image:</label>
            <input type="file" id="image" name="image" accept="image/*" required><br><br>

            <input type="submit" value="Add Dish">
        </form>

    </div>
</body>
</html>
