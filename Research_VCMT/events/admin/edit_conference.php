<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}

$admin_name = $_SESSION['name'];

if (!isset($_GET['id'])) {
    echo "<p>Invalid request: Conference ID is missing.</p>";
    exit;
}

$conference_id = $_GET['id'];

// Fetch existing conference data
$result = mysqli_query($conn, "SELECT * FROM conferences WHERE id = $conference_id");
if (mysqli_num_rows($result) != 1) {
    echo "<p>Conference not found.</p>";
    exit;
}
$conference = mysqli_fetch_assoc($result);

// Fetch all convenors for dropdown
$convenors = mysqli_query($conn, "SELECT id, name FROM users WHERE role = 'convenor'");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $location = $_POST['location'];
    $max_submissions = $_POST['max_submissions'];
    $convenor_id = $_POST['convenor_id'];

    $imageName = $conference['image']; // Default: existing image

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../../uploads/conference_images/";
        $imageFileType = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $newImageName = "conf_" . time() . "." . $imageFileType;
        $targetFile = $targetDir . $newImageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imageName = $newImageName;
        } else {
            $message = "<p style='color:red;'>Image upload failed. Retaining existing image.</p>";
        }
    }

    $update = "UPDATE conferences 
               SET title = '$title', description = '$desc', event_date = '$date', 
                   event_time = '$time', location = '$location', image = '$imageName',
                   max_submissions = '$max_submissions', convenor_id = '$convenor_id'
               WHERE id = $conference_id";

    if (mysqli_query($conn, $update)) {
        $message = "<p style='color:green;'>Conference updated successfully!</p>
                    <a href='manage_conferences.php'>← Back to Manage Conferences</a>";
        // Refresh conference data after update
        $result = mysqli_query($conn, "SELECT * FROM conferences WHERE id = $conference_id");
        $conference = mysqli_fetch_assoc($result);
    } else {
        $message = "<p style='color:red;'>Error updating conference: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Conference</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; }
        .header {
            position: sticky; top: 0; background-color: white; z-index: 1000;
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 50px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }
        .header img { height: 40px; }
        .header h2 { color: black; }
        .dashboard-container { display: flex; }
        .sidebar {
            position: sticky; top: 75px; width: 260px; background-color: #1a252f;
            color: white; padding: 20px; height: calc(100vh - 75px); overflow-y: auto;
        }
        .sidebar h4 { font-size: 22px; margin-bottom: 10px; }
        .sidebar ul { list-style-type: none; padding: 20px 0; }
        .sidebar ul li { margin-bottom: 15px; }
        .sidebar ul li a { text-decoration: none; color: white; font-weight: bold; }
        .sidebar ul li a:hover { text-decoration: underline; }
        .main-content {
            flex: 1; padding: 40px; background-color: #f2f2f2;
            height: calc(100vh - 75px); overflow-y: auto;
        }
        h2 { color: #333; margin-bottom: 20px; }
        form {
            background-color: white; padding: 20px; border-radius: 8px;
            max-width: 600px; box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label { font-weight: bold; }
        input[type="text"], input[type="number"], input[type="date"], input[type="time"], textarea, select, input[type="file"] {
            width: 100%; padding: 8px; margin-top: 4px; margin-bottom: 16px;
            border: 1px solid #ccc; border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #1a252f; color: white; border: none;
            padding: 10px 20px; cursor: pointer; border-radius: 4px;
        }
        input[type="submit"]:hover { background-color: #2c3e50; }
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
        <h2>Edit Conference</h2>

        <?php if (isset($message)) echo "<div class='message'>$message</div>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Title:</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($conference['title']); ?>" required>

            <label>Description:</label>
            <textarea name="description" rows="5" required><?php echo htmlspecialchars($conference['description']); ?></textarea>

            <label>Date:</label>
            <input type="date" name="date" value="<?php echo $conference['event_date']; ?>" required>

            <label>Time:</label>
            <input type="time" name="time" value="<?php echo $conference['event_time']; ?>" required>

            <label>Location:</label>
            <input type="text" name="location" value="<?php echo htmlspecialchars($conference['location']); ?>" required>

            <label>Max Submissions:</label>
            <input type="number" name="max_submissions" min="1" value="<?php echo htmlspecialchars($conference['max_submissions']); ?>" required>

            <label>Select Convenor:</label>
            <select name="convenor_id" required>
                <option value="">-- Select Convenor --</option>
                <?php while ($row = mysqli_fetch_assoc($convenors)): ?>
                    <option value="<?php echo $row['id']; ?>"
                        <?php if ($row['id'] == $conference['convenor_id']) echo "selected"; ?>>
                        <?php echo htmlspecialchars($row['name']); ?> (ID: <?php echo $row['id']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Current Image:</label><br/>
            <?php if (!empty($conference['image'])): ?>
                <img src="../../uploads/conference_images/<?php echo htmlspecialchars($conference['image']); ?>" style="max-width:200px; margin-bottom:10px;"><br>
            <?php else: ?>
                <p>No image uploaded.</p>
            <?php endif; ?>

            <label>Upload New Image:</label>
            <input type="file" name="image"><br>

            <input type="submit" value="Update Conference">
        </form>
    </div>
</div>

</body>
</html>
