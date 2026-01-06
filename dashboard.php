<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? "light";

$bg = ($theme == "dark") ? "#000" : "#fff";
$color = ($theme == "dark") ? "#fff" : "#000";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?= $bg ?>;
            color: <?= $color ?>;
            font-family: Arial;
        }
        a {
            color: <?= $color ?>;
            margin-right: 15px;
        }
    </style>
</head>
<body>

<h2>Welcome, <?= $_SESSION['student_id'] ?> 🎓</h2>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="preference.php">Preferences</a>
    <a href="logout.php">Logout</a>
</nav>

<p>This is your student dashboard.</p>

</body>
</html>
