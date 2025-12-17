<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - MatchMaking</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>Login</h1>
    <nav><a href="index.php">Home</a></nav>
  </header>

  <section>
    <form action="login_handler.php" method="post">
      <label>Username or Email</label>
      <input type="text" name="identity" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button class="btn btn-green" type="submit">Login</button>
    </form>
  </section>
</div>
</body>
</html>
