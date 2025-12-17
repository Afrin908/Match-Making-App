<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        echo 'Please fill all fields.';
        exit;
    }

    // check duplicates
    $stmt = $conn->prepare('SELECT id FROM users WHERE username=? OR email=? LIMIT 1');
    $stmt->bind_param('ss', $username, $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows>0) {
        echo 'Username or email already exists. Go back and choose another.';
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
    $ins->bind_param('sss', $username, $email, $hash);
    if ($ins->execute()) {
        header('Location: login.php');
        exit;
    } else {
        echo 'Error: ' . $conn->error;
    }
} else {
    header('Location: register.php');
    exit;
}
?>