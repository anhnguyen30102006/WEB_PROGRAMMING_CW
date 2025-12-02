<?php
include '../includes/Session.php';
include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

$error = '';
$success = '';

if (isset($_POST['signup'])) {
    try {
        if (empty($_POST['username']) || empty($_POST['email']) || empty($_POST['password']) || empty($_POST['confirm_password'])) {
            throw new Exception('All fields are required.');
        }
        
        if ($_POST['password'] !== $_POST['confirm_password']) {
            throw new Exception('Passwords do not match.');
        }
        
        if (strlen($_POST['password']) < 6) {
            throw new Exception('Password must be at least 6 characters.');
        }
        
        $user = registerUser($pdo, $_POST['username'], $_POST['email'], $_POST['password']);
        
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


include '../templates/user_signup.html.php';
