<?php
include '../includes/Session.php';
requireLogin('user');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

try {
    if (isset($_POST['postquestion'])) {
        updatePost($pdo, $_POST['postid'], $_POST['postquestion'], $_POST['postcontent']);
        header('location: user_myposts.php');
        exit;
        
    } else {
        if (!isset($_GET['postid'])) {
            throw new Exception('Post ID not provided.');
        }
        
        $post = getPost($pdo, $_GET['postid']);
        
        // Check if post belongs to current user
        if ($post['userid'] != $_SESSION['userid']) {
            throw new Exception('You can only edit your own posts.');
        }
        
        $title = 'Edit Post';
        ob_start();
        include '../templates/user_editpost.html.php';
        $output = ob_get_clean();
    } 
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Error editing post: ' . $e->getMessage();
} catch (Exception $e) {
    $title = 'An error has occurred';
    $output = 'Error: ' . $e->getMessage();
}

include '../templates/user_layout.html.php';
