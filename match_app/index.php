<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>MatchMaking - Home</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>MatchMaking App</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="profiles.php">Browse Profiles</a>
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
    <h2>Welcome!</h2>
    <p class="small">This matchmaking app uses a simple compatibility algorithm combining preferences and shared interests.</p>

    <h3>Quick Steps</h3>
    <ol>
      <li>Register and login</li>
      <li>Create your profile (add interests)</li>
      <li>Browse profiles and view matches</li>
    </ol>
  </section>
</div>
</body>
</html>
