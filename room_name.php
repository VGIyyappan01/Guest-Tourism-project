<?php
// Include database connection
include 'connection.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Room_id = $_POST['Room_id'];
    $Room_name = $_POST['Room_name'];
    $Hotel_id = $_POST['Hotel_id'];
    $Created_by = $_POST['Created_by'];

    // Prepare the stored procedure call
    $stmt = $conn->prepare("CALL sp_insert_room_name(?, ?, ?, ?)");
    $stmt->bind_param("isii", $Room_id, $Room_name, $Hotel_id, $Created_by);

    if ($stmt->execute()) {
        echo "Room added successfully!";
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
    <title>Insert Room</title>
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
            width: 90%;
            max-width: 400px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input, button {
            width: 70%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        /* Button Styling */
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
        #response {
            margin-top: 10px;
            font-weight: bold;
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


    <h2>Insert Room Details</h2>
    
    <form id="roomForm">
        <label for="Room_id">Room ID</label>
        <input type="text" id="Room_id" name="Room_id" required>

        <label for="Room_name">Room Name</label>
        <input type="text" id="Room_name" name="Room_name" required>

        <label for="Hotel_id">Hotel ID</label>
        <input type="text" id="Hotel_id" name="Hotel_id" required>

        <label for="Created_by">Created By</label>
        <input type="text" id="Created_by" name="Created_by" required><br><br>

        <button type="submit">Submit</button>
    </form>
    
    <p id="response"></p>
</div>

<script>
    $(document).ready(function () {
        $("#roomForm").submit(function (event) {
            event.preventDefault(); 
            
            $.ajax({
                url: 'room_name.php', // The same file handles form submission
                type: "POST",
                data: $(this).serialize(),
                success: function (response) {
                    $("#response").html(response).css("color", "green");
                    $("#roomForm")[0].reset(); // Reset form after success
                },
                error: function () {
                    $("#response").html("Error occurred!").css("color", "red");
                }
            });
        });
    });
</script>

</body>
</html>
