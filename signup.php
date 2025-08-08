<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cremelayers_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize inputs
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);


    $check_query = "SELECT * FROM users WHERE email='$email'";
    $check = mysqli_query($conn, $check_query);

    if ($check === false) {
        // Query failed - show error and log details
        error_log("Database error: " . mysqli_error($conn));
        $message = "System error. Please try again later.";
    } elseif (mysqli_num_rows($check) > 0) {
        $message = "Email already registered.";

        // Insert new user
        $insert_query = "INSERT INTO users (name, email, phone, password) 
                    VALUES ('$name', '$email', '$phone', '$hashed_password')";

        if (mysqli_query($conn, $insert_query)) {
            $_SESSION['user_email'] = $email;
            header("Location: login.php");
            exit;
        } else {
            error_log("Insert failed: " . mysqli_error($conn));
            $message = "Signup failed. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Sign Up - CremeLayers</title>
    <style>
        body {
            font-family: Arial;
            background: #fff8f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .auth-box {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 400px;
        }

        input,
        button {
            width: 100%;
            padding: 0.7rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            background: #624437;
            color: white;
            font-weight: bold;
            border: none;
        }
    </style>
</head>

<body>
    <div class="auth-box">
        <h2>Sign Up</h2>
        <?php if (isset($message)) echo "<p style='color:red;'>$message</p>"; ?>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Full Name" required />
            <input type="email" name="email" placeholder="Email" required />
            <input type="tel" name="phone" placeholder="Phone Number" required />
            <input type="password" name="password" placeholder="Create Password" required />
            <button type="submit">Create Account</button>
        </form>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>

</html>