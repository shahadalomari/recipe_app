<?php
require_once __DIR__ . '/../includes/bootstrap.php';


$stmt = $pdo->query("
    SELECT r.id, r.name, r.total_time_minutes, r.difficulty, AVG(rt.rating) AS avg_rating
    FROM recipes r
    LEFT JOIN ratings rt ON r.id = rt.recipe_id
    GROUP BY r.id
    ORDER BY r.created_at DESC
    LIMIT 5
");
$recipes = $stmt->fetchAll();

include __DIR__ . '/navbar.php';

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
    <title>Recipe App - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
   <h2 style="    text-align: center;
    display: block;">My Favorite Recipes</h2>
    <?php if (!empty($favorites)): ?>
        <div class="recipe-grid">
            <?php foreach ($favorites as $recipe): ?>
                <div class="recipe-card">
                    <h3><?= h($recipe['name']) ?></h3>
                    <p>Difficulty: <?= h($recipe['difficulty']) ?></p>
                    <p>Total Time: <?= h($recipe['total_time_minutes']) ?> mins</p>
                    
                    <a href="recipe.php?id=<?= $recipe['id'] ?>">View Recipe</a>
                    <form action="navigate.php" method="POST">
                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="recipe_id" value="<?= $recipe['id'] ?>">
                        <button type="submit" name="action" value="remove">Remove from Favorites</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>You have no favorite recipes yet.</p>
    <?php endif; ?>
    </div>
</div>

</body>
</html>
