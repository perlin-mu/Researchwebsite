<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}

$admin_name = $_SESSION['name'];

// Fetch all users for convenor dropdown
$usersQuery = "SELECT id, name FROM users WHERE role = 'convenor' ORDER BY name ASC";
$usersResult = mysqli_query($conn, $usersQuery);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $location = $_POST['location'];
    $convenor_id = $_POST['convenor']; // New convenor id
    $max_submissions = $_POST['max_submissions'];

    // Handle Image Upload
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $image_folder = "../../uploads/conference_images/";

    if (!is_dir($image_folder)) {
        mkdir($image_folder, 0777, true);
    }

    $target_path = $image_folder . basename($image_name);

    if (move_uploaded_file($image_tmp, $target_path)) {
        // Insert with convenor_id
        $sql = "INSERT INTO conferences (title, description, event_date, event_time, location, image, convenor_id,max_submissions)
                VALUES ('$title', '$desc', '$date', '$time', '$location', '$image_name', '$convenor_id','$max_submissions')";

        if (mysqli_query($conn, $sql)) {
            $message = "<p style='color:green;'>Conference added successfully!</p>
                        <a href='manage_conferences.php'>← Back to Manage Conferences</a>";
        } else {
            $message = "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
        }
    } else {
        $message = "<p style='color:red;'>Failed to upload image.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Conference</title>
    <style>
        /* Your existing styles here */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; }

        .header {
            position: sticky;
            top: 0;
            background-color: white;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 50px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .header img { height: 40px; }
        .header h2 { color: black; }

        .dashboard-container { display: flex; }

        .sidebar {
            position: sticky;
            top: 75px;
            width: 260px;
            background-color: #1a252f;
            color: white;
            padding: 20px;
            height: calc(100vh - 75px);
            overflow-y: auto;
        }

        .sidebar h4 { font-size: 22px; margin-bottom: 10px; }
        .sidebar ul { list-style-type: none; padding: 20px 0; }
        .sidebar ul li { margin-bottom: 15px; }
        .sidebar ul li a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }
        .sidebar ul li a:hover { text-decoration: underline; }

        .main-content {
            flex: 1;
            padding: 40px;
            background-color: #f2f2f2;
            height: calc(100vh - 75px);
            overflow-y: auto;
        }

        h2 { color: #333; margin-bottom: 20px; }

        form {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 600px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        label { font-weight: bold; }

        input[type="text"],
        input[type="date"],
        input[type="time"],
        textarea,
        select,
        input[type="file"] {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="submit"] {
            background-color: #1a252f;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
        }

        input[type="submit"]:hover {
            background-color: #2c3e50;
        }

        .message { margin-bottom: 20px; }
        a { color: #1a252f; }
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
        <h4>Admin Dashboard</h4>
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
        <h2>Add New Conference</h2>

        <?php if (isset($message)) echo "<div class='message'>$message</div>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Title:</label>
            <input type="text" name="title" required>

            <label>Description:</label>
            <textarea name="description" rows="5" required></textarea>

            <label>Date:</label>
            <input type="date" name="date" required>

            <label>Time:</label>
            <input type="time" name="time" required>

            <label>Location:</label>
            <input type="text" name="location" required>

            <label>Convenor Name:</label>
            <select name="convenor" required>
                <option value="">-- Select Convenor --</option>
                <?php
                if ($usersResult && mysqli_num_rows($usersResult) > 0) {
                    while ($user = mysqli_fetch_assoc($usersResult)) {
                        echo '<option value="' . htmlspecialchars($user['id']) . '">' . htmlspecialchars($user['name']) . '</option>';
                    }
                } else {
                    echo '<option value="">No users found</option>';
                }
                ?>
            </select>

            <label>Max Submissions:</label>
            <input type="number" name="max_submissions" min="1" required> <br/>

            <br/>
            <label>Image:</label>
            <input type="file" name="image" accept="image/*" required>

            <input type="submit" value="Add Conference">
        </form>
    </div>
</div>

</body>
</html>
