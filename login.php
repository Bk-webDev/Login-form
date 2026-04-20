<?php
session_start();
require 'db.php';

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    if ($user === '' || $pass === '') {
        $err = "Enter username and password.";
    } else {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$user]);
        $dbUser = $stmt->fetch();

        if ($dbUser && password_verify($pass, $dbUser['password'])) {
            $_SESSION['user'] = $dbUser['username'];
            $msg = "Login successful. Welcome " . htmlspecialchars($dbUser['first_name']);
        } else {
            $err = "Invalid username or password.";
        }
    }
}
?>