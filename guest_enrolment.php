<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Enrolment</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        }
        .container {
            width: 70%;
            max-width: 400px;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input, button {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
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
    </style>
</head>
<body>
    <div class="container">


      <!-- Back Button -->
    <div class="back-button" onclick="window.history.back()">
        <i>&#8592;</i>  
    </div><br><br>


        <h2>Guest Enrolment</h2>
        <form id="guestForm" method="POST">
            <!-- <label for="hotel_id">Hotel ID:</label>
            <input type="number" name="hotel_id" id="hotel_id" required> -->
            
            <label for="room_id">Room Name & Number:</label>
            <input type="number" name="room_id" id="room_id" required>
            
            <label for="no_of_guest">No. of Guests:</label>
            <input type="number" name="no_of_guest" id="no_of_guest" required>
            
            <!-- <label for="created_by">Created By:</label>
            <input type="text" name="created_by" id="created_by" required> -->
            
            <label for="check_out_time">Check Out Time:</label>
            <input type="datetime-local" name="check_out_time" id="check_out_time" required>
            
            <button type="submit">Submit</button>    
        </form>
        <p id="message"></p>
    </div>

    <script>
        $(document).ready(function(){
            $('#guestForm').submit(function(event) {
                event.preventDefault();
                $.ajax({
                    url: 'guest_enrolment.php', // Same file handling submission
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        $("#message").html(response).css("color", "green");
                        $("#guestForm")[0].reset();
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

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'connection.php';
    
    $hotel_id = 1;
    $room_id = $_POST['room_id'];
    $no_of_guest = $_POST['no_of_guest'];
      // $created_by = $_POST['created_by'];
    $created_by =  1;
    $check_out_time = $_POST['check_out_time'];

    
    $stmt = $conn->prepare("CALL sp_guest_enrolment(?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $hotel_id, $room_id, $no_of_guest, $created_by, $check_out_time);
    
    if ($stmt->execute()) {
        echo "<script>$(document).ready(function() { $('#message').html('Guest enrolled successfully!').css('color', 'green'); });</script>";
    } else {
        echo "<script>$(document).ready(function() { $('#message').html('Error: " . $stmt->error . "').css('color', 'red'); });</script>";
    }
    
    $stmt->close();
    $conn->close();
}
?>
