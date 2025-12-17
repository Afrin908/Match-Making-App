<?php include 'config.php'; 
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare('SELECT p.*, u.username FROM profiles p JOIN users u ON p.user_id=u.id WHERE p.id=? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$p = $res->fetch_assoc();
if (!$p) { echo 'Profile not found'; exit; }
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Profile - MatchMaking</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1><?php echo htmlspecialchars($p['full_name']); ?></h1>
    <nav><a href="profiles.php">Back</a></nav>
  </header>

  <section>
    <?php
    $photo = $p['photo'] ? $p['photo'] : 'https://via.placeholder.com/150';
    echo '<img src="'.htmlspecialchars($photo).'" style="width:150px;height:150px;object-fit:cover;border-radius:8px;">';
    echo '<p><strong>Username:</strong> '.htmlspecialchars($p['username']).'</p>';
    echo '<p><strong>Age / City:</strong> '.htmlspecialchars($p['age']).' / '.htmlspecialchars($p['city']).'</p>';
    echo '<p><strong>Gender:</strong> '.htmlspecialchars($p['gender']).'</p>';
    echo '<p><strong>Interests:</strong> '.htmlspecialchars($p['interests']).'</p>';
    echo '<p><strong>Bio:</strong> '.nl2br(htmlspecialchars($p['bio'])).'</p>';
    ?>
  </section>
</div>
</body>
</html>
