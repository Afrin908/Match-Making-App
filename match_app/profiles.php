<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Browse Profiles - MatchMaking</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>Browse Profiles</h1>
    <nav>
      <a href="index.php">Home</a>
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="create_profile.php">My Profile</a>
        <a href="matches.php">Matches</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <section>
    <?php
    $sql = 'SELECT p.*, u.username FROM profiles p JOIN users u ON p.user_id=u.id ORDER BY p.updated_at DESC';
    $res = $conn->query($sql);
    if ($res && $res->num_rows>0) {
        while($r = $res->fetch_assoc()){
            echo '<div class="profile-card">';
            $photo = $r['photo'] ? $r['photo'] : 'https://via.placeholder.com/80';
            echo '<img src="'.htmlspecialchars($photo).'" alt="photo">';
            echo '<div>';
            echo '<strong>'.htmlspecialchars($r['full_name']).'</strong> <span class="small">(@'.htmlspecialchars($r['username']).')</span><br>';
            echo '<span class="small">'.htmlspecialchars($r['city']).' • '.htmlspecialchars($r['age']).' yrs</span><br>';
            echo '<p class="small">'.htmlspecialchars(substr($r['bio'],0,120)).'...</p>';
            echo '<a class="btn btn-green" href="view_profile.php?id='.$r['id'].'">View</a>';
            echo '</div></div><br>';
        }
    } else {
        echo '<p>No profiles yet.</p>';
    }
    ?>
  </section>
</div>
</body>
</html>
