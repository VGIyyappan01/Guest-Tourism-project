<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Registration</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        /* Scrollable Form Container */
        .container {
            width: 90%;
            max-width: 400px;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-height: 90vh;
            overflow-y: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        /* Input Fields */
        input, button {
            width: calc(100% - 10px);
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        /* Button Styling */
        button {
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            padding: 10px 20px;
            width: 100%;
        }

        button:hover {
            background: #218838;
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

        /* Mobile Responsive */
        @media (max-width: 480px) {
            .container {
                width: 95%;
                padding: 15px;
            }
            input, button {
                font-size: 14px;
                padding: 10px;
            }
        }

        /* Success/Error Message */
        #message {
            text-align: center;
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    

    <div class="container">

    <!-- Back Button -->
    <div class="back-button" onclick="window.history.back()">
        <i>&#8592;</i>  
    </div><br><br>

        <h2>Hotel Registration</h2>
        <form id="hotelForm">
            <label for="hotel_name">Hotel Name:</label>
            <input type="text" name="hotel_name" id="hotel_name" required>

            <label for="bill_name">Billing Name:</label>
            <input type="text" name="bill_name" id="bill_name" required>

            <label for="gst_no">GST Number:</label>
            <input type="text" name="gst_no" id="gst_no" required>

            <label for="address">Address:</label>
            <input type="text" name="address" id="address" required>

            <label for="district">District:</label>
            <input type="text" name="district" id="district" required>

            <label for="state">State:</label>
            <input type="text" name="state" id="state" required>

            <label for="country">Country:</label>
            <input type="text" name="country" id="country" required>

            <label for="pin_code">Pincode:</label>
            <input type="text" name="pin_code" id="pin_code" required>

            <label for="contact_1">Primary Contact:</label>
            <input type="text" name="contact_1" id="contact_1" required>

            <label for="contact_2">Secondary Contact (Optional):</label>
            <input type="text" name="contact_2" id="contact_2">

            <label for="hotel_reg_no">Hotel Registration No.:</label>
            <input type="text" name="hotel_reg_no" id="hotel_reg_no" required>

            <label for="no_of_room">Number of Rooms:</label>
            <input type="number" name="no_of_room" id="no_of_room" required>

            <button type="submit">Register</button>
        </form>

        <p id="message"></p>
    </div>

    <script>
        $(document).ready(function () {
            $("#hotelForm").submit(function (event) {
                event.preventDefault(); // Prevent page reload

                $.ajax({
                    url: "insert_hotel.php",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function (response) {
                        $("#message").html(response).css("color", "green");
                        $("#hotelForm")[0].reset(); // Reset form on success
                    },
                    error: function () {
                        $("#message").html("Error occurred!").css("color", "red");
                    }
                });
            });
        });
    </script>
</body>
</html>
