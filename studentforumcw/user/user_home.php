<?php
include '../includes/Session.php';
requireLogin('user');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

try {
    $posts = allPosts($pdo);
    $title = 'Question List';
    $totalPosts = totalPosts($pdo);
    
    ob_start();
    include '../templates/user_posts.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/user_layout.html.php';
