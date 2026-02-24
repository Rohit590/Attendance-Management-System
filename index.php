<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            width: 380px;
            margin: 80px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 4px;
        }

        .success {
            color: green;
            font-size: 14px;
            margin-top: 10px;
            text-align: center;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<?php
session_start();
include 'db_connect.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $pass  = $_POST['pass'];

    if (empty($email) || empty($pass)) {
        $msg = "All fields are required!";
    }
    else {
        $stmt = $conn->prepare(
            'SELECT id, name, password, role FROM users WHERE email = ?'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 1) {
            $row = $res->fetch_assoc();

            if (password_verify($pass, $row['password'])) {
                $_SESSION['uid']  = $row['id'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['role'] = $row['role'];

                if ($row['role'] === 'admin') {
                    header('Location: admin/admin_dashboard.php');
                }
                else{
                header('Location: dashboard.php');
                }
                exit;
            } 
            else {
                $msg = "Invalid password!";
                }
        }
        else {
            $msg = "No user found with this email!";
        }
    }
}
?>


<div class="container">
    Don't have account ? 
    <a href="regi.php"  >Register here</a><br>
    If you are an Admin ? 
    <a href="admin/admin_login.php">Login here</a>
    <h2>Login</h2>

    <form method="post" onsubmit="return validateLogin()">

        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" id="email">
            <div class="error" id="emailError"></div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="pass" id="password">
            <div class="error" id="passwordError"></div>
        </div>

        <button type="submit">Login</button>

        <?php if(!empty($msg)) echo "<div class='error'>$msg</div>"; ?>
        <?php if(!empty($success)) echo "<div class='success'>$success</div>"; ?>

    </form>
</div>

<script>
function validateLogin() {
    let isValid = true;

    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;

    document.getElementById("emailError").innerHTML = "";
    document.getElementById("passwordError").innerHTML = "";

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        document.getElementById("emailError").innerHTML = "Enter a valid email";
        isValid = false;
    }

    if (password.length < 6) {
        document.getElementById("passwordError").innerHTML = "Password must be at least 6 characters";
        isValid = false;
    }

    return isValid;
}
</script>
</body>
</html>
 