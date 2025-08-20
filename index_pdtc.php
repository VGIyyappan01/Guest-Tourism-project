<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PDTC Management</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        .menu-btn {
    position: fixed;
    top: 15px;
    left: 15px; /* Changed from right to left */
    font-size: 26px;
    cursor: pointer;
    color: #ff6347;
    z-index: 1000;
    transition: transform 0.3s;
}
.menu-btn:hover {
    transform: scale(1.1);
}

.side-nav {
    height: 100vh;
    width: 260px;
    position: fixed;
    top: 0;
    left: -260px; /* Changed from right to left */
    background-color: #2c3e50;
    padding-top: 70px;
    transition: 0.4s ease-in-out;
    box-shadow: 3px 0px 10px rgba(0, 0, 0, 0.3); /* Adjusted shadow direction */
}

.side-nav a {
    padding: 15px 25px;
    text-decoration: none;
    font-size: 17px;
    font-weight: 500;
    color: white;
    display: flex;
    align-items: center;
    transition: 0.3s;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.side-nav a i {
    margin-right: 12px;
    font-size: 20px;
}

.side-nav a:hover {
    background-color: #ff6347;
    color: white;
    padding-left: 30px;
}

.close-btn {
    position: absolute;
    top: 15px;
    right: 15px; /* Changed from left to right */
    font-size: 28px;
    cursor: pointer;
    color: white;
    transition: transform 0.3s;
}
.close-btn:hover {
    transform: rotate(90deg);
}

.content {
    padding: 60px 30px;
    text-align: center;
}

h3 {
    color: #34495e;
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 20px;
}

p {
    color: #555;
    font-size: 16px;
    line-height: 1.6;
}

.btn {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 25px;
    font-size: 15px;
    font-weight: 600;
    color: white;
    background: linear-gradient(135deg, #ff7b00, #ff0080);
    border: none;
    border-radius: 25px;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}
.btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
}

@media screen and (max-width: 768px) {
    .side-nav {
        width: 240px;
    }
    .side-nav a {
        font-size: 16px;
        padding: 14px 22px;
    }
    h3 {
        font-size: 26px;
    }
    p {
        font-size: 15px;
    }
    .btn {
        font-size: 14px;
        padding: 10px 22px;
    }
}

@media screen and (max-width: 480px) {
    .side-nav {
        width: 220px;
    }
    .side-nav a {
        font-size: 14px;
        padding: 12px 18px;
    }
    h3 {
        font-size: 22px;
    }
    p {
        font-size: 14px;
    }
    .btn {
        font-size: 12px;
        padding: 8px 18px;
    }
}
    </style>
</head>
<body>

    <span class="menu-btn" onclick="openNav()">&#9776;</span>

    <div id="sideNav" class="side-nav">
        <span class="close-btn" onclick="closeNav()">&times;</span>
        <a href="insert_hotel.php"><i class="fas fa-building"></i> Hotel Registration</a>
        <a href="insert_vendor.php"><i class="fas fa-user-tie"></i> Vendor Registration</a>
        <a href="approval_hotel.php"><i class="fas fa-check-circle"></i>Approval Hotals</a>
        <a href="approval_vendor.php"><i class="fas fa-clipboard-check"></i>Approval  Vendors </a>
        <a href="settings.php"><i class="fas fa-sliders-h"></i> Settings</a>
    </div>

    <div class="content">
        <h3>Welcome to PDTC Management</h3>
        <p>Manage hotels, vendors, and approvals with ease.</p>
        <button class="btn">Get Started</button>
    </div>

    <script>
       function openNav() {
    document.getElementById("sideNav").style.left = "0";
}
function closeNav() {
    document.getElementById("sideNav").style.left = "-260px";
}
    </script>

</body>
</html>
