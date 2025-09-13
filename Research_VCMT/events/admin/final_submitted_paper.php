<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}

$admin_name = $_SESSION['name'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View All Users</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
        }

        /* Sticky Header */
        .header {
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 50px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            position: sticky;
            top: 0;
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
        }

        /* Sticky Sidebar */
        .sidebar {
            width: 260px;
            background-color: #1a252f;
            color: white;
            padding: 20px;
            height: 100vh;
            position: sticky;
            top: 75px;
            overflow-y: auto;
        }

        .sidebar h4 {
            font-size: 22px;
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
            background-color: #f2f2f2;
            min-height: 100vh;
        }

        h2, h3 {
            color: #333;
        }

        button {
            margin: 5px;
            padding: 8px;
            background-color: #1a252f;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2c3e50;
        }

        /* Table Container for Scroll */
        .table-container {
            max-height: 400px;
            overflow-y: auto;
            margin-top: 15px;
            border: 1px solid #ccc;
            background-color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }

        th {
            background-color: #333;
            color: white;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        td a {
            color: red;
            text-decoration: none;
        }

        td a:hover {
            text-decoration: underline;
        }

        .role-tab {
            margin-top: 20px;
        }

        p {
            font-weight: bold;
        }
        .status-accepted {
    background-color: #28a745;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: bold;
}

    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div>
        <img src="../../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo">
    </div>
    <h2>Welcome, <?php echo htmlspecialchars($admin_name); ?>!</h2>
</div>

<!-- Layout -->
<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="../../dashboard/admin.php"><h4>Admin Dashboard</h4></a>
        <hr/>
        <ul>
            <li><a href="view_users.php">👥 View All Users</a></li>
            <li><a href="manage_conferences.php">📅 Manage Conferences</a></li>
            <li><a href="view_submissions.php">📄 View All Submissions</a></li>
            <li><a href="final_submitted_paper.php">📄 View Accepted Submissions</a></li>
            <li><a href="assign_roles.php">🔧 Assign Roles</a></li>
            <li><a href="user_contactdetails.php">🔧 User Contact Details</a></li>
            <li><a href="/RESEARCH_VCMT/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
   <div class="main-content">
    <h2>Final Submitted Papers (Accepted)</h2>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Participant Name</th>
                    <th>Email</th>
                    <th>Conference</th>
                    <th>Title</th>
                    <th>Final Paper</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT s.*, u.name AS participant_name , u.email AS participant_email, c.title AS conference_name 
          FROM submissions s
          JOIN users u ON s.participant_id = u.id
          JOIN conferences c ON s.conference_id = c.id
          WHERE s.status = 'Accepted' AND s.enhanced_file_path IS NOT NULL AND s.enhanced_file_path <> ''";


                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['participant_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['participant_email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['conference_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                        echo "<td><a href='../../uploads/" . htmlspecialchars($row['enhanced_file_path']) . "' target='_blank'>Download</a></td>";
                        echo "<td><span class='status-accepted'>Accepted</span></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No final submissions available yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</div>

</script>

</body>
</html>
