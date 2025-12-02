<?php
include '../includes/Session.php';
include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

$error = '';

if (isset($_POST['login'])) {
    try {
        $admin = loginAdmin($pdo, $_POST['adminname'], $_POST['password']);
        
        // Set session variables
        $_SESSION['adminid'] = $admin['adminid'];
        $_SESSION['adminname'] = $admin['adminname'];
        $_SESSION['usertype'] = 'admin';
        
        header('location: admin_home.php');
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}


include '../templates/admin_login.html.php';
