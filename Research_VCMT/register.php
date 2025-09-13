
<?php
include("includes/header.php");
include("config/db.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone']; // new field
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO users (name, email,phone, password, role) VALUES (?, ?, ?, ?,?)");
    $stmt->bind_param("sssss", $name, $email,$phone, $password, $role);

    if ($stmt->execute()) {
        echo "<p style='text-align:center; color:green;'>Registered successfully! <a href='login.php'>Login now</a></p>";
    } else {
        echo "<p style='text-align:center; color:red;'>Error: Email may already be registered.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
    }

    .tab-container {
      display: flex;
      justify-content: center;
      margin-top: 20px;
    }

    .tab-button {
      padding: 10px 40px;
      border: 1px solid #e0e0e0;
      cursor: pointer;
      background-color: #f1f5f9;
      color: #555;
      font-weight: bold;
    }

    .tab-button.active {
      background-color: white;
      color: black;
      border-bottom: 2px solid transparent;
    }

    .form-container {
      max-width: 400px;
      margin: 20px auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      border: 1px solid #e0e0e0;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
      color: #1a1a1a;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      font-weight: 500;
      margin-bottom: 5px;
      display: block;
    }

    input, select {
      width: 100%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
      outline: none;
      font-size: 15px;
    }

    button[type="submit"] {
      width: 100%;
      background-color: #253a52;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }

    button[type="submit"]:hover {
      background-color: #1a2e42;
    }

    @media (max-width: 480px) {
      .form-container {
        margin: 10px;
      }
    }
  </style>
</head>
<body>

  <div class="tab-container">
    <button class="tab-button" onclick="location.href='login.php'">Login</button>
    <button class="tab-button active">Register</button>
  </div>

  <div class="form-container">
    <h2>Create an Account</h2>
    <form method="POST" action="register.php">
      <div class="form-group">
        <label for="role">Select Role:</label>
        <select name="role" required>
          <option value="participant">Participant</option>
          <option value="faculty">Faculty</option>
        </select>
      </div>

      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" required />
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" required />
      </div>

      <div class="form-group">
  <label>Phone Number</label>
  <input type="tel" name="phone" required pattern="[0-9]{10,15}" title="Enter valid phone number" />
</div>


      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required />
      </div>

      <button type="submit">Register</button>
    </form>
  </div>

</body>
</html>


