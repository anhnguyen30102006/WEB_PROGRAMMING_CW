<?php
include '../includes/Session.php';
requireLogin('user');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

try {
    if (!isset($_POST['postid'])) {
        throw new Exception('Post ID not provided.');
    }
    
    $post = getPost($pdo, $_POST['postid']);
    
    // Check if post belongs to current user
    if ($post['userid'] != $_SESSION['userid']) {
        throw new Exception('You can only delete your own posts.');
    }
    
    // Delete the image if it exists
    if (!empty($post['postimage'])) {
        $imagePath = __DIR__ . '/../images/' . $post['postimage'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
    
    deletePost($pdo, $_POST['postid']);
    header('location: user_myposts.php');
} catch (Exception $e) {
    $title = 'An error has occurred';
    $output = 'Error: ' . $e->getMessage();
    include '../templates/user_layout.html.php';
}
