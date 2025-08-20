<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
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
            font-size: 14px;
        }
        input {
            width: 70%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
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

        button {
            width: 20%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 5px;
            background:  #28a745;
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        button:hover {
            background: linear-gradient(45deg, #0056b3, #004099);
            box-shadow: 2px 4px 12px rgba(0, 0, 0, 0.3);
            transform: scale(1.05);
        }
        
         
    </style>
</head>
<body>
    <div class="container">
         <!-- Back Button -->
      <div class="back-button" onclick="window.history.back()">
        <i>&#8592;</i>  
    </div><br><br>

        <h2>Set Room Name</h2>
        <label for="room1">Room Name 1</label>
        <input type="text" id="room1" name="room1">
        
        <label for="room2">Room Name 2</label>
        <input type="text" id="room2" name="room2">
        
        <label for="room3">Room Name 3</label>
        <input type="text" id="room3" name="room3">
        
        <label for="room4">Room Name 4</label>
        <input type="text" id="room4" name="room4">
        
        <label for="room5">Room Name 5</label>
        <input type="text" id="room5" name="room5"><br>

        <button type="submit">Submit</button>
    </div>
</body>
</html>
