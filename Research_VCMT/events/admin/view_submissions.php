<?php
session_start();
include("../../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}

$admin_name = $_SESSION['name'];

// Handle reviewer assignment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submission_id']) && isset($_POST['reviewer_ids'])) {
    $submission_id = intval($_POST['submission_id']);
    $reviewer_ids = $_POST['reviewer_ids'];

    mysqli_query($conn, "DELETE FROM submission_reviewers WHERE submission_id = $submission_id");

    foreach ($reviewer_ids as $rid) {
        $rid = intval($rid);
        mysqli_query($conn, "INSERT INTO submission_reviewers (submission_id, reviewer_id) VALUES ($submission_id, $rid)");
    }
}

$selectedYear = isset($_GET['year']) ? $_GET['year'] : 'all';

$yearQuery = "SELECT DISTINCT YEAR(submitted_at) AS year FROM submissions ORDER BY year DESC";
$yearResult = mysqli_query($conn, $yearQuery);

$reviewers = [];
$reviewerResult = mysqli_query($conn, "SELECT id, name FROM users WHERE role = 'reviewer'");
while ($r = mysqli_fetch_assoc($reviewerResult)) {
    $reviewers[] = $r;
}

$query = "SELECT 
            s.id,
            u.name AS participant_name,
            u.email AS participant_email,
            c.title AS conference_title,
            s.title,
            s.status,
            s.reviewer_comments,
            s.file_path,
            s.payment_status,
            s.submitted_at
          FROM submissions s
          JOIN users u ON s.participant_id = u.id
          JOIN conferences c ON s.conference_id = c.id";

if ($selectedYear !== 'all') {
    $query .= " WHERE YEAR(s.submitted_at) = " . intval($selectedYear);
}

$query .= " ORDER BY s.id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View All Submissions</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }
        .header {
            background-color: white;
           color: black;
            padding: 0px 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header img {
            height: 40px;
        }
        .dashboard-container {
            display: flex;
        }
        .sidebar {
            width: 220px;
            background-color: #1c1c1c;
            color: white;
            padding: 20px;
            min-height: 100vh;
        }
        .sidebar h4 {
            margin-top: 0;
        }
        .sidebar ul {
            list-style: none;
            padding-left: 0;
        }
        .sidebar li {
            margin-bottom: 15px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
        }
        .main-content {
            flex-grow: 1;
            padding: 20px;
        }
        .main-content h2 {
            margin-top: 0;
        }
        form {
            margin-bottom: 15px;
        }
        select {
            padding: 5px;
        }
        .table-wrapper {
            overflow-x: auto;
            overflow-y: auto;
            max-height: 600px;
            border: 1px solid #ccc;
            background-color: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #003366;
            color: white;
            position: sticky;
            top: 0;
            z-index: 1;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        button {
            padding: 5px 10px;
            background-color: #003366;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0059b3;
        }
    </style>
</head>
<body>

<div class="header">
    <div><img src="../../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo" /></div>
    <h2>Welcome, <?php echo htmlspecialchars($admin_name); ?>!</h2>
</div>

<div class="dashboard-container">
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

    <div class="main-content">
        <h2>All Research Paper Submissions</h2>

        <form method="GET">
            <label for="year">Filter by Year:</label>
            <select name="year" id="year" onchange="this.form.submit()">
                <option value="all" <?php if ($selectedYear === 'all') echo 'selected'; ?>>All</option>
                <?php while ($yRow = mysqli_fetch_assoc($yearResult)): ?>
                    <option value="<?= $yRow['year'] ?>" <?php if ($selectedYear == $yRow['year']) echo 'selected'; ?>>
                        <?= $yRow['year'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Participant Name</th>
                        <th>Email</th>
                        <th>Conference</th>
                        <th>Title</th>
                        <!-- <th>Status</th> -->
                        <th>Research File</th>
                        <th>Assign New Reviewers</th>
                        <th>Assigned Reviewers</th>
                        <th>Payment Status</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)):
                        $assignedRes = mysqli_query($conn, "SELECT u.name FROM submission_reviewers sr JOIN users u ON sr.reviewer_id = u.id WHERE sr.submission_id = {$row['id']}");
                        $assignedNames = [];
                        while ($arow = mysqli_fetch_assoc($assignedRes)) {
                            $assignedNames[] = $arow['name'];
                        }
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['participant_name']) ?></td>
                            <td><?= htmlspecialchars($row['participant_email']) ?></td>
                            <td><?= htmlspecialchars($row['conference_title']) ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <!-- <td><?= htmlspecialchars($row['status']) ?></td> -->
                            <td><a href="../../uploads/<?= htmlspecialchars($row['file_path']) ?>" target="_blank">View File</a></td>
                            <td>
                                <form method="POST" style="min-width: 200px;">
                                    <input type="hidden" name="submission_id" value="<?= $row['id'] ?>" />
                                    <select name="reviewer_ids[]" multiple style="width: 100%;">
                                        <?php foreach ($reviewers as $rev): ?>
                                            <option value="<?= $rev['id'] ?>" <?= in_array($rev['name'], $assignedNames) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($rev['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit">Assign</button>
                                </form>
                            </td>
                            <td><?= !empty($assignedNames) ? implode(', ', $assignedNames) : 'None' ?></td>

                            <td><?= htmlspecialchars($row['payment_status']) ?></td>
                            <td><?= htmlspecialchars($row['submitted_at']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
