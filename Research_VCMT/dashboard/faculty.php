<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    header("Location: ../login.php");
    exit();
}

$faculty_name = $_SESSION['name'];
include("../config/db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculty Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }

        .header {
            position: sticky;
            top: 0;
            background-color: #ffffff;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .header img {
            height: 40px;
        }

        .header h2 {
            font-size: 24px;
            color: #333;
        }

        .dashboard-container {
            display: flex;
            height: calc(100vh - 80px); /* Adjusted for header height */
        }

        .sidebar {
            width: 300px;
            background-color: #1a252f;
            color: #fff;
            padding: 20px;
            position: sticky;
            top: 80px;
            height: calc(100vh - 80px);
            overflow-y: auto;
        }

        .sidebar h4 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        .sidebar ul li a:hover {
            text-decoration: underline;
        }

        .main-content {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        .content-box {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .content-box h2 {
            margin-bottom: 25px;
            color: #444;
        }

        .content-box ul {
            list-style-type: square;
            padding-left: 20px;
        }

        .content-box ul li {
            margin-bottom: 12px;
            font-size: 16px;
        }

        .content-box ul li a {
            color: #2c3e50;
            font-weight: bold;
            text-decoration: none;
        }

        .content-box ul li a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <img src="../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo">
    <h2>Welcome, <?php echo htmlspecialchars($faculty_name); ?>!</h2>
</div>

<!-- Dashboard Layout -->
<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Faculty Panel</h4>
        <ul>
            <li><a href="../events/faculty/submit_paper.php">📤 Upload Research Work</a></li>
            <li><a href="../events/faculty/categorize_research.php">🗂️ Categorize by Year/Type</a></li>
            <li><a href="../events/faculty/recent_research.php">🕒 Recent Submitted Research</a></li>
            <li><a href="/RESEARCH_VCMT/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="content-box">
            <h2>Faculty Dashboard</h2>
           
        </div>
    </div>

</div>

</body>
</html>
