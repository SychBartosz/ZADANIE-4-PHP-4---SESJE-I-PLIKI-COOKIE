<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel</title>
</head>
<body>
    <h1>Witaj, <?= htmlspecialchars($_SESSION['user']) ?>!</h1>
    <p><a href="logout.php">Wyloguj</a></p>
</body>
</html>
