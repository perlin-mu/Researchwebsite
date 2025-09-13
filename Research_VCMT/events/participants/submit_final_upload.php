<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'participant') {
    header("Location: ../../login.php");
    exit();
}

include("../../config/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submission_id = intval($_POST['submission_id']);

    $final_file = $_FILES['final_file']['name'];
    $target_dir = "../../uploads/";
    $target_file = $target_dir . basename($final_file);

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (move_uploaded_file($_FILES['final_file']['tmp_name'], $target_file)) {
        $updateQuery = "UPDATE submissions SET enhanced_file_path = '$final_file' WHERE id = $submission_id";
        if (mysqli_query($conn, $updateQuery)) {
            echo "<script>
                alert('Final paper submitted successfully!');
                window.location.href = 'submit_finalpaper.php';
            </script>";
        } else {
            echo "Database Error: " . mysqli_error($conn);
        }
    } else {
        echo "Error uploading file.";
    }
} else {
    echo "Invalid request.";
}
?>
