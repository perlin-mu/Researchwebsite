<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'reviewer') {
    header("Location: ../../login.php");
    exit();
}

$reviewer_id = $_SESSION['user_id'];
$reviewer_name = $_SESSION['name'];

include("../../config/db.php");

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require '../../includes/PHPMailer/PHPMailer.php';
require '../../includes/PHPMailer/SMTP.php';
require '../../includes/PHPMailer/Exception.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $submission_id = $_POST['submission_id'];
    $comments = mysqli_real_escape_string($conn, $_POST['reviewer_comments']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    // Update submission
    $sql = "UPDATE submissions 
            SET reviewer_comments = '$comments', status = '$status' 
            WHERE id = $submission_id AND reviewer_id = $reviewer_id";

    if (mysqli_query($conn, $sql)) {
        // Fetch participant details
        $fetch_sql = "SELECT u.name, u.email, s.title 
                      FROM submissions s
                      JOIN users u ON s.participant_id = u.id
                      WHERE s.id = $submission_id";
        $fetch_result = mysqli_query($conn, $fetch_sql);
        $participant = mysqli_fetch_assoc($fetch_result);

        $participant_name = $participant['name'];
        $participant_email = $participant['email'];
        $paper_title = $participant['title'];

        // Send email
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';  // Replace with your SMTP host
            $mail->SMTPAuth = true;
            $mail->Username = 'ruchira.itte2000@gmail.com';  // Replace with your email
            $mail->Password = 'yimibqvajkhaqscg';     // Replace with your app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Recipients
            $mail->setFrom('your_email@gmail.com', 'VCMT Research Review');
            $mail->addAddress($participant_email, $participant_name);

            // Content
            $mail->isHTML(true);
            $mail->Subject = "Review Decision for Your Paper: \"$paper_title\"";
            $mail->Body = "
                <p>Dear <strong>$participant_name</strong>,</p>
                <p>Your submission titled <strong>\"$paper_title\"</strong> has been reviewed.</p>
                <p><strong>Decision:</strong> $status</p>
                <p><strong>Reviewer Comments:</strong><br>$comments</p>
                <br>
                <p>Best regards,<br>VCMT Review Committee</p>
            ";

            $mail->SMTPOptions = array(
             'ssl' => array(
                 'verify_peer' => false,
                 'verify_peer_name' => false,
                 'allow_self_signed' => false,
                'cafile' => realpath('C:/xampp/php/extras/ssl/cacert.pem')
             )
         );

            $mail->send();
            header("Location: assigned_papers.php");
            exit();
        } catch (Exception $e) {
            $error = "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        $error = mysqli_error($conn);
    }
}
?>

<!-- HTML part remains unchanged below this line -->
<!-- Keep your previous HTML structure as-is -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Review & Decision</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
        }

        .header {
            position: sticky;
            top: 0;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .header img {
            height: 40px;
        }

        .header h2 {
            color: black;
        }

        .dashboard-container {
            display: flex;
            height: calc(100vh - 75px);
        }

        .sidebar {
            width: 300px;
            background-color: #1a252f;
            color: white;
            padding: 20px;
            position: sticky;
            top: 75px;
            height: calc(100vh - 75px);
            overflow-y: auto;
        }

        .sidebar h4 {
            margin-bottom: 15px;
            font-size: 22px;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        .sidebar ul li {
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .sidebar ul li a:hover {
            text-decoration: underline;
        }

        .main-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .form-box {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            max-width: 700px;
        }

        h2 {
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
        }

        select, textarea, input[type="text"], input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            background-color: #2c3e50;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #1a252f;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div>
        <img src="../../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo">
    </div>
    <h2>Welcome, <?php echo htmlspecialchars($reviewer_name); ?>!</h2>
</div>

<!-- Layout -->
<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Reviewer Dashboard</h4>
        <hr style="border-color: white;">
        <ul>
            <li><a href="assigned_papers.php">📄 Assigned Papers</a></li>
            <li><a href="review_feedback.php">📝 Submit Review & Decision</a></li>
            <li><a href="/RESEARCH_VCMT/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="form-box">
            <h2>Submit Review and Decision</h2>

            <?php if (!empty($error)): ?>
                <div class="error">Error: <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post">
                <label>Choose Submission:</label>
                <select name="submission_id" required>
                    <option value="">-- Select --</option>
                    <?php
                    $query = "SELECT id, title FROM submissions WHERE reviewer_id = $reviewer_id";
                    $result = mysqli_query($conn, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='{$row['id']}'>{$row['title']}</option>";
                    }
                    ?>
                </select>

                <label>Reviewer Comments:</label>
                <textarea name="reviewer_comments" rows="5" required></textarea>

                <label>Decision:</label>
                <select name="status" required>
                    <option value="">-- Select --</option>
                    <option value="accepted">Accept</option>
                    <option value="rejected">Reject</option>
                    <option value="Suggested_Enhancement">Suggest Enhancement</option>
                    <option value="viewed">Viewed</option>
                </select>

                <input type="submit" value="Submit Review">
            </form>
        </div>
    </div>

</div>

</body>
</html>
