<?php
include '../includes/Session.php';
requireLogin('admin');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

$message = '';
$error = '';
$admin = null;

// Get admin info
try {
    $query = 'SELECT adminid, adminname, adminemail FROM admin WHERE adminid = :adminid';
    $result = query($pdo, $query, [':adminid' => $_SESSION['adminid']]);
    $admin = $result->fetch();
} catch (Exception $e) {
    $error = 'Failed to fetch admin info: ' . $e->getMessage();
}

// Handle profile update
if (isset($_POST['update_profile'])) {
    try {
        if (empty($_POST['adminname']) || empty($_POST['adminemail'])) {
            throw new Exception('Admin name and email are required.');
        }
        
        updateAdmin($pdo, $_SESSION['adminid'], $_POST['adminname'], $_POST['adminemail']);
        $_SESSION['adminname'] = $_POST['adminname'];
        $message = 'Profile updated successfully!';
        
        // Refresh admin data
        $query = 'SELECT adminid, adminname, adminemail FROM admin WHERE adminid = :adminid';
        $result = query($pdo, $query, [':adminid' => $_SESSION['adminid']]);
        $admin = $result->fetch();
    } catch (Exception $e) {
        $error = 'Error updating profile: ' . $e->getMessage();
    }
}

// Handle password change
if (isset($_POST['update_password'])) {
    try {
        if (empty($_POST['current_password']) || empty($_POST['new_password']) || empty($_POST['confirm_password'])) {
            throw new Exception('All password fields are required.');
        }
        
        if ($_POST['new_password'] !== $_POST['confirm_password']) {
            throw new Exception('New passwords do not match.');
        }
        
        if (strlen($_POST['new_password']) < 6) {
            throw new Exception('Password must be at least 6 characters.');
        }
        
        // Verify current password
        $query = 'SELECT adminpassword FROM admin WHERE adminid = :adminid';
        $result = query($pdo, $query, [':adminid' => $_SESSION['adminid']]);
        $adminPass = $result->fetch();
        
        if (!password_verify($_POST['current_password'], $adminPass['adminpassword'])) {
            throw new Exception('Current password is incorrect.');
        }
        
        updateAdminPassword($pdo, $_SESSION['adminid'], $_POST['new_password']);
        $message = 'Password changed successfully!';
    } catch (Exception $e) {
        $error = 'Error changing password: ' . $e->getMessage();
    }
}

$title = 'Admin Profile';
ob_start();
include '../templates/admin_profile.html.php';
$output = ob_get_clean();

include '../templates/admin_layout.html.php';
?>
