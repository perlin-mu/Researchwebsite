
<?php include("includes/header.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9fafb;
      margin: 0;
      padding: 0;
    }

    .tab-container {
      display: flex;
      justify-content: center;
      margin-top: 40px;
    }

    .tab-button {
      padding: 12px 50px;
      border: 1px solid #e0e0e0;
      cursor: pointer;
      background-color: #f1f5f9;
      color: #555;
      font-weight: bold;
      border-radius: 5px 5px 0 0;
    }

    .tab-button.active {
      background-color: white;
      color: black;
      border-bottom: 2px solid transparent;
    }

    .form-container {
      max-width: 400px;
      margin: 0 auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      border: 1px solid #e0e0e0;
      border-top: none;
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

    input {
      width: 100%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
      outline: none;
      font-size: 15px;
    }

    .forgot {
      display: flex;
      justify-content: flex-end;
      font-size: 13px;
      margin-top: -10px;
      margin-bottom: 15px;
    }

    .forgot a {
      color: #2563eb;
      text-decoration: none;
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
        margin: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="tab-container">
    <button class="tab-button active">Login</button>
    <button class="tab-button" onclick="location.href='register.php'">Register</button>
  </div>

  <div class="form-container">
    <h2>Login to Your Account</h2>
    <form action="controllers/login_process.php" method="POST">
      <div class="form-group">
        <label>Email or Username</label>
        <input type="email" name="email" required />
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required />
      </div>

      <div class="forgot">
        <a href="forgot_password.php">Forgot Password?</a>
      </div>

      <button type="submit">Sign In</button>
    </form>
  </div>

</body>
</html>

