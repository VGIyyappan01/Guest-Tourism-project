<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products</title>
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
                flex-direction: column;
                padding: 10px;
            }

            .container {
                text-align: center;
                margin-bottom: 20px;
            }

            h2 {
                font-size: 24px;
            }

            table {
                width: 100%;
                margin-top: 20px;
                border-collapse: collapse;
                border: 1px solid #ddd;
            }

            th, td {
                padding: 10px;
                border: 1px solid #ddd;
                text-align: center;
            }

            th {
                background-color: #007bff; /* Blue color */
                color: white;
            }

            /* Table images */
            img {
                max-width: 80px;
                max-height: 80px;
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

            /* Mobile view adjustments */
            @media (max-width: 768px) {
                table {
                    width: 100%;
                    font-size: 14px;
                }
                
                th, td {
                    padding: 8px;
                }

                img {
                    max-width: 60px;
                    max-height: 60px;
                }
                
                /* Make table scrollable on smaller screens */
                table {
                    display: block;
                    overflow-x: auto;
                    white-space: nowrap;
                }
            }

            /* Extra small mobile (portrait) view */
            @media (max-width: 480px) {
                h2 {
                    font-size: 20px;
                }
                
                table {
                    font-size: 12px;
                }

                th, td {
                    padding: 6px;
                }
                
                img {
                    max-width: 50px;
                    max-height: 50px;
                }
            }

    </style>
</head>
<body>

    <div class="container">
    <!-- Back Button -->
    <div class="back-button" onclick="window.history.back()">
        <i>&#8592;</i>  
    </div><br><br>


        <h2>Verifed Products</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Description</th>
                <th>Image</th>
            </tr>
        </thead>
        <tbody>
            <!-- Dummy Data Start -->
            <tr>
                <td>Product 1</td>
                <td>This is a dummy product description. It's a sample product.</td>
                <td><img src="products/art.jpg" alt="Product 1 Image"></td>
            </tr>
            <tr>
                <td>Product 2</td>
                <td>This is another dummy product description. It can be anything.</td>
                <td><img src="products/art2.jpg" alt="Product 2 Image"></td>
            </tr>
            <tr>
                <td>Product 3</td>
                <td>Another dummy product. This one is a placeholder.</td>
                <td><img src="products/art3.jpg" alt="Product 3 Image"></td>
            </tr>
            <tr>
                <td>Product 4</td>
                <td>Dummy product with a short description for testing.</td>
                <td><img src="products/art4.jpg" alt="Product 4 Image"></td>
            </tr>
            <!-- Dummy Data End -->
        </tbody>
    </table>

</body>
</html>
