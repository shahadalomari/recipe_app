<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        exit('Invalid request.');
    }

    $recipe_id = $_POST['recipe_id'] ?? null;
    $rating = $_POST['rating'] ?? null;

    if (!$recipe_id || !is_numeric($recipe_id) || !$rating || !in_array($rating, [1, 2, 3, 4, 5])) {
        exit('Invalid input.');
    }

    $stmt = $pdo->prepare("
        INSERT INTO ratings (user_id, recipe_id, rating)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE rating = VALUES(rating), updated_at = CURRENT_TIMESTAMP
    ");
    $stmt->execute([$_SESSION['user_id'], $recipe_id, $rating]);

    header("Location: recipe.php?id=$recipe_id");
    exit;
}
