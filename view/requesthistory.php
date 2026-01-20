<?php
session_start();

// Check if user is logged in and has role 'user'
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php?error=badrequest");
    exit;
}

require_once('../model/requestModel.php');

$username = $_SESSION['username'];

// Fetch all requests for this user
$requests = getUserRequests($username);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Request History - OPTIFIX</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
* {margin:0; padding:0; box-sizing:border-box; font-family: Arial,sans-serif;}
body {display:flex; height:100vh; background:#f1f5f9;}

/* Sidebar */
.sidebar {
    width:20%;
    background:#1e293b;
    color:#fff;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    padding:20px;
}
.sidebar .logo {display:flex; 
align-items:center; 
gap:10px;
 font-size:20px;
  font-weight:bold;
   cursor:pointer;
}
.sidebar .logo img {width:35px;}
.sidebar nav {margin-top:50px;
 display:flex;
  flex-direction:column; 
  gap:15px;}
.sidebar nav a {color:#fff;
 text-decoration:none;
  padding:10px 15px;
   border-radius:5px;
    transition: background 0.3s;}
.sidebar nav a:hover {background:#38bdf8;
 color:#000;}
.sidebar .logout button {width:100%;
 padding:10px; 
 border:none;
  border-radius:5px;
   background:#667eea;
    color:#fff;
     font-weight:bold; 
     cursor:pointer;}
.sidebar .logout button:hover {background:#5a67d8;}

/* Main content */
.main {width:80%; 
padding:20px;
 overflow-y:auto;}
.main-header {display:flex;
 justify-content:space-between; 
 align-items:center; 
 margin-bottom:30px;}
.main-header h2 {font-size:24px; 
color:#1e293b;}
.main-header .welcome {font-size:16px; 
color:#1e293b;}

/* Table */
table {width:100%; border-collapse:collapse; 
background:#fff; 
border-radius:10px;
 overflow:hidden; 
 box-shadow:0 5px 15px rgba(0,0,0,0.1);}
table th, table td {padding:12px 15px; 
border-bottom:1px solid #ddd;
 text-align:center;}
table th {background:#1e293b;
 color:#fff;}
table tr:nth-child(even) {background:#f9fafb;}
table tr:hover {background:#e0f2fe;}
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
            <a href="requestService.php">New Request</a>
            <a href="userRequestHistory.php">Request History</a>
        </nav>
    </div>
    <div class="logout">
        <button onclick="goLanding()">Logout</button>
    </div>
</div>

<!-- Main Content -->
<div class="main">
    <div class="main-header">
        <h2>Request History</h2>
        <div class="welcome">Welcome, <?= htmlspecialchars($username) ?></div>
    </div>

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
            <?php if(!empty($requests)): ?>
                <?php foreach($requests as $req): ?>
                    <tr>
                        <td><?= htmlspecialchars($req['id']) ?></td>
                        <td><?= htmlspecialchars($req['service']) ?></td>
                        <td><?= htmlspecialchars($req['status']) ?></td>
                        <td><?= htmlspecialchars($req['assigned_to'] ?? '-') ?></td>
                        <td><?= htmlspecialchars(date('Y-m-d', strtotime($req['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No requests submitted yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function goLanding() {
    window.location.href='../index.php'; // Redirect to landing or logout
}
</script>
</body>
</html>
