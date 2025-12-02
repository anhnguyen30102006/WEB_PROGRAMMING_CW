<?php
include '../includes/Session.php';
requireLogin('admin');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

try {
    if (!isset($_GET['emailid']) || empty($_GET['emailid'])) {
        header('location: admin_mailbox.php');
        exit;
    }
    
    $email = getEmailById($pdo, $_GET['emailid']);
    
    if (!$email) {
        header('location: admin_mailbox.php');
        exit;
    }
    
    $title = 'View Email - Admin Panel';
    
    ob_start();
    include '../templates/admin_mailbox_view.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
?>
