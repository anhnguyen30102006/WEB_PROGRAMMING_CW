<?php
include '../includes/Session.php';
requireLogin('user');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

$message = '';
$error = '';

if (isset($_POST['send_email'])) {
    try {
        if (empty($_POST['emailtitle']) || empty($_POST['emailcontent'])) {
            throw new Exception('Email title and content are required.');
        }
        
        sendEmail($pdo, $_SESSION['userid'], $_POST['emailtitle'], $_POST['emailcontent']);
        $message = 'Email sent successfully!';
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

$title = 'Send Email to Admin';
ob_start();
include '../templates/user_mailing.html.php';
$output = ob_get_clean();

include '../templates/user_layout.html.php';
