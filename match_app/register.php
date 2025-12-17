<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - MatchMaking</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>Register</h1>
    <nav><a href="index.php">Home</a></nav>
  </header>

  <section>
    <form action="register_handler.php" method="post">
      <label>Username</label>
      <input type="text" name="username" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button class="btn btn-green" type="submit">Register</button>
    </form>
  </section>
</div>
</body>
</html>
