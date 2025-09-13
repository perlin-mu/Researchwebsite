<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
$participant_name = $_SESSION['name'];
include("../config/db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        /* Header */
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

        /* Layout */
        .dashboard-container {
            display: flex;
        }

        /* Sidebar */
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

        /* Main Content */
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
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div>
        <img src="../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo">
    </div>
    <h2>Welcome, <?php echo htmlspecialchars($participant_name); ?>!</h2>
</div>
<hr/>

<!-- Dashboard Layout -->
<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="admin.php"><h4>Admin Dashboard</h4></a>
        <hr/>
        <ul>
            <li><a href="../events/admin/view_users.php">👥 View All Users</a></li>
            <li><a href="../events/admin/manage_conferences.php">📅 Manage Conferences</a></li>
            <li><a href="../events/admin/view_submissions.php">📄 View All Submissions</a></li>
            <li><a href="../events/admin/final_submitted_paper.php">📄 View Accepted Submissions</a></li>
            <li><a href="../events/admin/assign_roles.php">🔧 Assign Roles</a></li>
            <li><a href="../events/admin/user_contactdetails.php">🔧 User Contact Details</a></li>
            <li><a href="/RESEARCH_VCMT/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Welcome, <?php echo htmlspecialchars($participant_name); ?>!</h2>
        <p>Select an option from the sidebar to manage the system.</p>
    </div>

</div>



</body>
</html>
