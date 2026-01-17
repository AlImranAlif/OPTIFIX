<?php
session_start();
// Example: Set username, replace with actual login session
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - OPTIFIX</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family: Arial,sans-serif; }

        body { display:flex; height:100vh; }

        /* Sidebar 20% */
        .sidebar {
            width:20%;
            background:#1e293b;
            color:#fff;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            padding:20px;
        }

        .sidebar .logo {
            display:flex;
            align-items:center;
            gap:10px;
            font-size:20px;
            font-weight:bold;
            cursor:pointer;
        }

        .sidebar .logo img {
            width:35px;
        }

        .sidebar nav {
            margin-top:50px;
            display:flex;
            flex-direction:column;
            gap:15px;
        }

        .sidebar nav a {
            color:#fff;
            text-decoration:none;
            padding:10px 15px;
            border-radius:5px;
            transition: background 0.3s;
        }

        .sidebar nav a:hover {
            background:#38bdf8;
            color:#000;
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


        /* Main Content 80% */
        .main {
            width:80%;
            background:#f1f5f9;
            padding:20px;
            overflow-y:auto;
        }

        /* Header */
        .main-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .main-header h2 {
            font-size:24px;
            color:#1e293b;
        }

        .main-header .welcome {
            font-size:16px;
            color:#1e293b;
        }

        /* Stats boxes */
        .stats {
            display:flex;
            gap:20px;
            margin-bottom:30px;
        }

        .stats .box {
            background:#fff;
            flex:1;
            padding:20px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            text-align:center;
        }

        .stats .box h3 { font-size:20px; color:#1e293b; margin-bottom:10px; }
        .stats .box p { font-size:14px; color:#334155; }

        /* Service history table */
        table {
            width:100%;
            border-collapse:collapse;
            background:#fff;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        table th, table td {
            padding:12px 15px;
            border-bottom:1px solid #ddd;
            text-align:center;
        }

        table th {
            background:#1e293b;
            color:#fff;
        }

        table tr:nth-child(even) { background:#f9fafb; }

        table tr:hover { background:#e0f2fe; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
    <div>
        <div class="logo" onclick="goLanding()">
            <img src="../image/unnamed.jpg" alt="OPTIFIX">
            OPTIFIX
        </div>
        <nav>
            <a href="userdashboard.php">Dashboard</a>
            <a href="requestsevice.php">New Request</a> 
            <a href="userdashboard.php">Request History</a>
        </nav>
    </div>
    <div class="logout">
        <button onclick="goLanding()">Logout</button>
    </div>
</div>
    <!-- Main Content -->
    <div class="main">
        <div class="main-header">
            <h2>OPTIFIX - Your Daily IT Support</h2>
            <div class="welcome">Welcome, <?= htmlspecialchars($username) ?></div>
        </div>

        <!-- Stats Boxes -->
        <div class="stats">
            <div class="box">
                <h3>Total Requests</h3>
                <p>10</p>
            </div>
            <div class="box">
                <h3>Pending Requests</h3>
                <p>3</p>
            </div>
            <div class="box">
                <h3>Completed Requests</h3>
                <p>7</p>
            </div>
        </div>

        <!-- Service History Table -->
        <h3>Service History</h3>
        <table>
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Assigned To</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <!-- Example data, replace with PHP loop -->
                <tr>
                    <td>1</td>
                    <td>Computer Repair</td>
                    <td>Pending</td>
                    <td>John Doe</td>
                    <td>2026-01-17</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Network Support</td>
                    <td>Completed</td>
                    <td>Jane Smith</td>
                    <td>2026-01-16</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Virus Removal</td>
                    <td>Pending</td>
                    <td>Mike Brown</td>
                    <td>2026-01-15</td>
                </tr>
            </tbody>
        </table>
    </div>

<script>
    function goLanding() {
        window.location.href='../index.php'; // Path to your landing page
    }
</script>
</body>
</html>
