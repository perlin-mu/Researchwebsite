<?php
session_start();

include("../../config/db.php");

// Optional: Allow only admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<p style='color:red;'>Access denied. Only admin can assign roles.</p>";
    include("../../includes/footer.php");
    exit();
}

$admin_name = $_SESSION['name'];

$message = "";

// Handle new user addition
if (isset($_POST['add_user'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $domain = trim($_POST['domain']);

    // Validate role allowed for new user creation
    $allowed_roles = ['reviewer', 'convenor', 'admin'];
    if (!in_array($role, $allowed_roles)) {
        $message = "<p style='color:red;'>Invalid role selected for new user.</p>";
    } elseif (empty($name) || empty($email) || empty($password) || empty($domain)) {
        $message = "<p style='color:red;'>Please fill in all fields for new user.</p>";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $message = "<p style='color:red;'>Email already registered.</p>";
        } else {
            $stmt->close();
            // Insert new user with hashed password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, domain) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $email, $hashed_password, $role, $domain);

            if ($stmt->execute()) {
                $message = "<p style='color:green;'>New user added successfully.</p>";
            } else {
                $message = "<p style='color:red;'>Error adding user: " . htmlspecialchars($stmt->error) . "</p>";
            }
            $stmt->close();
        }
    }
}

// Handle role assignment update
if (isset($_POST['assign_role'])) {
    $user_id = $_POST['user_id'];
    $role = $_POST['role'];

    // Update the user's role in the database (use prepared statement for security)
    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->bind_param("si", $role, $user_id);

    if ($stmt->execute()) {
        $message = "<p style='color:green;'>Role updated successfully.</p>";
    } else {
        $message = "<p style='color:red;'>Error: " . htmlspecialchars($stmt->error) . "</p>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Assign Roles</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
        }

        /* Sticky Header */
        .header {
            position: sticky;
            top: 0;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 50px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            z-index: 1000;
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
            height: calc(100vh - 75px); /* full height minus header */
        }

        /* Sticky Sidebar */
        .sidebar {
            position: sticky;
            top: 75px; /* height of header */
            width: 260px;
            background-color: #1a252f;
            color: white;
            padding: 20px;
            height: calc(100vh - 75px);
            overflow-y: auto;
            flex-shrink: 0;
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

        /* Main content */
        .main-content {
            flex: 1;
            padding: 40px;
            background-color: #f2f2f2;
            min-height: calc(100vh - 75px);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        h2, h3 {
            color: #333;
            margin-bottom: 20px;
        }

        /* Horizontal form layout */
        form {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        form label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        form select, form input[type="text"], form input[type="email"], form input[type="password"], form input[type="submit"] {
            padding: 8px;
            width: 250px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        form input[type="submit"] {
            cursor: pointer;
            background-color: #1a252f;
            color: white;
            border: none;
            font-weight: bold;
            margin-top: 24px; /* aligns with inputs */
            width: auto;
            min-width: 120px;
            transition: background-color 0.3s ease;
        }

        form input[type="submit"]:hover {
            background-color: #162029;
        }

        /* Table styles */
        .table-wrapper {
            overflow-y: auto;
            flex: 1; /* fill available space */
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px; /* minimum width to avoid cramping */
        }

        thead tr {
            position: sticky;
            top: 0;
            background-color: #333;
            color: white;
            z-index: 10;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
            vertical-align: middle;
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

        <?php if ($message) echo $message; ?>

        <h2>Add New User (Reviewer, Convenor, Admin)</h2>
        <form method="post" autocomplete="off">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required />
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required />
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required />
            </div>

            <div class="form-group">
                <label for="role">Role:</label>
                <select id="role" name="role" required>
                    <option value="">-- Select Role --</option>
                    <option value="reviewer">Reviewer</option>
                    <option value="convenor">Convenor</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label for="domain">Domain:</label>
                <input type="text" id="domain" name="domain" required placeholder="e.g. Computer Science" />
            </div>

            <input type="submit" name="add_user" value="Add User" />
        </form>

        <h2>Assign Roles</h2>
        <form method="post">
            <div class="form-group">
                <label for="user_id">Select User:</label>
                <select name="user_id" id="user_id" required>
                    <option value="">-- Select User --</option>
                    <?php
                    $query = "SELECT id, name, role FROM users ORDER BY name";
                    $result = mysqli_query($conn, $query);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='" . htmlspecialchars($row['id']) . "'>" . htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['role']) . ")</option>";
                        }
                    } else {
                        echo "<option value=''>No users found</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="role">Assign Role:</label>
                <select name="role" id="role" required>
                    <option value="reviewer">Reviewer</option>
                    <option value="faculty">Faculty</option>
                    <option value="participant">Participant</option>
                    <option value="convenor">Convenor</option>
                </select>
            </div>

            <input type="submit" name="assign_role" value="Assign Role">
        </form>

        <h3>Current Users and Roles</h3>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Domain</th></tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY name");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row['id']) . "</td>
                                <td>" . htmlspecialchars($row['name']) . "</td>
                                <td>" . htmlspecialchars($row['email']) . "</td>
                                <td>" . htmlspecialchars($row['role']) . "</td>
                                <td>" . htmlspecialchars($row['domain'] ?? '') . "</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>
