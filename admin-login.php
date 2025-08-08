<?php
include 'includes/db.php'; // Include database connection

session_start();

// Redirect if already logged in
if (isset($_SESSION['admin'])) {
    header("Location: admin-dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Hardcoded check
    if ($username === 'admin@cremelayers.com' && $password === 'admin123') {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        $_SESSION['admin_email'] = $username;

        header("Location: admin-dashboard.php");
        exit();
    } else {
        header("Location: admin-login.php?error=1");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Login - CremeLayers</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="/styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI';
    }

    body {
      background: linear-gradient(120deg,rgb(236, 190, 38),rgb(224, 161, 144));
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-container {
      background: #fff;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    .login-container h2 {
      margin-bottom: 24px;
      color: #e74c3c;
      font-size: 24px;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 12px 15px;
      margin: 10px 0 20px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 16px;
    }

    .login-container button {
      width: 100%;
      padding: 12px;
      background-color: #e74c3c;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .login-container button:hover {
      background-color: #c0392b;
    }

    .login-container p {
      margin-top: 20px;
      font-size: 14px;
      color: #666;
    }

    .error-message {
      color: red;
      font-size: 14px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Admin Login</h2>

    <?php if (isset($_GET['error'])): ?>
      <div class="error-message">Invalid username or password</div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="text" name="username" placeholder="Username" required />
      <input type="password" name="password" placeholder="Password" required autocomplete="off" />
      <button type="submit">Login</button>
    </form>

    <p>Only authorized users can access the dashboard.</p>
  </div>
</body>
</html>