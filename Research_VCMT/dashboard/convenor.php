<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'convenor') {
    header("Location: ../../login.php");
    exit();
}

include("../config/db.php");

$convenor_name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Convenor Dashboard</title>
    <style>
        /* Reuse your Participant page styling here */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .header {
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 50px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .header img {
            height: 40px;
        }

        .header h2 {
            color: black;
        }

        .dashboard-container {
            display: flex;
        }

        .sidebar {
            width: 260px;
            background-color: #1a252f;
            color: white;
            padding: 20px;
            height: calc(100vh - 75px);
        }

        .sidebar h4 {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 20px 0;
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
            background: white;
            min-height: calc(100vh - 75px);
        }

        .main-content h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .main-content ul {
            list-style: none;
            font-size: 1.2rem;
        }

        .main-content ul li {
            margin-bottom: 15px;
        }

        .main-content ul li a {
            color: #1a252f;
            font-weight: bold;
            text-decoration: none;
        }

        .main-content ul li a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="header">
    <div>
        <img src="../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo" />
    </div>
    <h2>Welcome, <?php echo htmlspecialchars($convenor_name); ?>!</h2>
</div>

<div class="dashboard-container">

    <div class="sidebar">
        <h4>Convenor Dashboard</h4>
        <hr/>
        <ul>
            <li><a href="../events/convenor/convenor_conferences.php">Convenor Conferneces</a></li>
            <li><a href="../events/convenor/conference_submissions.php">Conference Submissions</a></li>
            <li><a href="../events/convenor/participated_users.php">Participated Users</a></li>
            <li><a href="#">View Reviewers (with expertise) Later</a></li>
            <li><a href="../events/convenor/view_final_submitted_users.php">View Final-Submitted Papers</a></li>
            <li><a href="/RESEARCH_VCMT/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Convenor Dashboard</h2>
        
    </div>

</div>

</body>
</html>
