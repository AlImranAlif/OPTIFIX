<?php
session_start();
$err1 = $err2 = "";
if (isset($_GET['error'])) {
    $error = $_GET['error'];
    if ($error === "Invalid_user") {
        $err1 = "Please type valid username/password!";
    } elseif ($error === "badrequest") {
        $err2 = "Please login first!";
    }
}
$username = "";
$rememberChecked = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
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
            width: 350px;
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
        .checkbox-label {
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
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
            margin-bottom: 5px;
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
    <h2>Login</h2>
    <?php if (isset($_GET['success']) && $_GET['success'] === 'registered'): ?>
        <p class="success-msg">Registration successful! Please login.</p>
    <?php endif; ?>
    <?php if ($err2): ?><p class="error-msg"><?= htmlspecialchars($err2) ?></p><?php endif; ?>
    <?php if ($err1): ?><p class="error-msg"><?= htmlspecialchars($err1) ?></p><?php endif; ?>
    <form id="loginForm">
        <div class="input-group">
            <label>Username</label>
            <input type="text" id="loginUsername" value="<?= htmlspecialchars($username) ?>"
                   onblur="checkLoginUsername()">
            <p id="loginUError" class="error-msg"></p>
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" id="loginPassword" onblur="checkLoginPassword()">
            <p id="loginPError" class="error-msg"></p>
        </div>
        <label class="checkbox-label">
            <input type="checkbox" name="remember" <?= $rememberChecked ? 'checked' : '' ?>>
            Remember me
        </label>
        <button type="button" onclick="loginUser()">Login</button>
        <p id="loginSuccess" class="error-msg"></p>
        <p class="extra">
            Don't have an account? <a href="signup.php">Sign up</a><br>
            <a href="resetpassword.php">Forgot password?</a>
        </p>
    </form>
</div>
<script>
function checkLoginUsername() {
    const username = document.getElementById('loginUsername').value.trim();
    document.getElementById('loginUError').innerHTML =
        username === "" ? "Please type username!" : "";
}
function checkLoginPassword() {
    const password = document.getElementById('loginPassword').value;
    document.getElementById('loginPError').innerHTML =
        password === "" ? "Please type password!" : "";
}
function loginUser() {
    checkLoginUsername();
    checkLoginPassword();
    const username = document.getElementById('loginUsername').value.trim();
    const password = document.getElementById('loginPassword').value;
    const remember = document.querySelector('input[name="remember"]:checked') ? '1' : '0';

    const user = { username, password, remember };
    const data = JSON.stringify(user);

    const xhttp = new XMLHttpRequest();
    xhttp.open('POST', '../controller/loginCheck.php', true);
    xhttp.setRequestHeader("Content-type", "application/json");
    xhttp.send(data);

    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            const response = JSON.parse(this.responseText);
            if (response.status === 'success') {
                window.location.href =
                    response.role === 'admin' ? 'admin_dashboard.php' : 'user_dashboard.php';
            } else {
                document.getElementById('loginSuccess').innerHTML = response.message;
            }
        }
    }
}
</script>
</body>
</html>
