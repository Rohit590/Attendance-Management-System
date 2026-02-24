<?php
session_start();
include 'db_connect.php';
if (!isset($_SESSION['uid'])) { 
    header('Location: index.php'); 
    exit; 
}
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date   = $_POST['date'];
    $status = $_POST['status'];
    $uid    = $_SESSION['uid'];

    $stmt = $conn->prepare(
        'INSERT INTO attendance (user_id, attendance_date, status)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE status = VALUES(status)'
    );
    $stmt->bind_param('iss', $uid, $date, $status);

    if ($stmt->execute()) {
        $msg = 'Attendance saved successfully!';
    } else {
        $msg = 'Error saving attendance!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Attendance</title>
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
            font-weight: bold;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
        }

        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card h3 {
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
            color: #333;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .msg {
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }

        .msg.success {
            color: green;
        }

        .msg.error {
            color: red;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
        }

        .back-link a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Attendance System</h2>
    <div>
        Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> |
        <a href="dashboard.php">Dashboard</a> |
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h3>Mark Attendance</h3>

        <form method="post">
            <div class="form-group">
                <label>Select Date</label>
                <input type="date" name="date" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="Present">Present</option>
                    <option value="Absent">Absent</option>
                </select>
            </div>

            <button type="submit">Save Attendance</button>
        </form>

        <?php if (!empty($msg)): ?>
            <div class="msg <?php echo (strpos($msg, 'success') !== false || strpos($msg, 'saved') !== false) ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div class="back-link">
            <a href="dashboard.php">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>
