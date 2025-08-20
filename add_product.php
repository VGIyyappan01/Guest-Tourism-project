<?php

include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productName = htmlspecialchars($_POST['product_name']);
    $productPrice = htmlspecialchars($_POST['product_price']);
    $description = htmlspecialchars($_POST['description']);
    $uploadDir = "products/";

    // Ensure uploads folder exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Handle file upload
    $image = $_FILES['image'];
    $imageName = basename($image['name']);
    $targetFile = $uploadDir . $imageName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($imageFileType, $allowedTypes)) {
        if (move_uploaded_file($image['tmp_name'], $targetFile)) {
            echo "<h3>Product Uploaded Successfully!</h3>";
            echo "<p><strong>Name:</strong> $productName</p>";
            echo "<p><strong>Price:</strong> \$$productPrice</p>";
            echo "<p><strong>Description:</strong> $description</p>";
            echo "<img src='$targetFile' alt='Product Image' width='200'>";
            exit;
        } else {
            echo "<p style='color: red;'>Error uploading image.</p>";
            exit;
        }
    } else {
        echo "<p style='color: red;'>Invalid file type. Only JPG, JPEG, PNG & GIF allowed.</p>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AJAX Product Upload</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        label {
            display: block;
            /* font-weight: bold; */
            margin-top: 10px;
            text-align: left;
        }

        input, textarea {
            width: 80%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 50%;
            padding: 10px;
            border: none;
            background: #007bff;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background: #0056b3;
        }

        #response {
            margin-top: 20px;
            padding: 10px;
            background: #e8f0fe;
            border-radius: 5px;
            text-align: center;
        }
        /* Back Button Styling */
        .back-button {
            position: absolute;
            top: 10px;
            left: 20px;
            /* background-color: #ddd; */
            padding: 10px;
            border-radius: 5px;
            font-size: 25px;
            cursor: pointer;
            display: flex;
            align-items: center;
            color:green;
        }

        .back-button i {
            margin-right: 8px;
        }
    </style>
</head>
<body>

    <div class="container">

      <!-- Back Button -->
    <div class="back-button" onclick="window.history.back()">
        <i>&#8592;</i>  
    </div><br><br>

        <h2>Upload Product</h2>
        <form id="productForm" enctype="multipart/form-data">
            <label for="product_name">Product Name:</label>
            <input type="text" name="product_name" id="product_name" required>

            <label for="product_price">Product Price ($):</label>
            <input type="number" name="product_price" id="product_price" step="0.01" required>

            <label for="description">Product Description:</label>
            <textarea name="description" id="description" rows="4" required></textarea>

            <label for="image">Choose Product Image:</label>
            <input type="file" name="image" id="image" accept="image/*" required>

            <button type="submit">Upload Product</button>
        </form>

        <div id="response"></div>
    </div>

    <script>
        document.getElementById("productForm").addEventListener("submit", function(event) {
            event.preventDefault(); // Prevent default form submission

            let formData = new FormData(this); // Get form data
            let responseDiv = document.getElementById("response");

            fetch("add_product.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                responseDiv.innerHTML = data; // Show response from PHP
            })
            .catch(error => {
                responseDiv.innerHTML = "<p style='color:red;'>Error sending data.</p>";
            });
        });
    </script>

</body>
</html>
