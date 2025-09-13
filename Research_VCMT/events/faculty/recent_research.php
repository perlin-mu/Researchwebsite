<?php
include("../../config/db.php");
session_start();

// Check if the user is logged in as a faculty
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'faculty') {
    echo "Access denied.";
    exit();
}

$faculty_id = $_SESSION['user_id'];

// Fetch the 3 most recent research papers of the faculty
$query = "SELECT * FROM faculty_research WHERE faculty_id = '$faculty_id' ORDER BY created_at DESC LIMIT 3";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error fetching recent research: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Recent Submitted Research</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .header {
            position: sticky;
            top: 0;
            background-color: #ffffff;
            padding: 10px 40px;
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
            height: calc(100vh - 80px);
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
            padding-left: 0;
        }

        .sidebar ul li {
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            color: white;
            font-weight: bold;
            text-decoration: none;
        }

        .sidebar ul li a:hover {
            text-decoration: underline;
        }

        .main-content {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        h2, h3 {
            margin-bottom: 30px;
            color: #444;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: left;
            vertical-align: top;
        }

        table th {
            background-color: #1a252f;
            color: white;
            font-weight: bold;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table a {
            color: #1a252f;
            text-decoration: none;
            font-weight: bold;
        }

        table a:hover {
            text-decoration: underline;
        }

        p.no-data {
            font-size: 16px;
            color: #777;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <img src="../../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo" />
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
</div>

<!-- Dashboard Layout -->
<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Faculty Menu</h4>
        <ul>
            <li><a href="../../events/faculty/submit_paper.php">📤 Upload Research Work</a></li>
            <li><a href="../../events/faculty/categorize_research.php">🗂️ Categorize by Year/Type</a></li>
            <li><a href="../../events/faculty/recent_research.php">🕒 Recent Research</a></li>
            <li><a href="/RESEARCH_VCMT/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Recent Submitted Research</h2>

        <?php
        if (mysqli_num_rows($result) > 0) {
            echo "<table>
                    <tr>
                        <th>Title</th>
                        <th>Abstract</th>
                        <th>Year</th>
                        <th>Type</th>
                        <th>Download</th>
                    </tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                $title = htmlspecialchars($row['title']);
                $abstract = htmlspecialchars($row['abstract']);
                $year = htmlspecialchars($row['year']);
                $type = htmlspecialchars($row['type']);
                $file_path = '../uploads/' . htmlspecialchars($row['file_path']);
                
                echo "<tr>
                        <td>{$title}</td>
                        <td>{$abstract}</td>
                        <td>{$year}</td>
                        <td>{$type}</td>
                        <td><a href='{$file_path}' target='_blank' rel='noopener'>Download</a></td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p class='no-data'>No recent research papers found.</p>";
        }
        ?>
    </div>

</div>

</body>
</html>
