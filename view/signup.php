<?php
session_start();

$errorMsg = '';
if (isset($_GET['error'])) {
    $err = $_GET['error'];
    if ($err === 'email_exists') {
        $errorMsg = 'This email is already registered.';
    } elseif ($err === 'regerror') {
        $errorMsg = 'Registration failed. Try again.';
    } elseif ($err === 'badrequest') {
        $errorMsg = 'Please fill the form correctly.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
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
    </style>
</head>
<body>

<div class="login-container">
    <h2>Registration</h2>

    <?php if (!empty($errorMsg)): ?>
        <p class="error-msg"><?= htmlspecialchars($errorMsg) ?></p>
    <?php endif; ?>

    <form id="signupForm">

        <div class="input-group">
            <label>Username</label>
            <input type="text" id="signupUsername" placeholder="Choose a username" onblur="checkSignupUsername()">
            <p id="signupUError" class="error-msg"></p>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" id="signupEmail" placeholder="Enter your email" onblur="checkSignupEmail()">
            <p id="signupEError" class="error-msg"></p>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" id="signupPassword" placeholder="Create a password" onblur="checkSignupPassword()">
            <p id="signupPError" class="error-msg"></p>
        </div>

        <button type="button" onclick="signupUser()">Register</button>

        <p class="extra">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </form>
</div>

<script>
function checkSignupUsername() {
    const username = document.getElementById('signupUsername').value.trim();
    document.getElementById('signupUError').innerHTML =
        username.length < 3 ? "Username must be at least 3 characters!" : "";
}

function checkSignupEmail() {
    const email = document.getElementById('signupEmail').value.trim();
    const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    document.getElementById('signupEError').innerHTML =
        valid ? "" : "Please enter a valid email!";
}

function checkSignupPassword() {
    const password = document.getElementById('signupPassword').value;
    document.getElementById('signupPError').innerHTML =
        password.length < 4 ? "Password must be at least 4 characters!" : "";
}

function signupUser() {
    checkSignupUsername();
    checkSignupEmail();
    checkSignupPassword();

    if (
        document.getElementById('signupUError').innerHTML ||
        document.getElementById('signupEError').innerHTML ||
        document.getElementById('signupPError').innerHTML
    ) return;

    const user = {
        username: document.getElementById('signupUsername').value.trim(),
        email: document.getElementById('signupEmail').value.trim(),
        password: document.getElementById('signupPassword').value
    };

    const xhttp = new XMLHttpRequest();
    xhttp.open('POST', '../controller/signupCheck.php', true);
    xhttp.setRequestHeader("Content-type", "application/json");
    xhttp.send(JSON.stringify(user));

    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            if (res.status === 'success') {
                window.location.href = 'login.php?success=registered';
            } else {
                alert(res.message);
            }
        }
    };
}
</script>

</body>
</html>
