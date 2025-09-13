<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}

$admin_name = $_SESSION['name'];

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $check = mysqli_query($conn, "SELECT role FROM users WHERE id = $delete_id");
    $user = mysqli_fetch_assoc($check);

    if ($user && $user['role'] === 'admin') {
        $delete_msg = "<p style='color:red;'>Cannot delete an admin user.</p>";
    } else {
        $delete_query = "DELETE FROM users WHERE id = $delete_id";
        if (mysqli_query($conn, $delete_query)) {
            $delete_msg = "<p style='color:green;'>User deleted successfully.</p>";
        } else {
            $delete_msg = "<p style='color:red;'>Error deleting user: " . mysqli_error($conn) . "</p>";
        }
    }
}

$roles_query = "SELECT DISTINCT role FROM users";
$roles_result = mysqli_query($conn, $roles_query);
$roles = [];
while ($row = mysqli_fetch_assoc($roles_result)) {
    $roles[] = $row['role'];
}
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
        <h2>All Registered Users (Grouped by Role)</h2>

        <?php if (isset($delete_msg)) echo $delete_msg; ?>

        <!-- Role Tabs -->
        <div>
            <?php foreach ($roles as $role): ?>
                <button onclick="showTab('<?php echo $role; ?>')">
                    <?php echo ucfirst($role); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Role-Based User Tables -->
        <?php foreach ($roles as $role): ?>
            <div id="<?php echo $role; ?>" class="role-tab" style="display: none;">
                <h3><?php echo ucfirst($role); ?>s</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $query = "SELECT * FROM users WHERE role = '$role'";
                        $result = mysqli_query($conn, $query);
                        if (mysqli_num_rows($result) > 0) {
                            while ($user = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                        <td>{$user['id']}</td>
                                        <td>{$user['name']}</td>
                                        <td>{$user['email']}</td>
                                        <td>
                                            <a href='view_users.php?delete_id={$user['id']}'
                                               onclick=\"return confirm('Are you sure you want to delete this user?');\">
                                               Delete
                                            </a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No users found.</td></tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    function showTab(roleId) {
        var tabs = document.getElementsByClassName("role-tab");
        for (var i = 0; i < tabs.length; i++) {
            tabs[i].style.display = "none";
        }
        document.getElementById(roleId).style.display = "block";
    }

    document.addEventListener("DOMContentLoaded", function () {
        var firstRole = "<?php echo $roles[0]; ?>";
        showTab(firstRole);
    });
</script>

</body>
</html>
