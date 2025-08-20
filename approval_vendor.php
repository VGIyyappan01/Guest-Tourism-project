<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Contacts</title>
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
        }

        .container {
            width: 90%;
            margin: 20px auto;
            padding: 10px;
            background-color: white;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .vendor-table {
            width: 100%;
            border-collapse: collapse;
        }

        .vendor-table th, .vendor-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .vendor-table th {
            background-color:#007bff;
            color: white;
        }

        .vendor-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .vendor-table tr:hover {
            background-color: #ddd;
        }

        /* Mobile View */
        @media (max-width: 768px) {
            .vendor-table th, .vendor-table td {
                padding: 8px;
            }
            
            h1 {
                font-size: 20px;
            }

            .vendor-table {
                font-size: 14px;
            }
        }

        /* Small Devices */
        @media (max-width: 480px) {
            h1 {
                font-size: 18px;
            }

            .vendor-table th, .vendor-table td {
                font-size: 12px;
            }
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

        <h1>Approval Vendor</h1>
        <table class="vendor-table">
            <thead>
                <tr>
                    <th>Vendor Name</th>
                    <th>Contact Number</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>ABC Supplies</td>
                    <td>+123456789</td>
                </tr>
                <tr>
                    <td>XYZ Distributors</td>
                    <td>+987654321</td>
                </tr>
                <tr>
                    <td>Fresh Foods</td>
                    <td>+1122334455</td>
                </tr>
                <tr>
                    <td>Best Equipment</td>
                    <td>+5566778899</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
