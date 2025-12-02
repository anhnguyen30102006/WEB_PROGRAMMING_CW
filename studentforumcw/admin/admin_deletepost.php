<?php
include '../includes/Session.php';
requireLogin('admin');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

try {
    if (!isset($_POST['postid'])) {
        throw new Exception('Post ID not provided.');
    }
    
    $post = getPost($pdo, $_POST['postid']);
    
    if (!$post) {
        throw new Exception('Post not found.');
    }
    
    // Delete the image if it exists
    if (!empty($post['postimage'])) {
        $imagePath = __DIR__ . '/../images/' . $post['postimage'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
    
    deletePost($pdo, $_POST['postid']);
    header('location: admin_home.php');
} catch (Exception $e) {
    $title = 'An error has occurred';
    $output = 'Error: ' . $e->getMessage();
    include '../templates/admin_layout.html.php';
}
