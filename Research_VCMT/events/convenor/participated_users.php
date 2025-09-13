<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'convenor') {
    header("Location: ../../login.php");
    exit();
}

include("../../config/db.php");

$convenor_id = $_SESSION['user_id'];

// Fetch participants who submitted to this convenor's conferences
$sql = "
SELECT DISTINCT u.id AS participant_id, u.name, u.email, c.title AS conference_name
FROM submissions s
JOIN users u ON s.participant_id = u.id
JOIN conferences c ON s.conference_id = c.id
WHERE c.convenor_id = ?
ORDER BY u.name ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $convenor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Participated Users</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f2f2f2; }
        h1 { color: #333; margin-bottom: 20px; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: rgb(23, 41, 76);
            color: white;
        }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>

<h1>Participated Users</h1>

<?php if ($result->num_rows > 0): ?>
<table>
    <thead>
        <tr>
            <th>Participant ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Conference</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['participant_id']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['conference_name']); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <p>No participants found for your conferences.</p>
<?php endif; ?>

</body>
</html>
