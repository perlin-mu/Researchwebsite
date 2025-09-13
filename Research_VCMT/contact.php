<?php
include("includes/header.php");
include("config/db.php"); // DB connection
?>

<?php
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $query = "INSERT INTO contact_messages (name, email, subject, message, created_at)
              VALUES ('$name', '$email', '$subject', '$message', NOW())";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Message sent successfully!');</script>";
    } else {
        echo "<script>alert('Failed to send message. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .contact-section {
            padding: 50px;
            max-width: 1200px;
            margin: auto;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .contact-header h2 {
            font-size: 32px;
            color: #1f2937;
        }

        .contact-header p {
            font-size: 16px;
            color: #4b5563;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            align-items: flex-start;
        }

        .contact-form {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .contact-form h3 {
            margin-bottom: 20px;
            font-size: 20px;
            color: #1f2937;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        .contact-form textarea {
            resize: vertical;
            height: 120px;
        }

        .contact-form button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .contact-info {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .contact-info h3 {
            font-size: 20px;
            margin-bottom: 20px;
            color: #1f2937;
        }

        .info-item {
            margin-bottom: 20px;
        }

        .info-item strong {
            display: block;
            font-weight: 600;
        }

        iframe {
            width: 100%;
            height: 250px;
            border: 0;
            border-radius: 8px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="contact-section">
    <div class="contact-header">
        <h2>Contact Us</h2>
        <p>Have questions or need assistance? Reach out to our team using the contact form below or through our other communication channels.</p>
    </div>

    <div class="contact-grid">
        <!-- Left: Form -->
        <div class="contact-form">
            <h3>Send Us a Message</h3>
            <form method="POST" onsubmit="return validateForm()">
                <input type="text" name="name" placeholder="Your Name *" required>
                <input type="email" name="email" placeholder="Email Address *" required>
                <input type="text" name="subject" placeholder="Subject *" required>
                <textarea name="message" placeholder="Message *" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>

        <!-- Right: Info + Map -->
        <div class="contact-info">
            <h3>Contact Information</h3>
            <div class="info-item">
                <strong>Address</strong>
                Vidyalankar School of Information Technology.<br>
                Vidyalankar College Marg, Wadala (East),<br>
                Mumbai - 400037<br>
            </div>
            <div class="info-item">
                <strong>Email</strong>
                principal@vsit.edu.in<br>
            </div>
            <div class="info-item">
                <strong>Phone</strong>
                +91 9876543210<br>
            </div>
            <div class="info-item">
                <strong>College Hours</strong>
                Monday - Saturday: 7:30 AM - 5:00 PM<br>
                Sunday: 9:00 AM - 5:00 PM<br>
            </div>

            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.9656020516504!2d72.86799777466392!3d19.021237353690434!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7cf394b345bdd%3A0x8d44ea4f85af3ceb!2sVidyalankar%20School%20of%20Information%20Technology!5e0!3m2!1sen!2sin!4v1747299280579!5m2!1sen!2sin"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>

<script>
    function validateForm() {
        // Optional validation logic
        return true;
    }
</script>

</body>
</html>

<?php include("includes/footer.php"); ?>
