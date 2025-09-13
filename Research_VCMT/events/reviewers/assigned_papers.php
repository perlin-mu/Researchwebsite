<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'reviewer') {
    header("Location: ../../login.php");
    exit();
}

include("../../config/db.php");

$reviewer_id = $_SESSION['user_id'];
$reviewer_name = $_SESSION['name'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submission_id = $_POST['submission_id'];
    $status = $_POST['status'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    $update = "UPDATE submissions SET status = '$status', reviewer_comments = '$comment' WHERE id = $submission_id";
    mysqli_query($conn, $update);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Assigned Papers</title>
    <style>
        /* Reset & base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #eef2f7;
            color: #333;
            min-height: 100vh;
        }
        a {
            color: #3498db;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }

        /* Header */
        .header {
            background: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .header img {
            height: 50px;
            object-fit: contain;
        }
        .header .welcome-msg {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }

        /* Main container */
        .main-content {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 6px 15px rgb(0 0 0 / 0.1);
        }

        h2 {
            margin-bottom: 25px;
            color: #34495e;
            font-weight: 700;
            font-size: 28px;
            border-bottom: 3px solid #3498db;
            padding-bottom: 8px;
        }

        /* Table wrapper */
        .table-wrapper {
            max-height: 520px;
            overflow-y: auto;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
            font-size: 15px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }
        th {
            background-color: #3498db;
            color: white;
            position: sticky;
            top: 0;
            z-index: 2;
            font-weight: 600;
            text-transform: uppercase;
        }
        tbody tr:hover {
            background-color: #f3faff;
            cursor: default;
        }

        /* Form inside table */
        .action-form {
            display: flex;
            flex-direction: column;
        }
        .action-form label {
            font-weight: 600;
            margin-top: 8px;
            margin-bottom: 4px;
            color: #2c3e50;
            font-size: 14px;
        }
        .action-form select,
        .action-form textarea {
            padding: 7px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
            resize: vertical;
            font-family: inherit;
            transition: border-color 0.2s ease;
        }
        .action-form select:focus,
        .action-form textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
        }
        .action-form textarea {
            min-height: 60px;
        }
        .action-form button {
            margin-top: 12px;
            padding: 10px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .action-form button:hover {
            background-color: #2980b9;
        }

        /* Responsive for smaller screens */
        @media (max-width: 1024px) {
            .main-content {
                margin: 20px 15px;
                padding: 15px 20px;
            }
            table {
                min-width: unset;
                font-size: 14px;
            }
        }
        @media (max-width: 600px) {
            .action-form select,
            .action-form textarea,
            .action-form button {
                font-size: 13px;
            }
            th, td {
                padding: 10px 8px;
                font-size: 13px;
            }
            .header .welcome-msg {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div>
        <img src="../../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo" />
    </div>
    <div class="welcome-msg">
        Welcome, <strong><?php echo htmlspecialchars($reviewer_name); ?></strong>!
        <a href="/RESEARCH_VCMT/logout.php">🚪 Logout</a>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <h2>Assigned Papers</h2>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Participant Name</th>
                    <th>Email</th>
                    <th>Conference</th>
                    <th>Title</th>
                    <th>Abstract</th>
                    <th>Download</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT s.*, c.title AS conference_name, u.name AS participant_name, u.email AS participant_email
                          FROM submissions s
                          JOIN submission_reviewers sr ON s.id = sr.submission_id
                          JOIN users u ON s.participant_id = u.id
                          JOIN conferences c ON s.conference_id = c.id
                          WHERE sr.reviewer_id = $reviewer_id";

                $result = mysqli_query($conn, $query);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row['participant_name']) . "</td>
                                <td>" . htmlspecialchars($row['participant_email']) . "</td>
                                <td>{$row['conference_name']}</td>
                                <td>{$row['title']}</td>
                                <td>{$row['abstract']}</td>
                                <td><a href='../../uploads/{$row['file_path']}' target='_blank'>Download</a></td>
                                <td>{$row['status']}</td>
                                <td>
                                    <form method='POST' class='action-form'>
                                        <input type='hidden' name='submission_id' value='{$row['id']}'>
                                        <label for='status_{$row['id']}'>Status:</label>
                                        <select id='status_{$row['id']}' name='status' required>
                                            <option value='submitted'" . ($row['status'] == 'submitted' ? ' selected' : '') . ">Submitted</option>
                                            <option value='accepted'" . ($row['status'] == 'accepted' ? ' selected' : '') . ">Accepted</option>
                                            <option value='rejected'" . ($row['status'] == 'rejected' ? ' selected' : '') . ">Rejected</option>
                                            <option value='final_submitted'" . ($row['status'] == 'final_submitted' ? ' selected' : '') . ">Final Submitted</option>
                                            <option value='Suggested_Enhancement'" . ($row['status'] == 'Suggested_Enhancement' ? ' selected' : '') . ">Suggested Enhancement</option>
                                        </select>
                                        <label for='comment_{$row['id']}'>Comments:</label>
                                        <textarea id='comment_{$row['id']}' name='comment' rows='3' placeholder='Add your comments...'>".htmlspecialchars($row['reviewer_comments'])."</textarea>
                                        <button type='submit'>Submit</button>
                                    </form>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align:center; padding: 25px;'>No papers assigned.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
