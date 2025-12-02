<?php
include '../includes/Session.php';
requireLogin('user');

include '../includes/FRDatabaseConnection.php';
include '../includes/FRDataBaseFunctions.php';

if (isset($_POST['postquestion'])) {
    try {
        // Handle image upload (optional)
        $imageFilename = null;
        if (isset($_FILES['postimage']) && $_FILES['postimage']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['postimage']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('File upload error.');
            }
            // Basic MIME check
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['postimage']['tmp_name']);
            finfo_close($finfo);

            $allowed = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($mime, $allowed, true)) {
                throw new Exception('Only JPG, PNG and GIF images are allowed.');
            }

            // Create a safe unique filename
            $ext = pathinfo($_FILES['postimage']['name'], PATHINFO_EXTENSION);
            $basename = bin2hex(random_bytes(8));
            $imageFilename = $basename . '.' . $ext;

            // Move uploaded file to the images folder
            $target = __DIR__ . '/../images/' . $imageFilename;
            if (!move_uploaded_file($_FILES['postimage']['tmp_name'], $target)) {
                throw new Exception('Failed to move uploaded file.');
            }
        }

        // Require module selection because the database `post.moduleid` is NOT NULL
        if (empty($_POST['modules'])) {
            throw new Exception('Module selection is required.');
        }
        $moduleid = (int) $_POST['modules'];

        // Insert post with current user ID
        insertPost($pdo, $_POST['postquestion'], $_POST['postcontent'], $_SESSION['userid'], $moduleid, $imageFilename);
        header('location: user_myposts.php');
        exit;
        
    } catch (Exception $e) {
        $title = 'An error has occurred';
        $output = 'Error: ' . $e->getMessage();
    }
} else {
    $modules = allModules($pdo);
    $title = 'Add a new post';
    ob_start();
    include '../templates/user_addpost.html.php';
    $output = ob_get_clean();
}

include '../templates/user_layout.html.php';
