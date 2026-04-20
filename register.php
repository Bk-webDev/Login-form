<?php
require 'db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first = trim($_POST['first_name']);
    $last = trim($_POST['last_name']);
    $dept = $_POST['department'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $hobbies = isset($_POST['hobby']) ? implode(", ", $_POST['hobby']) : '';
    $others = trim($_POST['others']);

    if ($first === '' || $last === '') {
        $error = "First and Last name are required.";
    } else {
        $username = strtolower($first . $last) . rand(100, 999);
        $password = password_hash("123456", PASSWORD_DEFAULT); // default password

        $stmt = $pdo->prepare("
            INSERT INTO users 
            (first_name, last_name, username, password, department, gender, hobbies, others)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([$first, $last, $username, $password, $dept, $gender, $hobbies, $others]);

        $message = "Registration successful! Your username is: $username (password: 123456)";
    }
}
?>