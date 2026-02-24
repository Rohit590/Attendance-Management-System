<?php
session_start();
include 'db_connect.php';
if (!isset($_SESSION['uid'])) { 
    header('Location: index.php'); 
    exit; 
}
$uid = $_SESSION['uid'];

$stmt = $conn->prepare(
    'SELECT attendance_date, status 
     FROM attendance 
     WHERE user_id = ? 
     ORDER BY attendance_date DESC'
);
$stmt->bind_param('i', $uid);
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Attendance</title>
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
            margin-left: 12px;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card h3 {
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #007bff;
            color: #fff;
        }

        th, td {
            padding: 12px 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background: #f8faff;
        }

        td:hover {
            background: #f4f6f9;
        }

        .status-present {
            color: green;
            font-weight: bold;
        }

        .status-absent {
            color: red;
            font-weight: bold;
        }

        .back-link {
            margin-top: 18px;
            text-align: center;
        }

        .back-link a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .empty-msg {
            text-align: center;
            color: #777;
            font-size: 15px;
            padding: 20px 0;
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
        <h3>Your Attendance</h3>

        <?php if ($res->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['attendance_date']); ?></td>
                        <td class="<?php echo ($r['status'] === 'Present') ? 'status-present' : 'status-absent'; ?>">
                            <?php echo htmlspecialchars($r['status']); ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-msg">No attendance records found.</div>
        <?php endif; ?>

        <div class="back-link">
            <a href="dashboard.php">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>
