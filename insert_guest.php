<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $master_id = 1;
    $guest_name = $_POST['guest_name'];
    $guest_contact = $_POST['guest_contact'];
    // $guest_category = $_POST['guest_category'];
    $aadhar_id = $_POST['aadhar_id'];
    $gender = $_POST['gender'];
    $guest_type = $_POST['guest_type'];
    $address = $_POST['address'];
    $district = $_POST['district'];
    $state = $_POST['state'];
    $country = $_POST['country'];
    $pin_code = $_POST['pin_code'];
      // $created_by = $_POST['created_by'];
    $created_by = 1;

    // Call the stored procedure
    $stmt = $conn->prepare("CALL sp_insert_guest(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issississsssi", 
        $master_id, $guest_name, $guest_contact, $guest_category, $aadhar_id, 
        $gender, $guest_type, $address, $district, $state, $country, $pin_code, $created_by
    );

    if ($stmt->execute()) {
        echo "<script>$('#message').html('Guest registered successfully').css('color', 'green');</script>";
    } else {
        echo "<script>$('#message').html('Error: " . $stmt->error . "').css('color', 'red');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Registration</title>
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
        h2 { text-align: center; margin-bottom: 20px; }
        input, select, button {
            width: calc(100% - 20px);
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
            max-width: 200px;  
        }
        button:hover { 
            background: #218838; }
        @media (max-width: 480px) {
        .container {
             width: 95%; 
             padding: 15px; 
            }
            input, select, button {
                 font-size: 14px;
                  padding: 10px; }
        }
        #message {
             text-align: center;
             margin-top: 10px; 
             font-weight: bold; }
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

        <h2>Guest Registration</h2>
        <form id="guestForm" method="post">
            <!-- <label for="master_id">Master ID:</label>
            <input type="text" name="master_id" required> -->

            <label for="guest_name">Guest Name:</label>
            <input type="text" name="guest_name" required>

            <label for="guest_contact">Contact Number:</label>
            <input type="text" name="guest_contact" required>

            <!-- <label for="guest_category">Category:</label>
            <input type="text" name="guest_category" required> -->

            <label for="aadhar_id">Aadhar ID:</label>
            <input type="text" name="aadhar_id" required>

            <label for="gender">Gender:</label>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>

            <label for="guest_type">Guest Type:</label>
            <select name="guest_type" required>
                <option value="">Select Guest Type</option>
                <option value="kids">Kids</option>
                <option value="adult">Adult</option>
            </select>

            <!-- <label for="created_by">Created By:</label>
            <input type="text" name="created_by" required> -->

            <h3>Guest Address</h3>
            <label for="address">Address:</label>
            <input type="text" name="address" required>

            <label for="district">District:</label>
            <input type="text" name="district" required>

            <label for="state">State:</label>
            <input type="text" name="state" required>

            <label for="country">Country:</label>
            <input type="text" name="country" required>

            <label for="pin_code">Pincode:</label>
            <input type="text" name="pin_code" required>

            <button type="submit">Submit</button>
        </form>
        <p id="message"></p>
    </div>
</body>
</html>
