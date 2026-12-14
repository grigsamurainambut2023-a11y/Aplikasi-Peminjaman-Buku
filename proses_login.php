<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === "admin" && $password === "admin123") {
    session_regenerate_id(true);
    $_SESSION['admin'] = $username;

    header("Location: dashboard.php");
    exit;
}

header("Location: login.php?error=1");
exit;
?>
