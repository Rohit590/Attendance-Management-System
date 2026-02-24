<?php
require 'admin_auth.php';
require '../db_connect.php';

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $status = $_POST['status'];

    $sql = "UPDATE attendance SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    header("Location: view_all_attendance.php");
    exit;
}

$result = $conn->query("SELECT a.*, u.name, u.role 
                        FROM attendance a 
                        JOIN users u ON a.user_id = u.id 
                        WHERE a.id = $id");
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Attendance</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: #007bff;
            color: #fff;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            margin: 0;
            font-size: 20px;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            background: #6c757d;
            padding: 8px 14px;
            border-radius: 5px;
            font-size: 14px;
        }

        .navbar a:hover {
            background: #5a6268;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .page-title {
            margin-bottom: 20px;
            text-align: center;
        }

        .page-title h3 {
            margin-bottom: 5px;
            color: #333;
        }

        .info {
            font-size: 14px;
            color: #555;
            margin-bottom: 20px;
            text-align: center;
        }

        .info span {
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
        }

        .btn-update {
            background: #007bff;
            color: #fff;
        }

        .btn-update:hover {
            background: #0056b3;
        }

        .btn-cancel {
            background: #6c757d;
            color: #fff;
            text-decoration: none;
            text-align: center;
            line-height: 40px;
        }

        .btn-cancel:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Admin Panel</h2>
    <a href="view_all_attendance.php">← Back</a>
</div>

<div class="container">

    <div class="page-title">
        <h3>Edit Attendance</h3>
    </div>

    <div class="info">
        <p>User: <span><?= htmlspecialchars($data['name']) ?></span></p>
        <p>Role: <span><?= ucfirst($data['role']) ?></span></p>
        <p>Date: <span><?= $data['attendance_date'] ?></span></p>
    </div>

    <form method="POST">

        <div class="form-group">
            <label>Attendance Status</label>
            <select name="status" required>
                <option value="Present" <?= $data['status']=='Present'?'selected':'' ?>>Present</option>
                <option value="Absent" <?= $data['status']=='Absent'?'selected':'' ?>>Absent</option>
            </select>
        </div>

        <div class="buttons">
            <button type="submit" name="update" class="btn btn-update">Update</button>
            <a href="view_all_attendance.php" class="btn btn-cancel">Cancel</a>
        </div>

    </form>

</div>

</body>
</html>
