<?php
 // Include database connection
 include 'connection.php';
 
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vendor_name = $_POST['vendor_name'];
    $vendor_contact = $_POST['vendor_contact'];
    $address = $_POST['address'];
    $district = $_POST['district'];
    $state = $_POST['state'];
    $country = $_POST['country'];
    $pincode = $_POST['pincode'];
    $gst = $_POST['gst'];
    $balance_amount = $_POST['balance_amount'];
    // $created_by = $_POST['created_by'];
    $created_by =  1;

    // Insert data using a stored procedure
    $stmt = $conn->prepare("CALL sp_insert_vendor(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssds", $vendor_name, $vendor_contact, $address, $district, $state, $country, $pincode, $gst, $balance_amount, $created_by);

    if ($stmt->execute()) {
        echo "Vendor registered successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Vendor Registration</title>
    <style>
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

        input, select, button {
            width: calc(80% - 10px);
            padding: 12px;
            margin: 8px 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            padding: 10px 20px; 
            width: auto;  
            max-width: 200px;  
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

        button:hover {
            background: #218838;
        }

        @media (max-width: 480px) {
            .container {
                width: 95%;
                padding: 15px;
            }
            input, select, button {
                font-size: 14px;
                padding: 10px;
            }
        }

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

    <h2>Vendor Registration</h2>

    <form id="vendorForm">
        <label for="vendor_name">Vendor Name:</label>
        <input type="text" id="vendor_name" name="vendor_name" required>

        <label for="vendor_contact">Vendor Contact:</label>
        <input type="text" id="vendor_contact" name="vendor_contact" required><br>

        <label for="address">Address:</label>
        <input type="text" id="address" name="address" required>

        <label for="district">District:</label>
        <input type="text" id="district" name="district" required><br>

        <label for="state">State:</label><br>
        <input type="text" id="state" name="state" required>

        <label for="country">Country:</label>
        <input type="text" id="country" name="country" required>

        <label for="pincode">Pincode:</label>
        <input type="text" id="pincode" name="pincode" required><br>

        <label for="gst">GST Number:</label>
        <input type="text" id="gst" name="gst" required>

        <label for="balance_amount">Balance Amount:</label>
        <input type="number" id="balance_amount" name="balance_amount" step="0.01" required>

        <!-- <label for="created_by">Created By:</label>
        <input type="text" id="created_by" name="created_by" required> -->

        <button type="submit">Register</button>
    </form>

    <div id="message"></div>  
</div>

<script>
    $(document).ready(function() {
        $('#vendorForm').submit(function(event) {
            event.preventDefault();    

            var formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: 'insert_vendor.php', // The same file handles form submission
                data: formData,   
                success: function(response) {
                    $("#message").html(response).css("color", "green");
                    $('#vendorForm')[0].reset();
                },
                error: function(xhr, status, error) {
                    $("#message").html("Error occurred!").css("color", "red");   
                }
            });
        });
    });
</script>

</body>
</html>
