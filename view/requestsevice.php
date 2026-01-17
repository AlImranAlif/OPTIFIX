<?php
session_start();

// Example: set username from session
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "User";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request Service - OPTIFIX</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {margin:0; padding:0; box-sizing:border-box; font-family: Arial, sans-serif;}
        body {background: #f1f5f9; height:100vh; display:flex; overflow:hidden;}
        
        /* Sidebar 20% */
        .sidebar {
            width: 20%;
            background: #1e293b;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar .top-logo {
            text-align: center;
            padding: 20px 10px;
            cursor:pointer;
        }
        .sidebar .top-logo img {width: 50px; display:block; margin:0 auto;}
        .sidebar .top-logo h2 {margin-top:10px; font-size:18px;}

        .sidebar nav {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            padding: 20px 0;
        }
        .sidebar nav a {
            display:block;
            padding: 12px 20px;
            margin:5px 10px;
            color: #fff;
            text-decoration:none;
            border-radius:5px;
            transition:0.3s;
        }
        .sidebar nav a:hover {background: #38bdf8; color:#000;}

        .sidebar .logout {
            padding: 15px 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        .sidebar .logout button {
            width: 100%;
            padding: 10px;
            border:none;
            border-radius:5px;
            background: #667eea;
            color:#fff;
            font-weight:bold;
            cursor:pointer;
        }
        .sidebar .logout button:hover {background:#5a67d8;}

        /* Main content 80% */
        .main {
            width: 80%;
            padding: 20px 40px;
            overflow-y: auto;
        }

        .main-header {
            display:flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .main-header h2 {font-size:24px; color:#1e293b;}
        .main-header span {font-size:16px; color:#334155;}

        .description {
            margin-bottom: 30px;
            font-size:16px;
            color:#334155;
        }

        .request-form {
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }
        .request-form label {display:block; margin-bottom:5px; color:#1e293b; font-weight:bold;}
        .request-form select,
        .request-form textarea,
        .request-form input {
            width:100%;
            padding:10px;
            margin-bottom:15px;
            border-radius:5px;
            border:1px solid #ccc;
            outline:none;
        }
        .request-form textarea {resize:none; height:100px;}
        .request-form button {
            padding:12px 20px;
            border:none;
            border-radius:5px;
            background:#38bdf8;
            color:#000;
            font-weight:bold;
            cursor:pointer;
        }
        .request-form button:hover {background:#0ea5e9;}

        .success-msg {color:green; margin-bottom:10px;}
        .error-msg {color:red; margin-bottom:10px;}
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div>
        <!-- Logo clickable to landing page -->
        <div class="top-logo" onclick="goLanding()">
            <img src="../image/unnamed.jpg" alt="OPTIFIX Logo">
            <h2>OPTIFIX</h2>
        </div>
        <nav>
            <a href="userdashboard.php">Dashboard</a>
            <a href="requestService.php">New Request</a>
            <a href="requestHistory.php">Request History</a>
        </nav>
    </div>
    <div class="logout">
        <button onclick="goLanding()">Logout</button>
    </div>
</div>

<!-- Main content -->
<div class="main">
    <div class="main-header">
        <h2>OPTIFIX - Your Daily IT Support</h2>
        <span>  Welcome, <a href="profile.php" style="color:#0ea5e9; font-weight:bold; text-decoration:none;">
        <?= htmlspecialchars($username) ?></a>
</span>
    </div>

    <div class="description">
        Select the IT service you need and describe your issue. Our team will respond promptly.
    </div>

    <div class="request-form">
        <p id="msg"></p>
        <form id="serviceForm">
            <label for="service">Select Service</label>
            <select id="service" name="service" required>
                <option value="">--Select Service--</option>
                <option value="Computer Repair">Computer Repair</option>
                <option value="Software Installation">Software Installation</option>
                <option value="Network Support">Network Support</option>
                <option value="Printer Support">Printer Support</option>
                <option value="Virus Removal">Virus Removal</option>
                <option value="OS Support">OS Support</option>
            </select>

            <label for="description">Problem Description</label>
            <textarea id="description" name="description" placeholder="Describe your problem..." required></textarea>

            <button type="button" onclick="submitRequest()">Submit Request</button>
        </form>
    </div>
</div>

<script>
function goLanding() {
    window.location.href = '../index.php';
}

function submitRequest() {
    const service = document.getElementById('service').value;
    const description = document.getElementById('description').value.trim();
    const msg = document.getElementById('msg');

    if(service === "" || description === "") {
        msg.innerHTML = "All fields are required!";
        msg.className = "error-msg";
        return;
    }

    const data = JSON.stringify({service, description});

    const xhttp = new XMLHttpRequest();
    xhttp.open("POST", "../controller/submitRequestCheck.php", true);
    xhttp.setRequestHeader("Content-type", "application/json");
    xhttp.send(data);

    xhttp.onreadystatechange = function() {
        if(this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            if(res.status === "success") {
                msg.innerHTML = " your request is succesfully recived, Our service team will soon reach you. Thank you.";
                msg.className = "success-msg";
                document.getElementById('serviceForm').reset();
            } else {
                msg.innerHTML = res.message;
                msg.className = "error-msg";
            }
        }
    };
}
</script>

</body>
</html>
