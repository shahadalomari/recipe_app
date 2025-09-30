<?php
require_once __DIR__ . '/../includes/bootstrap.php';
include __DIR__ . '/navbar.php';

$errors = [];
$results = [];


$catStmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $catStmt->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $name = trim($_GET['name'] ?? '');
    $difficulty = $_GET['difficulty'] ?? '';
    $category_id = $_GET['category'] ?? '';
    $ingredient = trim($_GET['ingredient'] ?? '');


    $sql = "
        SELECT DISTINCT r.id, r.name, r.total_time_minutes, r.difficulty, AVG(rt.rating) AS avg_rating,r.img_url
        FROM recipes r
        LEFT JOIN ratings rt ON r.id = rt.recipe_id
        LEFT JOIN recipe_categories rc ON r.id = rc.recipe_id
        LEFT JOIN ingredients i ON r.id = i.recipe_id
        WHERE 1
    ";

    $params = [];

    // Filters
    if ($name !== '') {
        $sql .= " AND r.name LIKE ?";
        $params[] = "%$name%";
    }
    if ($difficulty !== '') {
        $sql .= " AND r.difficulty = ?";
        $params[] = $difficulty;
    }
    if ($category_id !== '') {
        $sql .= " AND rc.category_id = ?";
        $params[] = $category_id;
    }
    if ($ingredient !== '') {
        $sql .= " AND i.ingredient_name LIKE ?";
        $params[] = "%$ingredient%";
    }

    $sql .= " GROUP BY r.id ORDER BY r.name ASC LIMIT 50";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Search Recipes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Search Recipes</h1>

        <form class="search-form" method="GET" action="search.php" class="search-form">
            <input type="text" name="name" placeholder="Recipe name" value="<?= h($_GET['name'] ?? '') ?>">
            <input type="text" name="ingredient" placeholder="Ingredient" value="<?= h($_GET['ingredient'] ?? '') ?>">

            <select name="difficulty">
                <option value="">-- Difficulty --</option>
                <option value="easy" <?= ($_GET['difficulty'] ?? '') === 'easy' ? 'selected' : '' ?>>Easy</option>
                <option value="medium" <?= ($_GET['difficulty'] ?? '') === 'medium' ? 'selected' : '' ?>>Medium</option>
                <option value="hard" <?= ($_GET['difficulty'] ?? '') === 'hard' ? 'selected' : '' ?>>Hard</option>
            </select>

            <select name="category">
                <option value="">-- Category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($_GET['category'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                        <?= h($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Search</button>
        </form>

        <?php if (!empty($results)): ?>
            <h2>Search Results (<?= count($results) ?>)</h2>
            <div class="recipe-grid">
                <?php foreach ($results as $recipe): ?>
                    <div class="recipe-card">
                        <img width="100%" height="100%" src="<?= $recipe['img_url'] ?>" alt="<?= $recipe['name'] ?>">
                        <h3><?= h($recipe['name']) ?></h3>
                        <p>Difficulty: <?= h($recipe['difficulty']) ?></p>
                        <p>Total Time: <?= h($recipe['total_time_minutes']) ?> mins</p>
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
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'GET'): ?>
            <p>No recipes found matching your criteria.</p>
        <?php endif; ?>
    </div>
</body>

</html>