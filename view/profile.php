<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$email = $_SESSION['email'] ?? 'Not available';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - OPTIFIX</title>
    <style>
        body{
            font-family:Arial;
            background:#f1f5f9;
            padding:40px;
        }
        .card{
            background:#fff;
            max-width:450px;
            margin:auto;
            padding:30px;
            border-radius:8px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }
        h2{text-align:center;margin-bottom:20px;color:#1e293b;}
        p{margin:12px 0;color:#334155;}
        .btn{
            display:block;
            text-align:center;
            margin-top:20px;
            padding:12px;
            background:#38bdf8;
            color:#000;
            text-decoration:none;
            border-radius:5px;
            font-weight:bold;
        }
        .btn:hover{background:#0ea5e9;}
        .back{
            display:block;
            text-align:center;
            margin-top:15px;
            color:#64748b;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>My Profile</h2>

    <p><strong>Username:</strong> <?= htmlspecialchars($username) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    <p><strong>Password:</strong> ********</p>

    <a href="resetpassword.php" class="btn">Change Password</a>
    <a href="requestService.php" class="back">← Back</a>
</div>

</body>
</html>
