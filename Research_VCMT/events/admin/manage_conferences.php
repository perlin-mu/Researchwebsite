<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}

$admin_name = $_SESSION['name'];

$delete_msg = '';
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if (mysqli_query($conn, "DELETE FROM conferences WHERE id = $id")) {
        $delete_msg = "<p style='color:green;'>Conference deleted successfully!</p>";
    } else {
        $delete_msg = "<p style='color:red;'>Error deleting conference: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Conferences</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
        }
        .header {
            position: sticky;
            top: 0;
            z-index: 1000;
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
            position: sticky;
            top: 75px; /* height of the header */
            width: 260px;
            background-color: #1a252f;
            color: white;
            padding: 20px;
            height: calc(100vh - 75px);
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
            min-height: calc(100vh - 75px);
        }
        h2 {
            color: #333;
        }
        a.add-new {
            display: inline-block;
            margin-bottom: 20px;
            background-color: #1a252f;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
        a.add-new:hover {
            background-color: #2c3e50;
        }

        .table-wrapper {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #ccc;
            background-color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }
        thead th {
            position: sticky;
            top: 0;
            background-color: #333;
            color: white;
            z-index: 1;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
            vertical-align: top;
        }
        td a {
            color: #1a252f;
            text-decoration: none;
            font-weight: bold;
        }
        td a:hover {
            text-decoration: underline;
        }
        p {
            font-weight: bold;
        }
        td img {
    max-width: 100px;
    height: auto;
}

    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div>
        <img src="../../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo" />
    </div>
    <h2>Welcome, <?php echo htmlspecialchars($admin_name); ?>!</h2>
</div>

<!-- Layout -->
<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Admin Dashboard</h4>
        <hr />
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
        <h2>Manage Conferences</h2>

        <?php
        if ($delete_msg) {
            echo $delete_msg;
        }
        ?>

        <a href="add_conference.php" class="add-new">+ Add New Conference</a>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM conferences ORDER BY event_date ASC");
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $imagePath = !empty($row['image']) ? "../../uploads/conference_images/" . $row['image'] : '../../assests/Images/campus.jpg';

echo "<tr>
        <td><img src='{$imagePath}' alt='Conference Image' style='width: 100px; height: auto; border-radius: 4px;'></td>
        <td>" . htmlspecialchars($row['title']) . "</td>
        <td>" . htmlspecialchars($row['description']) . "</td>
        <td>" . htmlspecialchars($row['event_date']) . "</td>
        <td>" . htmlspecialchars($row['event_time']) . "</td>
        <td>" . htmlspecialchars($row['location']) . "</td>
        <td>
            <a href='edit_conference.php?id={$row['id']}'>Edit</a> | 
            <a href='?delete={$row['id']}' onclick=\"return confirm('Are you sure?')\">Delete</a>
        </td>
      </tr>";

                    }
                } else {
                    echo "<tr><td colspan='6'>No conferences found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
