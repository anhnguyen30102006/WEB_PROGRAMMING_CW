<?php
include '../includes/Session.php';
requireLogin('user');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

$message = '';
$error = '';
$user = null;

// Get user info
try {
    $query = 'SELECT userid, username, useremail FROM user WHERE userid = :userid';
    $result = query($pdo, $query, [':userid' => $_SESSION['userid']]);
    $user = $result->fetch();
} catch (Exception $e) {
    $error = 'Failed to fetch user info: ' . $e->getMessage();
}

// Handle profile update
if (isset($_POST['update_profile'])) {
    try {
        if (empty($_POST['username']) || empty($_POST['email'])) {
            throw new Exception('Username and email are required.');
        }
        
        updateUser($pdo, $_SESSION['userid'], $_POST['username'], $_POST['email']);
        $_SESSION['username'] = $_POST['username'];
        $message = 'Profile updated successfully!';
        
        // Refresh user data
        $query = 'SELECT userid, username, useremail FROM user WHERE userid = :userid';
        $result = query($pdo, $query, [':userid' => $_SESSION['userid']]);
        $user = $result->fetch();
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
        $currentUser = getPost($pdo, $_SESSION['userid']);
        $query = 'SELECT userpassword FROM user WHERE userid = :userid';
        $result = query($pdo, $query, [':userid' => $_SESSION['userid']]);
        $userPass = $result->fetch();
        
        if (!password_verify($_POST['current_password'], $userPass['userpassword'])) {
            throw new Exception('Current password is incorrect.');
        }
        
        updateUserPassword($pdo, $_SESSION['userid'], $_POST['new_password']);
        $message = 'Password changed successfully!';
    } catch (Exception $e) {
        $error = 'Error changing password: ' . $e->getMessage();
    }
}

$title = 'My Profile';
ob_start();
include '../templates/user_profile.html.php';
$output = ob_get_clean();

include '../templates/user_layout.html.php';
?>
