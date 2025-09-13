<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'participant') {
    header("Location: ../../login.php");
    exit();
}

include("../../config/db.php");

$participant_name = $_SESSION['name'];
$participant_id = $_SESSION['user_id']; // Set this at login
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit the Final Paper once Reviewer is accepted</title>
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

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        table th, table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background-color:rgb(23, 41, 76);
            color: white;
            font-weight: bold;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Table styling */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}

.main-content table {
    font-size: 0.75rem; /* smaller font size for table */
}

table th, table td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: left;
}
/* Make reviewer_comments column smaller */
.main-content table th:nth-child(3),
.main-content table td:nth-child(3) {
    max-width: 270px;   /* Adjust width as needed */
    white-space: normal; /* Allow wrapping */
    word-wrap: break-word;
    overflow: hidden;
    text-overflow: ellipsis;
}

.status-accepted {
    background-color: #28a745; /* green */
    color: white;
    font-weight: bold;
    text-align: center;
    border-radius: 4px;
   
}

.status-rejected {
    background-color: #dc3545; /* red */
    color: white;
    font-weight: bold;
    text-align: center;
    border-radius: 4px;
    
}

.status-submitted {
    background-color: #343a40; /* black/dark */
    color: white;
    font-weight: bold;
    text-align: center;
    border-radius: 4px;
    padding: 4px 8px;
}

.status-SuggestedEnhancement{
    background-color: #fff3cd; /* yellow background */
    color: #721c24; /* dark red text */
    font-weight: bold;
    text-align: center;
    border-radius: 4px;
    padding: 4px 8px;
}


    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div>
        <img src="../../assests/Images/vcmt_logo.jpeg" alt="Header Image">
    </div>
    <h2>Welcome, <?php echo htmlspecialchars($participant_name); ?>!</h2>
</div>
<hr/>

<!-- Dashboard Content -->
<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
       <a href="../../dashboard/participant.php"><h4>User Dashboard</h4></a>
        <hr/>
        <ul>
            <li><a href="../../dashboard/participant.php">📋 View Available Conferences</a></li>
            <li><a href="view_comments.php">📋 View Review Comments</a></li>
            <li><a href="submit_finalpaper.php">📝 Submit Final Paper</a></li>
            <li><a href="make_payment.php">💳 Make Payment</a></li>
            <li><a href="/RESEARCH_VCMT/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Make Payment</h2>

       
    </div>

</div>

<?php include("../../includes/footer.php"); ?>

</body>
</html>
