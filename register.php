<?php
require 'session_config.php';
require 'connect.php';
require 'blade.php';

$error = '';
$usernameInput = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usernameInput === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$usernameInput]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$usernameInput, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

echo $blade->run('register', [
    'error'         => $error,
    'usernameInput' => $usernameInput,
]);
