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
    $action = $_POST['action'] ?? '';

    if (!$recipe_id || !is_numeric($recipe_id)) {
        exit('Invalid recipe ID.');
    }

    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT IGNORE INTO favourites (user_id, recipe_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $recipe_id]);
    } elseif ($action === 'remove') {
        $stmt = $pdo->prepare("DELETE FROM favourites WHERE user_id = ? AND recipe_id = ?");
        $stmt->execute([$_SESSION['user_id'], $recipe_id]);
    }
    header("Location: favourite.php?id=$recipe_id");
    exit;
}
