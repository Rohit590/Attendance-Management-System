<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            width: 420px;
            margin: 50px auto;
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

        input, textarea, select {
            width: 100%;
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        textarea {
            resize: none;
            height: 70px;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 4px;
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

<div class="container">
    Already have account ?
    <a href="index.php">Click here</a>
    <h2>Registration Form</h2>

    <form id="regForm" method="post" onsubmit="return validateForm()">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" id="fullname">
            <div class="error" id="nameError"></div>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" id="email">
            <div class="error" id="emailError"></div>
        </div>

        <div class="form-group">
            <label>Role</label>
            <select id="role" name="role">
                <option value="">Select Role</option>
                <option>Admin</option>
                <option>Manager</option>
                <option>Employee</option>
                <option>Intern</option>
            </select>
            <div class="error" id="roleError"></div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="pass" id="password">
            <div class="error" id="passwordError"></div>
        </div>

        <button type="submit">Register</button>

    </form>
</div>

<script>
    function validateForm() {
        let isValid = true;


        let name = document.getElementById("fullname").value.trim();
        let email = document.getElementById("email").value.trim();
        let role = document.getElementById("role").value;
        let password = document.getElementById("password").value;

        
        document.getElementById("nameError").innerHTML = "";
        document.getElementById("emailError").innerHTML = "";
        document.getElementById("roleError").innerHTML = "";
        document.getElementById("passwordError").innerHTML = "";

        
        if (name === "") {
            document.getElementById("nameError").innerHTML = "Full name is required";
            isValid = false;
        }

        
        let emailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
        if (!emailPattern.test(email)) {
            document.getElementById("emailError").innerHTML ="Only Gmail addresses are allowed";
            isValid = false;
        }


        if (role === "") {
            document.getElementById("roleError").innerHTML = "Please select a role";
            isValid = false;
        }

        
        if (password.length < 6) {
            document.getElementById("passwordError").innerHTML = "Password must be at least 6 characters";
            isValid = false;
        }

        return isValid;
    }
</script>

<?php
include 'db_connect.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(Name, Email, Password, Role)VALUES('$name', '$email', '$password', '$role')";
    $output = mysqli_query($conn, $sql);

    if($output){
        echo "Recorded successfully!";
    }
    else{
        echo "Something went wrong, not record added";
    }

}

?>

</body>
</html>
