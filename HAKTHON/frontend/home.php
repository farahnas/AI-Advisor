<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 20px;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        button {
            width: 80%;
            padding: 10px;
            margin: 20px;
            background-color: #5cb85c;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            font-size: 16px;
        }
        button:hover {
            background-color: #4cae4c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome</h2>
        <form method="post" action="">
            <button type="button" onclick="window.location.href='schedule.php'">View Schedule</button>
            <button type="button" onclick="window.location.href='register.php'">Register Courses</button>
            <button type="button" onclick="window.location.href='student_page.php'">Passed Courses</button>
            <button type="submit" name="logout">Log Out</button>
        </form>
    </div>
</body>
</html>
