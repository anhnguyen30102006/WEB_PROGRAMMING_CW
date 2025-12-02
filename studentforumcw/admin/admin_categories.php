<?php
include '../includes/Session.php';
requireLogin('admin');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

$message = '';
$error = '';

// Handle adding module
if (isset($_POST['add_module'])) {
    try {
        if (empty($_POST['modulename']) || empty($_POST['modulecode'])) {
            throw new Exception('Module code and name are required.');
            
        }
        // sanitize modulecode and modulename minimally
        $modulecode = trim($_POST['modulecode']);
        $modulename = trim($_POST['modulename']);
        // Pass the current admin's ID to satisfy the FK constraint
        addModule($pdo, $modulecode, $modulename, $_SESSION['adminid']);
        $message = 'Module added successfully!';
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Handle deleting module
if (isset($_POST['delete_module'])) {
    try {
        if (empty($_POST['moduleid'])) {
            throw new Exception('Module ID not provided.');
        }
        deleteModule($pdo, $_POST['moduleid']);
        $message = 'Module deleted successfully!';
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Handle deleting user
if (isset($_POST['delete_user'])) {
    try {
        if (empty($_POST['userid'])) {
            throw new Exception('User ID not provided.');
        }
        deleteUser($pdo, $_POST['userid']);
        $message = 'User deleted successfully!';
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

$modules = allModules($pdo);
$users = allUsers($pdo);
$title = 'Categories Management';

ob_start();
include '../templates/admin_categories.html.php';
$output = ob_get_clean();

include '../templates/admin_layout.html.php';
