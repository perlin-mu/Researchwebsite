<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'reviewer') {
    header("Location: ../login.php");
    exit();
}

$reviewer_name = $_SESSION['name'];
$reviewer_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reviewer Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: Arial, sans-serif;
        }

        .header {
            position: sticky;
            top: 0;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .header img {
            height: 40px;
        }

        .header h2 {
            color: black;
        }

        .dashboard-container {
            display: flex;
            height: calc(100vh - 75px); /* Header height assumed to be 75px */
        }

        .sidebar {
            width: 300px;
            background-color: #1a252f;
            color: white;
            padding: 20px;
            position: sticky;
            top: 75px;
            height: calc(100vh - 75px);
            overflow-y: auto;
        }

        .sidebar h4 {
            margin-bottom: 15px;
            font-size: 22px;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        .sidebar ul li {
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .sidebar ul li a:hover {
            text-decoration: underline;
        }

        .main-content {
            flex: 1;
            padding: 30px;
            background-color: #f4f4f4;
            overflow-y: auto;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        ul li {
            margin: 10px 0;
        }

        a {
            color: #1a252f;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div>
        <img src="../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo">
    </div>
    <h2>Welcome, <?php echo htmlspecialchars($reviewer_name); ?>!</h2>
</div>

<!-- Layout -->
<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Reviewer Dashboard</h4>
        <hr style="border-color: white;">
        <ul>
            <li><a href="../events/reviewers/assigned_papers.php">📄 Assigned Papers</a></li>
            <li><a href="/RESEARCH_VCMT/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Welcome to Your Reviewer Dashboard</h2>
        <p>Use the sidebar to manage your assigned research papers and submit your reviews and decisions.</p>
    </div>

</div>

</body>
</html>
