<?php
session_start();
include("../config/db.php");

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        // Redirect based on actual role from DB
        switch ($user['role']) {
            case 'admin':
                header("Location: ../dashboard/admin.php");
                break;
            case 'convenor':
                header("Location: ../dashboard/convenor.php");
                break;
            case 'reviewer':
                header("Location: ../dashboard/reviewer.php");
                break;
            case 'faculty':
                header("Location: ../dashboard/faculty.php");
                break;
            case 'participant':
                header("Location: ../dashboard/participant.php");
                break;
            default:
                echo "Unknown role.";
                exit;
        }
        exit();
    }
}

echo "Invalid credentials.";
?>
