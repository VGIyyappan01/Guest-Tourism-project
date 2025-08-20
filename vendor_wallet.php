<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet Screen</title>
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

        .wallet-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 90%;
            max-width: 400px;
        }

        h2 {
            margin-bottom: 15px;
            color: #333;
        }

        .wallet-box, .bank-box {
            background: #007bff;
            color: white;
            padding: 10px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .bank-box {
            background: #28a745;
        }

        label {
            display: block;
            /* font-weight: bold; */
            margin-top: 10px;
            text-align: left;
        }

        input {
            width: 80%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #ff9800;
            color: white;
            border: none;
            padding: 10px;
            width: 50%;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background: #e68900;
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

    <div class="wallet-container">

    <!-- Back Button -->
    <div class="back-button" onclick="window.history.back()">
        <i>&#8592;</i>  
    </div><br><br>

        <h2>Your Wallet</h2>

        <div class="wallet-box" id="walletBalance">Wallet: $100.00</div>

        <label for="bankAccount">Bank Account Number:</label>
        <input type="text" id="bankAccount" placeholder="Enter Bank Account">

        <label for="amount">Amount to Transfer:</label>
        <input type="number" id="amount" placeholder="Enter Amount">

        <button onclick="transferToBank()">Transfer to Bank</button><br><br>

        <h2>Your Bank</h2>
        <div class="bank-box" id="bankBalance">Bank: $0.00</div>
    </div>

    <script>
        function transferToBank() {
            let wallet = document.getElementById("walletBalance");
            let bank = document.getElementById("bankBalance");
            let amountInput = document.getElementById("amount");
            let bankAccount = document.getElementById("bankAccount").value;

            let walletBalance = parseFloat(wallet.innerText.replace("Wallet: $", ""));
            let bankBalance = parseFloat(bank.innerText.replace("Bank: $", ""));
            let transferAmount = parseFloat(amountInput.value);

            if (!bankAccount) {
                alert("Please enter a bank account number!");
                return;
            }

            if (isNaN(transferAmount) || transferAmount <= 0) {
                alert("Enter a valid transfer amount!");
                return;
            }

            if (transferAmount > walletBalance) {
                alert("Insufficient wallet balance!");
                return;
            }

            // Deduct from wallet & add to bank balance
            walletBalance -= transferAmount;
            bankBalance += transferAmount;

            wallet.innerText = "Wallet: $" + walletBalance.toFixed(2);
            bank.innerText = "Bank: $" + bankBalance.toFixed(2);

            alert("Transferred $" + transferAmount.toFixed(2) + " to Bank Account: " + bankAccount);
            amountInput.value = "";
        }
    </script>

</body>
</html>
