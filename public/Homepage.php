<?php
require_once __DIR__ . '/../includes/bootstrap.php';


$stmt = $pdo->query("
    SELECT r.id, r.name, r.total_time_minutes, r.difficulty, AVG(rt.rating) AS avg_rating,r.img_url
    FROM recipes r
    LEFT JOIN ratings rt ON r.id = rt.recipe_id
    GROUP BY r.id
    ORDER BY r.created_at DESC
    LIMIT 5
");
$recipes = $stmt->fetchAll();

include __DIR__ . '/navbar.php';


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
        <h1>Welcome <?php echo $_SESSION['first_name'] ?? 'Guest'; ?></h1>

        <h2 style="display:block;text-align:center">Latest Recipes</h2>
        <div class="recipe-grid">
            <?php foreach ($recipes as $recipe): ?>
                <div class="recipe-card">
                    <img width="100%" height="100%" src="<?= $recipe['img_url'] ?>" alt="<?= $recipe['name'] ?>">
                    <h3><?= htmlspecialchars($recipe['name']) ?></h3>
                    <p>Difficulty: <?= $recipe['difficulty'] ?></p>
                    <p>Total Time: <?= $recipe['total_time_minutes'] ?> mins</p>
                    <p>Rating:
                        <?php
                        $avg = round($recipe['avg_rating'], 1);
                        if (!$avg) {
                            echo 'No ratings yet';
                        } else {
                            echo '<span class="rating-stars">';
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $avg ? '★' : '☆';
                            }
                            echo '</span>';
                            echo " ($avg)";
                        }
                        ?>
                    </p>
                    <a href="recipe.php?id=<?= $recipe['id'] ?>">View Recipe</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>

</html>