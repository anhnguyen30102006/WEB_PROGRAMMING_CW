<?php
include '../includes/Session.php';
include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

$error = '';

if (isset($_POST['login'])) {
    try {
        $user = loginUser($pdo, $_POST['username'], $_POST['password']);
        
        // Set session variables
        $_SESSION['userid'] = $user['userid'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['usertype'] = 'user';
        
        header('location: user_home.php');
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}


include '../templates/user_login.html.php';
