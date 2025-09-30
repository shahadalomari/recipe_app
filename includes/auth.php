<?php
function current_user_id() {
  return $_SESSION['user_id'] ?? null;
}
function require_login() {
  if (!current_user_id()) {
    header('Location: /recipe-app/public/login.php');
    exit;
  }
}
