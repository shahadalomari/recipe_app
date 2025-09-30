<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['csrf'] ?? '')) {
    $errors[] = 'Invalid request. Please try again.';
  }
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';

  $st = $pdo->prepare('SELECT id, first_name, password_hash FROM users WHERE email = ? LIMIT 1');
  $st->execute([$email]);
  $user = $st->fetch();

  if (!$user || !password_verify($pass, $user['password_hash'])) {
    $errors[] = 'Email or password is incorrect.';
  } else {
    // login OK
    session_regenerate_id(true);
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['first_name'] = $user['first_name'];
    header('Location: /code/public/Homepage.php');
    exit;
  }
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="page-wrapper">
    <div class="login-container">
      <h1>Login</h1>

      <?php foreach ($errors as $e): ?>
        <p class="error"><?= h($e) ?></p>
      <?php endforeach; ?>

      <form method="post" action="" class="login-form">
        <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">

        <label>Email
          <input type="email" name="email" required>
        </label>

        <label>Password
          <input type="password" name="password" required minlength="8">
        </label>

        <button type="submit">Log in</button>
      </form>

      <div class="register-link">
        <p>No account? <a href="register.php">Register</a></p>
      </div>
    </div>
  </div>
</body>

</html>