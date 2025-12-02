<?php
include '../includes/Session.php';
requireLogin('user');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

try {
    $userid = $_SESSION['userid'];
    $posts = getUserPosts($pdo, $userid);
    $title = 'My Posts';
    $totalPosts = count($posts);
    
    ob_start();
    include '../templates/user_myposts.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/user_layout.html.php';
