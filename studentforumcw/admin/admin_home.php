<?php
include '../includes/Session.php';
requireLogin('admin');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

try {
    $posts = allPosts($pdo);
    $title = 'All Posts - Admin Panel';
    $totalPosts = totalPosts($pdo);
    
    ob_start();
    include '../templates/admin_posts.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
