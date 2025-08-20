<?php
 // Include database connection
include 'connection.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $master_id = 1;
    $tariff_date = $_POST['tariff_date'];
    $tariff_amount = $_POST['tariff_amount'];
    $gst_amount = $_POST['gst_amount'];
    $gst_percentage = $_POST['gst_percentage'];
    $net_tariff = $_POST['net_tariff'];
      // $created_by = $_POST['created_by'];
    $created_by = 1;

    // Insert data using a stored procedure
    $stmt = $conn->prepare("CALL sp_insert_room_tariff(?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issddds", $master_id, $tariff_date, $tariff_amount, $gst_amount, $gst_percentage, $net_tariff, $created_by);

    if ($stmt->execute()) {
        echo "Room tariff registered successfully!";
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
    <title>Room Tariff Registration</title>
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
            width: 80%;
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

        input, button {
            width: calc(70% - 10px);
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
    
    
        <h2>Room Tariff Registration</h2>
        <form id="roomTariffForm">
            <!-- <label for="master_id">Master ID:</label><br>
            <input type="text" name="master_id" required><br> -->

            <label for="tariff_date">Tariff Date:</label><br>
            <input type="date" name="tariff_date" required><br>

            <label for="tariff_amount">Tariff Amount:</label><br>
            <input type="number" name="tariff_amount" step="0.01" required><br>

            <label for="gst_amount">GST Amount:</label><br>
            <input type="number" name="gst_amount" step="0.01" required><br>

            <label for="gst_percentage">GST Percentage:</label><br>
            <input type="number" name="gst_percentage" step="0.01" required><br>

            <label for="net_tariff">Net Tariff:</label><br>
            <input type="number" name="net_tariff" step="0.01" required><br>

            <!-- <label for="created_by">Created By:</label><br>
            <input type="text" name="created_by" required><br><br> -->

            <button type="submit">Register</button>
        </form>

        <div id="message"></div>
    </div>

    <script>
        $(document).ready(function() {
            $('#roomTariffForm').submit(function(event) {
                event.preventDefault();   

                var formData = $(this).serialize();

                $.ajax({
                    type: 'POST',
                    url: 'insert_room_tariff.php', // The same file will handle form submission
                    data: formData,  
                    success: function(response) {
                        $("#message").html(response).css("color", "green");
                        $('#roomTariffForm')[0].reset();
                    },
                    error: function(xhr, status, error) {
                        $('#message').html('Error: ' + error).css("color","red");  
                    }
                });
            });
        });
    </script>

</body>
</html>
