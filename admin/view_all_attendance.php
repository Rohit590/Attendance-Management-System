<?php
require 'admin_auth.php';
require '../db_connect.php';

$sql = "SELECT u.name, u.role, a.attendance_date, a.status, a.id 
        FROM attendance a
        JOIN users u ON a.user_id = u.id
        ORDER BY a.attendance_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Users Attendance</title>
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
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .page-title {
            margin-bottom: 20px;
        }

        .page-title h2 {
            margin: 0;
            color: #333;
        }

        .table-wrapper {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        thead {
            background: #007bff;
            color: #fff;
        }

        th, td {
            padding: 12px 14px;
            text-align: left;
            font-size: 14px;
        }

        th {
            text-transform: uppercase;
            font-size: 13px;
        }

        tr:nth-child(even) {
            background: #f8f9fa;
        }

        tr:hover {
            background: #eef4ff;
        }

        .status-present {
            color: #28a745;
            font-weight: bold;
        }

        .status-absent {
            color: #dc3545;
            font-weight: bold;
        }

        .edit-btn {
            text-decoration: none;
            background: #007bff;
            color: #fff;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
        }

        .edit-btn:hover {
            background: #0056b3;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            padding: 15px;
            color: #777;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php">← Dashboard</a>
</div>

<div class="container">

    <div class="page-title">
        <h2>All Users Attendance</h2>
        <p>View and manage attendance records of interns, employees, and managers.</p>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= ucfirst($row['role']) ?></td>
                    <td><?= $row['attendance_date'] ?></td>
                    <td>
                        <?php if($row['status'] === 'Present'): ?>
                            <span class="status-present">Present</span>
                        <?php else: ?>
                            <span class="status-absent">Absent</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="edit-btn" href="edit_attendance.php?id=<?= $row['id'] ?>">Edit</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<footer>
    © <?= date('Y') ?> Attendance Management System | Admin Panel
</footer>

</body>
</html>
