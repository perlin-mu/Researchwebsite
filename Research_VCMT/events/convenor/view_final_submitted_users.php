<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'convenor') {
    header("Location: ../../login.php");
    exit();
}

include("../../config/db.php");

$convenor_id = $_SESSION['user_id']; // Make sure this is set at login

$sql = "
SELECT s.id, s.title, s.abstract, s.enhanced_file_path, s.status, s.submitted_at, u.name AS participant_name, c.title AS conference_title
FROM submissions s
JOIN conferences c ON s.conference_id = c.id
JOIN users u ON s.participant_id = u.id
WHERE c.convenor_id = ?
AND s.status = 'Accepted'
AND s.enhanced_file_path IS NOT NULL
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $convenor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Enhanced Submissions</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #2c3e50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        a {
            color: #3498db;
        }
    </style>
</head>
<body>

<h1>Accepted & Enhanced Submissions</h1>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Abstract</th>
            <th>Participant</th>
            <th>Conference</th>
            <th>Status</th>
            <th>Submitted At</th>
            <th>Enhanced File</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['abstract']) ?></td>
            <td><?= htmlspecialchars($row['participant_name']) ?></td>
            <td><?= htmlspecialchars($row['conference_title']) ?></td>
            <td><strong style="color: green;"><?= $row['status'] ?></strong></td>
            <td><?= $row['submitted_at'] ?></td>
            <td><a href="../../uploads/<?= htmlspecialchars($row['enhanced_file_path']) ?>" target="_blank">Download</a></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
