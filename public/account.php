<?php
require_once __DIR__ . '/../includes/bootstrap.php';
include __DIR__ . '/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}


$stmt = $pdo->prepare("SELECT first_name, last_name, email, role, created_at FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();


$favStmt = $pdo->prepare("
    SELECT r.id, r.name, r.total_time_minutes, r.difficulty
    FROM recipes r
    JOIN favourites f ON r.id = f.recipe_id
    WHERE f.user_id = ?
");
$favStmt->execute([$_SESSION['user_id']]);
$favorites = $favStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <div class="Account-wrapper">
 <div class="account-container">
    <h1>My Account</h1>
    <img src="https://th.bing.com/th?q=Default+Profile+Icon+No+Background&w=120&h=120&c=1&rs=1&qlt=90&cb=1&pid=InlineBlock&mkt=en-IN&cc=IN&setlang=en&adlt=moderate&t=1&mw=247" 
         alt="Profile Picture" class="profile-pic">

    <div class="user-info">
      <p><strong>Name:</strong> <?= h($user['first_name'] . ' ' . $user['last_name']) ?></p>
      <p><strong>Email:</strong> <?= h($user['email']) ?></p>
      <p><strong>Role:</strong> <?= h($user['role']) ?></p>
      <p><strong>Member Since:</strong> <?= h($user['created_at']) ?></p>
    </div>

    <div class="actions">
      <a href="logout.php" class="btn btn-outline">Log out</a>
    </div>
  </div>
   </div>
</body>
</html>
