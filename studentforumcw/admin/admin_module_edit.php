<?php
include '../includes/Session.php';
requireLogin('admin');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

$message = '';
$error = '';
$module = null;
$moduleid = isset($_GET['moduleid']) ? (int)$_GET['moduleid'] : 0;

// Get module info
if ($moduleid > 0) {
    try {
        $query = 'SELECT moduleid, modulecode, modulename, adminid FROM module WHERE moduleid = :moduleid';
        $result = query($pdo, $query, [':moduleid' => $moduleid]);
        $module = $result->fetch();
        
        if (!$module) {
            throw new Exception('Module not found.');
        }
        
        // Allow any logged-in admin to edit modules (ownership not enforced)
        // requireLogin('admin') above already ensures an admin is logged in,
        // but keep a defensive check in case session state is missing.
        if (!isset($_SESSION['adminid'])) {
            throw new Exception('Admin login required.');
        }
    } catch (Exception $e) {
        $error = 'Error fetching module: ' . $e->getMessage();
    }
}

// Handle module update
if (isset($_POST['update_module'])) {
    try {
        if (!$moduleid) {
            throw new Exception('Module ID is required.');
        }
        
        if (empty($_POST['modulecode']) || empty($_POST['modulename'])) {
            throw new Exception('Module code and name are required.');
        }
        
        updateModule($pdo, $moduleid, $_POST['modulecode'], $_POST['modulename']);
        $message = 'Module updated successfully!';
        
        // Refresh module data
        $query = 'SELECT moduleid, modulecode, modulename, adminid FROM module WHERE moduleid = :moduleid';
        $result = query($pdo, $query, [':moduleid' => $moduleid]);
        $module = $result->fetch();
    } catch (Exception $e) {
        $error = 'Error updating module: ' . $e->getMessage();
    }
}

$title = 'Edit Module';
ob_start();
include '../templates/admin_module_edit.html.php';
$output = ob_get_clean();

include '../templates/admin_layout.html.php';
?>
