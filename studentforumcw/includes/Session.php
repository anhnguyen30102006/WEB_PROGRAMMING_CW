<?php
// Start session with security settings
session_start();

// Set session timeout (30 minutes)
$timeout = 1800; // 30 minutes in seconds

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    // Session expired
    session_unset();
    session_destroy();
    header('location: ../index.php');
    exit;
}

$_SESSION['last_activity'] = time();

// Function to check if user is logged in
function isUserLoggedIn() {
    return isset($_SESSION['userid']) && isset($_SESSION['usertype']) && $_SESSION['usertype'] === 'user';
}

// Function to check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['adminid']) && isset($_SESSION['usertype']) && $_SESSION['usertype'] === 'admin';
}

// Function to get current user ID
function getCurrentUserId() {
    return $_SESSION['userid'] ?? null;
}

// Function to get current admin ID
function getCurrentAdminId() {
    return $_SESSION['adminid'] ?? null;
}

// Function to redirect if not logged in (with specific role)
function requireLogin($role = 'user') {
    if ($role === 'user' && !isUserLoggedIn()) {
        header('location: ../index.php');
        exit;
    }
    if ($role === 'admin' && !isAdminLoggedIn()) {
        header('location: ../index.php');
        exit;
    }
}
