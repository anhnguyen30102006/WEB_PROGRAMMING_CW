<?php
session_start();

// If already logged in, redirect to appropriate dashboard
if (isset($_SESSION['userid']) && $_SESSION['usertype'] === 'user') {
    header('location: user/user_home.php');
    exit;
}
if (isset($_SESSION['adminid']) && $_SESSION['usertype'] === 'admin') {
    header('location: admin/admin_home.php');
    exit;
}


include 'templates/index.html.php';
