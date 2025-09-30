<!DOCTYPE html>
<html lang="en-GB">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Sets the page title: use $pageTitle if defined, otherwise fall back to 'Homepage' -->
  <img src="public/Uni_logo.svg" alt="University Logo" style="height:60px;"> 
  <title>Recipe Web Application | <?php echo $pageTitle ?? 'Homepage'; ?></title>
</head>

<body>
  <a href="#main" class="skip-to-main-link">Skip to main content</a>

  <header>
    <h1>Recipe Web Application</h1>
    <nav>
      <ul>
        <!-- Homepage link: add aria-current="page" if the current page is 'home' -->
        <li><a href="index.php" <?php if ($page === 'home') echo 'aria-current="page"'; ?>>Homepage</a></li>

        <!-- Search page link: add aria-current="page" if $page is 'search' to indicate it is the current page -->
        <li><a href="search.php" <?php if ($page === 'search') echo 'aria-current="page"'; ?>>Search</a></li>

        <!-- Recipes page link: add aria-current="page" if $page is 'recipes' to indicate it is the current page -->
        <li><a href="recipes.php" <?php if ($page === 'recipes') echo 'aria-current="page"'; ?>>Recipes</a></li>

        <?php if (!empty($_SESSION['user'])): ?>
          <!-- If a user is logged in, show account and logout options -->
          <li><a href="public/account.php">My account</a></li>
          <li><a href="public/logout.php">Log out</a></li>
        <?php else: ?>
          <!-- If no user is logged in, show login and register options -->
          <li><a href="public/login.php">Log in</a></li>
          <li><a href="public/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <main>
    <section>
      <article></article>
    </section>
    <aside>
      <?php if (!empty($latestRecipes)): ?>
        <!-- Show this block only if there are recipes in $latestRecipes -->
        <h3>Latest Recipes</h3>
        <ul>
          <?php foreach ($latestRecipes as $recipe): ?>
            <!-- Loop through each recipe and create a link to its details page -->
            <li>
              <a href="recipe.php?id=<?php echo urlencode($recipe['id']); ?>">
                <!-- Escape output to prevent Cross-Site Scripting (XSS) -->
                <?php echo htmlspecialchars($recipe['title']); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <!-- Fallback if no recipes are available -->
        <p>No recent recipes.</p>
      <?php endif; ?>
    </aside>
  </main>

  <footer class="site-footer">
    <p class="copyright">&copy; <?php echo date('Y'); ?> Recipe Web Application</p> <!-- Outputs the current year dynamically -->
    <nav> <!-- This is in case we need to add links to the Footer -->
      <ul>
        <li><a href="page.html">Page</a></li>
      </ul>
    </nav>
  </footer>
</body>

</html>
