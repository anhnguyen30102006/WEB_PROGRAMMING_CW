<?php
include '../includes/Session.php';
requireLogin('user');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

$error = '';

// Handle delete with password confirmation
if (isset($_POST['confirm_delete'])) {
    try {
        if (empty($_POST['password'])) {
            throw new Exception('Password is required to delete your account.');
        }
        
        // Verify password
        $query = 'SELECT userpassword FROM user WHERE userid = :userid';
        $result = query($pdo, $query, [':userid' => $_SESSION['userid']]);
        $userPass = $result->fetch();
        
        if (!password_verify($_POST['password'], $userPass['userpassword'])) {
            throw new Exception('Password is incorrect.');
        }
        
        // Delete user and all associated data
        deleteUser($pdo, $_SESSION['userid']);
        
        // Destroy session and redirect
        session_destroy();
        header('Location: ../index.php?deleted=1');
        exit();
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

$title = 'Delete Account';
ob_start();
include '../templates/user_delete_account.html.php';
$output = ob_get_clean();

include '../templates/user_layout.html.php';
?>
