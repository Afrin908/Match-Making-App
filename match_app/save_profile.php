<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) && $_POST['id'] ? (int)$_POST['id'] : null;
    $full_name = $_POST['full_name'] ?? '';
    $gender = $_POST['gender'] ?? 'Other';
    $age = $_POST['age'] ? (int)$_POST['age'] : null;
    $city = $_POST['city'] ?? '';
    $bio = $_POST['bio'] ?? '';
    $interests = $_POST['interests'] ?? '';
    $preferred_gender = $_POST['preferred_gender'] ?? 'Any';
    $min_age = $_POST['min_age'] ? (int)$_POST['min_age'] : 18;
    $max_age = $_POST['max_age'] ? (int)$_POST['max_age'] : 80;

    // handle photo upload
    $photo_path = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploads_dir = __DIR__ . '/uploads';
        if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0755, true);
        $tmp = $_FILES['photo']['tmp_name'];
        $name = basename($_FILES['photo']['name']);
        $ext = pathinfo($name, PATHINFO_EXTENSION);
        $newname = 'photo_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        $dest = $uploads_dir . '/' . $newname;
        if (move_uploaded_file($tmp, $dest)) {
            $photo_path = 'uploads/' . $newname;
        }
    }

    if ($id) {
        // update
        if ($photo_path) {
            $stmt = $conn->prepare('UPDATE profiles SET full_name=?, gender=?, age=?, city=?, bio=?, interests=?, preferred_gender=?, min_age=?, max_age=?, photo=? WHERE id=? AND user_id=?');
            $stmt->bind_param('ssisssiiiisi', $full_name, $gender, $age, $city, $bio, $interests, $preferred_gender, $min_age, $max_age, $photo_path, $id, $user_id);
        } else {
            $stmt = $conn->prepare('UPDATE profiles SET full_name=?, gender=?, age=?, city=?, bio=?, interests=?, preferred_gender=?, min_age=?, max_age=? WHERE id=? AND user_id=?');
            $stmt->bind_param('ssisssiiiis', $full_name, $gender, $age, $city, $bio, $interests, $preferred_gender, $min_age, $max_age, $id, $user_id);
        }
        if ($stmt->execute()) {
            header('Location: create_profile.php');
            exit;
        } else {
            echo 'Error updating: ' . $conn->error;
        }
    } else {
        // insert
        $stmt = $conn->prepare('INSERT INTO profiles (user_id, full_name, gender, age, city, bio, interests, preferred_gender, min_age, max_age, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ississssiii', $user_id, $full_name, $gender, $age, $city, $bio, $interests, $preferred_gender, $min_age, $max_age, $photo_path);
        if ($stmt->execute()) {
            header('Location: create_profile.php');
            exit;
        } else {
            echo 'Error saving: ' . $conn->error;
        }
    }
} else {
    header('Location: create_profile.php');
    exit;
}
?>