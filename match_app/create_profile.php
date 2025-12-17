<?php include 'config.php'; 
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];

// fetch existing profile
$stmt = $conn->prepare('SELECT * FROM profiles WHERE user_id=? LIMIT 1');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$profile = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>My Profile - MatchMaking</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>My Profile</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="profiles.php">Browse Profiles</a>
      <a href="matches.php">Matches</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <section>
    <form action="save_profile.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?php echo $profile ? $profile['id'] : ''; ?>">

      <label>Full Name</label>
      <input type="text" name="full_name" required value="<?php echo $profile ? htmlspecialchars($profile['full_name']) : ''; ?>">

      <label>Gender</label>
      <select name="gender">
        <option value="Male" <?php echo ($profile && $profile['gender']=='Male')?'selected':''; ?>>Male</option>
        <option value="Female" <?php echo ($profile && $profile['gender']=='Female')?'selected':''; ?>>Female</option>
        <option value="Other" <?php echo ($profile && $profile['gender']=='Other')?'selected':''; ?>>Other</option>
      </select>

      <label>Age</label>
      <input type="number" name="age" required value="<?php echo $profile ? htmlspecialchars($profile['age']) : ''; ?>">

      <label>City</label>
      <input type="text" name="city" value="<?php echo $profile ? htmlspecialchars($profile['city']) : ''; ?>">

      <label>Bio</label>
      <textarea name="bio"><?php echo $profile ? htmlspecialchars($profile['bio']) : ''; ?></textarea>

      <label>Interests (comma separated)</label>
      <input type="text" name="interests" value="<?php echo $profile ? htmlspecialchars($profile['interests']) : ''; ?>">

      <label>Preferred Gender</label>
      <select name="preferred_gender">
        <option value="Any" <?php echo ($profile && $profile['preferred_gender']=='Any')?'selected':''; ?>>Any</option>
        <option value="Male" <?php echo ($profile && $profile['preferred_gender']=='Male')?'selected':''; ?>>Male</option>
        <option value="Female" <?php echo ($profile && $profile['preferred_gender']=='Female')?'selected':''; ?>>Female</option>
        <option value="Other" <?php echo ($profile && $profile['preferred_gender']=='Other')?'selected':''; ?>>Other</option>
      </select>

      <label>Preferred Age Range</label>
      <div style="display:flex; gap:8px;">
        <input type="number" name="min_age" placeholder="Min" value="<?php echo $profile ? htmlspecialchars($profile['min_age']) : 18; ?>">
        <input type="number" name="max_age" placeholder="Max" value="<?php echo $profile ? htmlspecialchars($profile['max_age']) : 80; ?>">
      </div>

      <label>Photo (optional)</label>
      <input type="file" name="photo">

      <button class="btn btn-green" type="submit">Save Profile</button>
    </form>
  </section>
</div>
</body>
</html>
