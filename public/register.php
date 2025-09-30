<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['csrf'] ?? '')) {
    $errors[] = 'Invalid request. Please try again.';
  }

  $first = trim($_POST['first_name'] ?? '');
  $last  = trim($_POST['last_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';
  $pass2 = $_POST['password2'] ?? '';

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
  if (strlen($pass) < 8) $errors[] = 'Password must be at least 8 characters.';
  if ($pass !== $pass2) $errors[] = 'Passwords do not match.';

  if (!$errors) {
    $st = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $st->execute([$email]);
    if ($st->fetch()) {
      $errors[] = 'Email already registered.';
    } else {
      $hash = password_hash($pass, PASSWORD_DEFAULT);
      $ins = $pdo->prepare('INSERT INTO users(first_name,last_name,email,password_hash) VALUES(?,?,?,?)');
      $ins->execute([$first, $last, $email, $hash]);
      $success = true;
    }
  }
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="page-wrapper">
    <div class="register-container">
      <h1>Create an account</h1>

      <?php if ($success): ?>
        <p class="ok">Account created. You can now <a href="login.php">log in</a>.</p>
      <?php endif; ?>

      <?php foreach ($errors as $e): ?>
        <p class="error"><?= h($e) ?></p>
      <?php endforeach; ?>

      <form method="post" action="" class="register-form">
        <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">

        <label>First name
          <input type="text" name="first_name" required value="<?= h($_POST['first_name'] ?? '') ?>">
        </label>

        <label>Last name
          <input type="text" name="last_name" required value="<?= h($_POST['last_name'] ?? '') ?>">
        </label>

        <label>Email
          <input type="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>">
        </label>

        <label>Password
          <input type="password" name="password" required minlength="8">
        </label>

        <label>Confirm password
          <input type="password" name="password2" required minlength="8">
        </label>

        <button type="submit">Register</button>
      </form>

      <div class="login-link">
        <p>Already have an account? <a href="login.php">Log in</a></p>
      </div>
    </div>
  </div>

</body>

</html>