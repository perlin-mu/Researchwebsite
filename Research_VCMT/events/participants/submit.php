<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'participant') {
    header("Location: ../../login.php");
    exit();
}
$participant_name = $_SESSION['name'];
$participant_id = $_SESSION['user_id'];
include("../../config/db.php");

$conf_id = $_GET['conf_id'];
$message = ""; // <-- Added for on-screen messages

// Fetch conference details
$conf_query = "SELECT * FROM conferences WHERE id = '$conf_id' LIMIT 1";
$conf_result = mysqli_query($conn, $conf_query);
$conf = mysqli_fetch_assoc($conf_result);

date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');

// Set message if conference is expired
if ($conf && $conf['event_date'] < $today) {
    $message = "This conference has already ended. Submissions are closed.";
} elseif ($conf && isset($conf['max_submissions'])) {
    $submission_limit = $conf['max_submissions'];
    $submission_count_query = "SELECT COUNT(*) as count FROM submissions WHERE conference_id = '$conf_id'";
    $submission_count_result = mysqli_query($conn, $submission_count_query);
    $submission_count = mysqli_fetch_assoc($submission_count_result)['count'];

    if ($submission_count >= $submission_limit) {
        $message = "Submissions for this conference have ended. Please contact 9874563210 for further assistance.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Extra check before submission
    if ($conf['event_date'] < $today) {
        echo "<script>alert('This conference has already ended. Submissions are closed.');</script>";
        exit();
    }

    $submission_limit = isset($conf['max_submissions']) ? $conf['max_submissions'] : null;
    if ($submission_limit) {
        $submission_count_query = "SELECT COUNT(*) as count FROM submissions WHERE conference_id = '$conf_id'";
        $submission_count_result = mysqli_query($conn, $submission_count_query);
        $submission_count = mysqli_fetch_assoc($submission_count_result)['count'];

        if ($submission_count >= $submission_limit) {
            echo "<script>alert('Submissions for this conference have ended. Please contact 9874563210 for further assistance.');</script>";
            exit();
        }
    }

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $abstract = mysqli_real_escape_string($conn, $_POST['abstract']);
    $file = $_FILES['file']['name'];
    $target = "../../uploads/" . basename($file);

    $reviewerResult = mysqli_query($conn, "SELECT id FROM users WHERE role = 'reviewer' ORDER BY RAND() LIMIT 1");
    if (!$reviewerResult || mysqli_num_rows($reviewerResult) == 0) {
        echo "<script>alert('No reviewers available. Please contact admin.');</script>";
        exit();
    }

    $reviewer = mysqli_fetch_assoc($reviewerResult);
    $reviewer_id = $reviewer['id'];

    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
        $sql = "INSERT INTO submissions (participant_id, conference_id, reviewer_id, title, abstract, file_path)
                VALUES ('$participant_id', '$conf_id', '$reviewer_id', '$title', '$abstract', '$file')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>
                alert('Your Paper is submitted. You can check the status of your paper in View Status and read the guidelines.');
                window.location.href = '../../dashboard/participant.php';
            </script>";
            exit();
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
    <title>Submit Paper</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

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

        .dashboard-container {
            display: flex;
        }

        .sidebar {
            width: 260px;
            background-color: #1a252f;
            color: white;
            padding: 20px;
            height: calc(100vh - 75px);
        }

        .sidebar h4 {
            font-size: 25px;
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

        .main-content {
            flex: 1;
            padding: 40px;
        }

        .main-content h3 {
            margin-bottom: 20px;
            color: #333;
        }

        form {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            max-width: 600px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        textarea {
            height: 120px;
        }

        input[type="submit"] {
            background-color: rgb(23, 41, 76);
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .conference-info {
            background-color: #fff;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 5px solid #007bff;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .conference-info h3 {
            margin-bottom: 10px;
            color: #007bff;
        }

        .conference-info p {
            margin: 6px 0;
        }

        .submit-container {
            display: flex;
            gap: 40px;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .conference-info {
            flex: 1 1 300px;
            max-width: 400px;
        }

        form {
            flex: 1 1 300px;
            max-width: 600px;
        }

        .alert-box {
            background: #ffe6e6;
            border-left: 5px solid red;
            padding: 15px;
            margin-bottom: 20px;
            color: #a30000;
            font-weight: bold;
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
        <h3>Submit Research Paper</h3>
<?php if (!empty($message)): ?>
                    <div class="alert-box"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?> 
        <div class="submit-container">
            <?php if ($conf): ?>
                <div>
                    <div class="conference-info">
                        <h3>Conference Details</h3>
                        <p><strong>Title:</strong> <?= htmlspecialchars($conf['title']) ?></p>
                        <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($conf['description'])) ?></p>
                        <p><strong>Date:</strong> <?= htmlspecialchars($conf['event_date']) ?></p>
                        <p><strong>Time:</strong> <?= htmlspecialchars($conf['event_time']) ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($conf['location']) ?></p>
                    </div>

                    <div class="conference-info">
                        <h3>Conference Resources</h3>
                        <p>
                            📄 <strong>Brochure:</strong>
                            <a href="../../resources/brochure.pdf" target="_blank">View</a> |
                            <a href="../../resources/brochure.pdf" download>Download</a>
                        </p>
                        <p>
                            📝 <strong>Sample Paper Format:</strong>
                            <a href="../../resources/sample_format.docx" target="_blank">View</a> |
                            <a href="../../resources/sample_format.docx" download>Download</a>
                        </p>
                        <p>
                            📚 <strong>Sample Paper:</strong>
                            <a href="../../resources/sample_paper1.pdf" target="_blank">View</a> |
                            <a href="../../resources/sample_paper1.pdf" download>Download</a>
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <div>
                <!-- <?php if (!empty($message)): ?>
                    <div class="alert-box"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?> -->

                <form method="post" enctype="multipart/form-data">
    <fieldset <?= !empty($message) ? 'disabled' : '' ?>>
        <label for="title">Title:</label>
        <input type="text" name="title" required>

        <label for="abstract">Abstract:</label>
        <textarea name="abstract" required></textarea>

        <label for="file">Upload Paper:</label>
        <input type="file" name="file" required>

        <input type="submit" value="Submit Paper">
    </fieldset>
    <?php if (!empty($message)): ?>
        <small style="color: #888; font-style: italic;">Submissions are currently closed.</small>
    <?php endif; ?>
</form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
