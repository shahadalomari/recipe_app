<!-- <?php

?>
<nav>
  <div class="menu-toggle" id="menu-toggle">&#9776;</div>
  <ul id="nav-links">
    <li><a href="Homepage.php">Home</a></li>
    <li><a href="search.php">Search Recipes</a></li>
    <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="account.php">Account</a></li>
        <li><a href="favourite.php">Favorite</a></li>
        <li class="logout"><a href="logout.php">Logout</a></li>
    <?php else: ?>
        <li><a href="/register.php">Register</a></li>
        <li><a href="login.php">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>


<script>
  const toggle = document.getElementById('menu-toggle');
  const navLinks = document.getElementById('nav-links');

  toggle.addEventListener('click', () => {
    navLinks.classList.toggle('show');
  });
</script> -->

<?php
// Your PHP session or logic here
// session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Your Website</title>
  <link rel="stylesheet" href="style.css">  <!-- <-- Link your CSS here -->
</head>
<body>

<nav>
  <div class="menu-toggle" id="menu-toggle">&#9776;</div>
  <ul id="nav-links">
    <li><a href="Homepage.php">Home</a></li>
    <li><a href="search.php">Search Recipes</a></li>
    <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="account.php">Account</a></li>
        <li><a href="favourite.php">Favorite</a></li>
        <li class="logout"><a href="logout.php">Logout</a></li>
    <?php else: ?>
        <li><a href="/register.php">Register</a></li>
        <li><a href="login.php">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>

<script>
  const toggle = document.getElementById('menu-toggle');
  const navLinks = document.getElementById('nav-links');

  toggle.addEventListener('click', () => {
    navLinks.classList.toggle('show');
  });
</script>

</body>
</html>
