<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'faculty') {
    echo "Access denied.";
    exit();
}

$faculty_name = $_SESSION['name'];
$faculty_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $abstract = mysqli_real_escape_string($conn, $_POST['abstract']);
    $year = $_POST['year'];
    $type = $_POST['type'];

    $file_name = $_FILES['file']['name'];
    $target_dir = "../../uploads/";
    $target_file = $target_dir . basename($file_name);

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
        $sql = "INSERT INTO faculty_research (faculty_id, title, abstract, file_path, year, type)
                VALUES ('$faculty_id', '$title', '$abstract', '$file_name', '$year', '$type')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>
                alert('Research work uploaded successfully!');
                window.location.href = '../../dashboard/faculty.php';
            </script>";
        } else {
            echo "Database Error: " . mysqli_error($conn);
        }
    } else {
        echo "File upload failed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Research</title>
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
            padding: 20px 40px;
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

        .form-box {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: auto;
        }

        .form-box h3 {
            margin-bottom: 25px;
            color: #444;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="file"] {
            margin-bottom: 20px;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <img src="../../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo">
    <h2>Welcome, <?php echo htmlspecialchars($faculty_name); ?>!</h2>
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
        <div class="form-box">
            <h3>Upload Research Work</h3>
            <form method="POST" action="submit_paper.php" enctype="multipart/form-data">
                <label>Title:</label>
                <input type="text" name="title" required>

                <label>Abstract:</label>
                <textarea name="abstract" rows="5" required></textarea>

                <label>Upload File:</label>
                <input type="file" name="file" required>

                <label>Year:</label>
                <input type="number" name="year" min="2000" max="<?= date('Y'); ?>" required>

                <label>Type of Research:</label>
                <select name="type" required>
                    <option value="">-- Select Type --</option>
                    <option value="Journal">Journal</option>
                    <option value="Conference">Conference</option>
                    <option value="Thesis">Thesis</option>
                    <option value="Project">Project</option>
                </select>

                <input type="submit" value="Submit Research">
            </form>
        </div>
    </div>

</div>

</body>
</html>
