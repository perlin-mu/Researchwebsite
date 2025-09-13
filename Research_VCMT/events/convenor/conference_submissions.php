<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'convenor') {
    header("Location: ../../login.php");
    exit();
}

include("../../config/db.php");

$convenor_id = $_SESSION['user_id'];

// Get all conference IDs for this convenor
$sql_conferences = "SELECT id FROM conferences WHERE convenor_id = ?";
$stmt_conferences = $conn->prepare($sql_conferences);
$stmt_conferences->bind_param("i", $convenor_id);
$stmt_conferences->execute();
$result_conferences = $stmt_conferences->get_result();

$conference_ids = [];
while ($row = $result_conferences->fetch_assoc()) {
    $conference_ids[] = $row['id'];
}

if (count($conference_ids) > 0) {
    // Prepare placeholders for IN clause
    $placeholders = implode(',', array_fill(0, count($conference_ids), '?'));
    $types = str_repeat('i', count($conference_ids));

    // Fetch submissions for these conferences, join conference name
    $sql_submissions = "SELECT s.id, s.participant_id, s.title, s.abstract, s.file_path, s.status, s.reviewer_comments, s.reviewer_id, s.submitted_at, c.title AS conference_name
                        FROM submissions s
                        JOIN conferences c ON s.conference_id = c.id
                        WHERE s.conference_id IN ($placeholders)
                        ORDER BY s.submitted_at DESC";

    $stmt_submissions = $conn->prepare($sql_submissions);

    // Bind params dynamically (only supported in PHP 8.0+ for unpacking with bind_param)
    // Use call_user_func_array workaround for older PHP versions:
    $bind_names[] = $types;
    for ($i=0; $i<count($conference_ids); $i++) {
        $bind_names[] = &$conference_ids[$i];
    }
    call_user_func_array([$stmt_submissions, 'bind_param'], $bind_names);

    $stmt_submissions->execute();
    $result_submissions = $stmt_submissions->get_result();
} else {
    $result_submissions = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Conference Submissions</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; padding: 20px; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: rgb(23, 41, 76);
            color: white;
        }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .file-link {
            color: #007bff;
            text-decoration: none;
        }
        .file-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h1>Conference Submissions</h1>

<?php if ($result_submissions && $result_submissions->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Conference</th>
                <th>Participant ID</th>
                <th>Title</th>
                <th>Abstract</th>
                <th>File</th>
                <th>Status</th>
                <th>Reviewer Comments</th>
                <th>Reviewer ID</th>
                <th>Submitted At</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($submission = $result_submissions->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($submission['id']); ?></td>
                <td><?php echo htmlspecialchars($submission['conference_name']); ?></td>
                <td><?php echo htmlspecialchars($submission['participant_id']); ?></td>
                <td><?php echo htmlspecialchars($submission['title']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($submission['abstract'])); ?></td>
                <td>
                    <?php if (!empty($submission['file_path'])): ?>
                        <a href="<?php echo htmlspecialchars($submission['file_path']); ?>" target="_blank" class="file-link">View File</a>
                    <?php else: ?>
                        No file
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($submission['status']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($submission['reviewer_comments'])); ?></td>
                <td><?php echo htmlspecialchars($submission['reviewer_id']); ?></td>
                <td><?php echo htmlspecialchars($submission['submitted_at']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No submissions found for your conferences.</p>
<?php endif; ?>

</body>
</html>
