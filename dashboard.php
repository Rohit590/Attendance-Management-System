<?php
session_start();
if (!isset($_SESSION['uid'])) { 
    header('Location: index.php'); 
    exit; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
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
            margin-left: 15px;
            font-weight: bold;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .welcome-box {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .welcome-box h3 {
            margin: 0 0 10px 0;
            color: #333;
        }

        .welcome-box p {
            margin: 0;
            color: #555;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        }

        .card h4 {
            margin-bottom: 15px;
            color: #007bff;
        }

        .card a {
            display: inline-block;
            padding: 10px 18px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .card a:hover {
            background: #0056b3;
        }

        footer {
            text-align: center;
            padding: 15px;
            color: #777;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Attendance System</h2>
    <div>
        Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> |
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="welcome-box">
        <h3>Hello, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h3>
        <p>Use the options below to manage and view your attendance.</p>
    </div>

    <div class="cards">
        <div class="card">
            <h4>Mark Attendance</h4>
            <p>Mark your attendance for today or any selected date.</p>
            <a href="mark_attendance.php">Go</a>
        </div>

        <div class="card">
            <h4>View Attendance</h4>
            <p>Check your past attendance records.</p>
            <a href="view_attendance.php">Go</a>
        </div>
    </div>

</div>

<footer>
    &copy; <?php echo date("Y"); ?> Attendance System | Built with PHP & MySQL
</footer>

</body>
</html>
