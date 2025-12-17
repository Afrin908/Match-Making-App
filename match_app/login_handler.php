<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity']);
    $password = $_POST['password'];

    $stmt = $conn->prepare('SELECT id, password FROM users WHERE username=? OR email=? LIMIT 1');
    $stmt->bind_param('ss', $identity, $identity);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows===1) {
        $row = $res->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            header('Location: create_profile.php');
            exit;
        } else {
            echo 'Invalid credentials.';
        }
    } else {
        echo 'Invalid credentials.';
    }
} else {
    header('Location: login.php');
    exit;
}
?>