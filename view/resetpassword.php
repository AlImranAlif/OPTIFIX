<?php
session_start();

$errorMsg = "";
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'invalid_email') {
        $errorMsg = "Email not found!";
    } elseif ($_GET['error'] === 'failed') {
        $errorMsg = "Password reset failed. Try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            height: 100vh;
            background: linear-gradient(135deg, #374be3, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: #fff;
            padding: 30px;
            width: 360px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            outline: none;
        }

        .input-group input:focus {
            border-color: #667eea;
        }

        button {
            width: 100%;
            padding: 10px;
            border: none;
            background: #667eea;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #5a67d8;
        }

        .extra {
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
        }

        .extra a {
            color: #667eea;
            text-decoration: none;
        }

        .error-msg {
            color: red;
            font-size: 13px;
            margin-bottom: 10px;
            text-align: center;
        }

        .success-msg {
            color: green;
            font-size: 14px;
            margin-bottom: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Reset Password</h2>

    <?php if ($errorMsg): ?>
        <p class="error-msg"><?= htmlspecialchars($errorMsg) ?></p>
    <?php endif; ?>

    <p id="msg"></p>

    <form id="resetForm">
        <div class="input-group">
            <label>Email</label>
            <input type="email" id="email" placeholder="Enter your registered email">
        </div>

        <div class="input-group">
            <label>New Password</label>
            <input type="password" id="newPassword">
        </div>

        <div class="input-group">
            <label>Confirm Password</label>
            <input type="password" id="confirmPassword">
        </div>

        <button type="button" onclick="resetPassword()">Reset Password</button>

        <p class="extra">
            Back to <a href="login.php">Login</a>
        </p>
    </form>
</div>

<script>
function resetPassword() {
    const email = document.getElementById('email').value.trim();
    const pass1 = document.getElementById('newPassword').value;
    const pass2 = document.getElementById('confirmPassword').value;
    const msg = document.getElementById('msg');

    if (email === "" || pass1 === "" || pass2 === "") {
        msg.innerHTML = "All fields are required!";
        msg.className = "error-msg";
        return;
    }

    if (pass1 !== pass2) {
        msg.innerHTML = "Passwords do not match!";
        msg.className = "error-msg";
        return;
    }

    const data = JSON.stringify({
        email: email,
        password: pass1
    });

    const xhttp = new XMLHttpRequest();
    xhttp.open("POST", "../controller/resetPasswordCheck.php", true);
    xhttp.setRequestHeader("Content-type", "application/json");
    xhttp.send(data);

    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            if (res.status === "success") {
                msg.innerHTML = "Password reset successful!";
                msg.className = "success-msg";
                setTimeout(() => {
                    window.location.href = "login.php";
                }, 1500);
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
