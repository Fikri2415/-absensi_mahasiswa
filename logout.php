<?php
require_once 'config.php';

if (isLoggedIn()) {
    // Log activity
    $pdo->prepare("INSERT INTO log_activity (user_id, activity) VALUES (?, 'Logout')")->execute([$_SESSION['user_id']]);
}

session_destroy();
redirect('login.php');
?>