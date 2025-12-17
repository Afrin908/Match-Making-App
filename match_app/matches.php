<?php include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];

// fetch logged-in user's profile
$stmt = $conn->prepare('SELECT * FROM profiles WHERE user_id=? LIMIT 1');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$me = $res->fetch_assoc();
if (!$me) { echo 'Please create your profile first: <a href="create_profile.php">Create Profile</a>'; exit; }

// simple compatibility scoring:
// +50 if preferred gender matches (or preferred is Any)
// + points for shared interests (split by comma)
// -20 if outside preferred age range
function score_profile($me, $other) {
    $score = 0;
    // gender preference
    if ($me['preferred_gender'] == 'Any' || $me['preferred_gender'] == $other['gender']) $score += 50;
    // age preference
    if ($other['age'] >= $me['min_age'] && $other['age'] <= $me['max_age']) $score += 20;
    // shared interests
    $a = array_filter(array_map('trim', explode(',', strtolower($me['interests']))));
    $b = array_filter(array_map('trim', explode(',', strtolower($other['interests']))));
    $common = array_intersect($a, $b);
    $score += count($common) * 10;
    // city proximity
    if (!empty($me['city']) && !empty($other['city']) && strtolower($me['city']) == strtolower($other['city'])) $score += 10;
    return $score;
}

// fetch candidates
$sql = 'SELECT p.*, u.username FROM profiles p JOIN users u ON p.user_id=u.id WHERE p.user_id != ?';
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$candidates = [];
while($r = $res->fetch_assoc()) {
    $r['score'] = score_profile($me, $r);
    $candidates[] = $r;
}
// sort by score desc
usort($candidates, function($a,$b){ return $b['score'] - $a['score']; });
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Matches - MatchMaking</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>Your Matches</h1>
    <nav><a href="create_profile.php">My Profile</a> <a href="profiles.php">Browse</a> <a href="logout.php">Logout</a></nav>
  </header>

  <section>
    <?php
    if (empty($candidates)) { echo '<p>No other profiles yet.</p>'; }
    foreach($candidates as $cand) {
        echo '<div class="profile-card">';
        $photo = $cand['photo'] ? $cand['photo'] : 'https://via.placeholder.com/80';
        echo '<img src="'.htmlspecialchars($photo).'" alt="photo">';
        echo '<div>';
        echo '<strong>'.htmlspecialchars($cand['full_name']).'</strong> <span class="small">(@'.htmlspecialchars($cand['username']).')</span><br>';
        echo '<span class="small">'.htmlspecialchars($cand['city']).' • '.htmlspecialchars($cand['age']).' yrs</span><br>';
        echo '<p class="small">'.htmlspecialchars(substr($cand['bio'],0,120)).'...</p>';
        echo '<p><strong>Compatibility Score:</strong> '.htmlspecialchars($cand['score']).'</p>';
        echo '<a class="btn btn-green" href="view_profile.php?id='.$cand['id'].'">View</a>';
        echo '</div></div><br>';
    }
    ?>
  </section>
</div>
</body>
</html>
