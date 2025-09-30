<?php
require_once __DIR__ . '/../includes/bootstrap.php';
include __DIR__ . '/navbar.php';

$recipe_id = $_GET['id'] ?? null;

if (!$recipe_id || !is_numeric($recipe_id)) {
    exit('Invalid recipe ID.');
}


$stmt = $pdo->prepare("
    SELECT r.*, AVG(rt.rating) AS avg_rating
    FROM recipes r
    LEFT JOIN ratings rt ON r.id = rt.recipe_id
    WHERE r.id = ?
    GROUP BY r.id
");
$stmt->execute([$recipe_id]);
$recipe = $stmt->fetch();

if (!$recipe) {
    exit('Recipe not found.');
}


$catStmt = $pdo->prepare("
    SELECT c.name 
    FROM categories c
    JOIN recipe_categories rc ON c.id = rc.category_id
    WHERE rc.recipe_id = ?
");
$catStmt->execute([$recipe_id]);
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);


$ingStmt = $pdo->prepare("
    SELECT ingredient_name, amount, unit, position
    FROM ingredients
    WHERE recipe_id = ?
    ORDER BY position ASC
");
$ingStmt->execute([$recipe_id]);
$ingredients = $ingStmt->fetchAll();


$stepStmt = $pdo->prepare("
    SELECT description, time_minutes, position
    FROM steps
    WHERE recipe_id = ?
    ORDER BY position ASC
");
$stepStmt->execute([$recipe_id]);
$steps = $stepStmt->fetchAll();


$is_favorite = false;
if (isset($_SESSION['user_id'])) {
    $favStmt = $pdo->prepare("SELECT 1 FROM favourites WHERE user_id = ? AND recipe_id = ?");
    $favStmt->execute([$_SESSION['user_id'], $recipe_id]);
    $is_favorite = $favStmt->fetch() ? true : false;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= h($recipe['name']) ?> - Recipe</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1><?= h($recipe['name']) ?></h1>
        <p>Difficulty: <?= h($recipe['difficulty']) ?></p>
        <p>Total Time: <?= h($recipe['total_time_minutes']) ?> mins</p>
        <p>Rating: <?= round($recipe['avg_rating'], 1) ?: 'No ratings yet' ?></p>

        <p>Categories: <?= implode(', ', array_map('h', $categories)) ?></p>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form action="favourites.php" method="POST">
                <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="recipe_id" value="<?= h($recipe_id) ?>">
                <button type="submit" name="action" value="<?= $is_favorite ? 'remove' : 'add' ?>">
                    <?= $is_favorite ? 'Remove from Favorites' : 'Add to Favorites' ?>
                </button>
            </form>
        <?php endif; ?>


        <h2>Ingredients</h2>
        <ul>
            <?php foreach ($ingredients as $ing): ?>
                <li>
                    <?= h($ing['ingredient_name']) ?>
                    <?= $ing['amount'] ? h($ing['amount']) : '' ?>
                    <?= $ing['unit'] ? h($ing['unit']) : '' ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <h2>Steps</h2>
        <ol>
            <?php foreach ($steps as $step): ?>
                <li>
                    <?= h($step['description']) ?>
                    <?= $step['time_minutes'] ? '(' . h($step['time_minutes']) . ' mins)' : '' ?>
                </li>
            <?php endforeach; ?>
        </ol>

      
        <?php if (isset($_SESSION['user_id'])): ?>
            <h3>Rate this recipe</h3>
            <form action="rating.php" method="POST">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="recipe_id" value="<?= $recipe_id ?>">
                <select name="rating" required>
                    <option value="">-- Select Rating --</option>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select>
                <button type="submit">Submit Rating</button>
            </form>
        <?php endif; ?>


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
    </div>
</body>

</html>