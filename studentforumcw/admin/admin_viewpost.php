<?php
include '../includes/Session.php';
requireLogin('admin');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

try {
    if (!isset($_GET['id'])) {
        header('location: admin_home.php');
        exit;
    }

    $post = getPostWithDetails($pdo, $_GET['id']);
    
    if (!$post) {
        throw new Exception('Post not found.');
    }

    $title = htmlspecialchars($post['postquestion'], ENT_QUOTES, 'UTF-8');
    ob_start();
    include '../templates/admin_viewpost.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
} catch (Exception $e) {
    $title = 'An error has occurred';
    $output = 'Error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
?>
