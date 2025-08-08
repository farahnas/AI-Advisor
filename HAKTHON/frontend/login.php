<?php
session_start();

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hakthon";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle login
if(isset($_POST['login_submit'])) {
    $email = $_POST['login_email'];
    $password = $_POST['login_password'];

    // Validate input
    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        // Login successful
        $row = mysqli_fetch_assoc($result);
        $status = $row['status'];
        $user_id = $row['id']; // Retrieve user ID

        // Store user ID in session
        $_SESSION['user_id'] = $user_id;

        if ($status == 'student') {
            header("Location: home.php"); // Redirect to student dashboard
        } else if ($status == 'admin') {
            header("Location: admin_page.php"); // Redirect to admin dashboard
        }
        exit();
    } else {
        // Login failed
        echo "<script>alert('Invalid email or password');</script>";
    }
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guided Enroll - Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
         body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 5px;
            padding: 20px;
        }
        .error-message {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }
        .form-section input {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<header>
    <h1 class="heading">Guided Enroll</h1>
    <h3 class="title">Login</h3>
</header>
<div class="error-message" id="errorMessage"></div>
<div class="container">
    <div class="form-section">
        <div class="login-box">
            <form action="" method="post">
                <input type="email" name="login_email" class="email ele" placeholder="Email" required>
                <input type="password" name="login_password" class="password ele" placeholder="Password" required>
                <button type="submit" name="login_submit" class="clkbtn">Login</button>
            </form>
        </div>
    </div>
</div>
<script src="index.js"></script>
</body>
</html>
