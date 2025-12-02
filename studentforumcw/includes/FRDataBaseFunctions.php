<?php
function totalPosts($pdo){
    $query = query($pdo,'SELECT COUNT(*) FROM post');
    $row = $query->fetch();
    return $row[0];
}

function query($pdo,$sql, $parameters = []){
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}

function getPost($pdo, $postid) {
    $parameters = [':postid' => $postid];
    $query = query($pdo,'SELECT * FROM post WHERE postid = :postid', $parameters);
    return $query->fetch();
}

function getPostWithDetails($pdo, $postid) {
    $parameters = [':postid' => $postid];
    $query = query($pdo, 'SELECT postid, postquestion, postcontent, postdate, postimage, username, useremail, modulecode, modulename FROM post
    INNER JOIN user ON post.userid = user.userid
    LEFT JOIN module ON post.moduleid = module.moduleid
    WHERE postid = :postid', $parameters);
    return $query->fetch();
}

function updatePost($pdo, $postid, $postquestion, $postcontent) {
    // We added postcontent to the SQL query and parameters
    $query = 'UPDATE post SET postquestion = :postquestion, postcontent = :postcontent WHERE postid = :postid';
    $parameters = [
        ':postquestion' => $postquestion, 
        ':postcontent' => $postcontent,
        ':postid' => $postid
    ];
    query($pdo, $query, $parameters);
}

function deletePost($pdo,$postid) {
    $parameters = [':postid'=>$postid];
    query($pdo, 'DELETE FROM post WHERE postid = :postid', $parameters);
}

function insertPost($pdo, $postquestion, $postcontent, $userid, $moduleid, $postimage = null) {
    // Insert a post with optional image . Module must be provided.
    $query = 'INSERT INTO post (postquestion, postcontent, postdate, postimage, userid, moduleid)
     VALUES (:postquestion, :postcontent, CURDATE(), :postimage, :userid, :moduleid)';
    $parameters = [
        ':postquestion' => $postquestion,
        ':postcontent' => $postcontent,
        ':postimage' => $postimage,
        ':userid' => $userid,
        ':moduleid' => $moduleid];
    query($pdo, $query, $parameters);
}

##USER FUNCTIONS##
function allUsers($pdo) {
    $users = query($pdo, 'SELECT * FROM user');
    return $users->fetchAll();
}

function getUserByUsername($pdo, $username) {
    $parameters = [':username' => $username];
    $result = query($pdo, 'SELECT * FROM user WHERE username = :username', $parameters);
    return $result->fetch();
}

function registerUser($pdo, $username, $email, $password) {
    // Check if username or email already exists
    $existingUser = query($pdo, 'SELECT userid FROM user WHERE username = :username OR useremail = :email', 
        [':username' => $username, ':email' => $email]);
    if ($existingUser->fetch()) {
        throw new Exception('Username or email already exists.');
    }
    
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $query = 'INSERT INTO user (username, useremail, userpassword) VALUES (:username, :email, :password)';
    $parameters = [':username' => $username, ':email' => $email, ':password' => $hashedPassword];
    query($pdo, $query, $parameters);
    
    // Get the newly created user
    return getUserByUsername($pdo, $username);
}

function loginUser($pdo, $username, $password) {
    $user = getUserByUsername($pdo, $username);
    if (!$user) {
        throw new Exception('Username not found.');
    }
    
    if (!password_verify($password, $user['userpassword'])) {
        throw new Exception('Password is incorrect.');
    }
    
    return $user;
}

function updateUser($pdo, $userid, $username, $email) {
    // Update user's username and email
    $query = 'UPDATE user SET username = :username, useremail = :email WHERE userid = :userid';
    $parameters = [':username' => $username, ':email' => $email, ':userid' => $userid];
    query($pdo, $query, $parameters);
}

function updateUserPassword($pdo, $userid, $newPassword) {
    // Update user's password
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
    $query = 'UPDATE user SET userpassword = :password WHERE userid = :userid';
    $parameters = [':password' => $hashedPassword, ':userid' => $userid];
    query($pdo, $query, $parameters);
}

function deleteUser($pdo, $userid) {
    // First delete all posts by this user
    query($pdo, 'DELETE FROM post WHERE userid = :userid', [':userid' => $userid]);
    // Delete all emails from this user
    query($pdo, 'DELETE FROM email WHERE userid = :userid', [':userid' => $userid]);
    // Delete the user
    query($pdo, 'DELETE FROM user WHERE userid = :userid', [':userid' => $userid]);
}


function getUserPosts($pdo, $userid) {
    $parameters = [':userid' => $userid];
    $posts = query($pdo, 'SELECT postid, postquestion, postdate, postimage, username, useremail, modulename 
    FROM post
    INNER JOIN user ON post.userid = user.userid
    LEFT JOIN module ON post.moduleid = module.moduleid
    WHERE post.userid = :userid
    ORDER BY postdate DESC', $parameters);
    return $posts->fetchAll();
}

##MODULE FUNCTIONS##
function allModules($pdo) {
    $modules = query($pdo, 'SELECT moduleid, modulecode, modulename, adminid FROM module');
    return $modules->fetchAll();
}

function addModule($pdo, $modulecode, $modulename, $adminid) {
    // Insert a module with code, name, and adminid (required for FK constraint).
    $query = 'INSERT INTO module (modulecode, modulename, adminid) VALUES (:modulecode, :modulename, :adminid)';
    $parameters = [':modulecode' => $modulecode, ':modulename' => $modulename, ':adminid' => $adminid];
    query($pdo, $query, $parameters);
}

function deleteModule($pdo, $moduleid) {
    // Rely on the database foreign key behavior for posts when a module is removed.
    // If you set the post.moduleid FK to ON DELETE SET NULL then posts will remain
    // and their moduleid will become NULL. If you prefer cascading deletes, set
    // the FK to ON DELETE CASCADE. Here we only delete the module row itself.
    query($pdo, 'DELETE FROM module WHERE moduleid = :moduleid', [':moduleid' => $moduleid]);
}

function updateModule($pdo, $moduleid, $modulecode, $modulename) {
    $query = 'UPDATE module SET modulecode = :modulecode, modulename = :modulename WHERE moduleid = :moduleid';
    $parameters = [':modulecode' => $modulecode, ':modulename' => $modulename, ':moduleid' => $moduleid];
    query($pdo, $query, $parameters);
}

##ADMIN FUNCTIONS##
function getAdminByUsername($pdo, $username) {
    $parameters = [':username' => $username];
    $result = query($pdo, 'SELECT * FROM admin WHERE adminname = :username', $parameters);
    return $result->fetch();
}

function registerAdmin($pdo, $adminname, $email, $password) {
    // Check if admin username or email already exists
    $existingAdmin = query($pdo, 'SELECT adminid FROM admin WHERE adminname = :adminname OR adminemail = :email', 
        [':adminname' => $adminname, ':email' => $email]);
    if ($existingAdmin->fetch()) {
        throw new Exception('Admin username or email already exists.');
    }
    
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $query = 'INSERT INTO admin (adminname, adminemail, adminpassword) VALUES (:adminname, :email, :password)';
    $parameters = [':adminname' => $adminname, ':email' => $email, ':password' => $hashedPassword];
    query($pdo, $query, $parameters);
    
    return getAdminByUsername($pdo, $adminname);
}

function loginAdmin($pdo, $adminname, $password) {
    $admin = getAdminByUsername($pdo, $adminname);
    if (!$admin) {
        throw new Exception('Admin username not found.');
    }
    
    if (!password_verify($password, $admin['adminpassword'])) {
        throw new Exception('Password is incorrect.');
    }
    
    return $admin;
}

function updateAdmin($pdo, $adminid, $adminname, $email) {
    // Update admin's adminname and email
    $query = 'UPDATE admin SET adminname = :adminname, adminemail = :email WHERE adminid = :adminid';
    $parameters = [':adminname' => $adminname, ':email' => $email, ':adminid' => $adminid];
    query($pdo, $query, $parameters);
}

function updateAdminPassword($pdo, $adminid, $newPassword) {
    // Update admin's password
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
    $query = 'UPDATE admin SET adminpassword = :password WHERE adminid = :adminid';
    $parameters = [':password' => $hashedPassword, ':adminid' => $adminid];
    query($pdo, $query, $parameters);
}

##EMAIL FUNCTIONS##
function sendEmail($pdo, $userid, $emailtitle, $emailcontent) {
    
    
    $query = 'INSERT INTO email (emailtitle, emailcontent, emaildate, userid) 
    VALUES (:emailtitle, :emailcontent, CURDATE(), :userid)';
    $parameters = [
        ':emailtitle' => $emailtitle,
        ':emailcontent' => $emailcontent,
        ':userid' => $userid,
    ];
    query($pdo, $query, $parameters);
}

function getAllEmails($pdo) {
    $emails = query($pdo, 'SELECT emailid, emailtitle, emaildate, username, useremail FROM email
    INNER JOIN user ON email.userid = user.userid
    ORDER BY emaildate DESC');
    return $emails->fetchAll();
}

function getEmailById($pdo, $emailid) {
    $parameters = [':emailid' => $emailid];
    $email = query($pdo, 'SELECT emailid, emailtitle, emailcontent, emaildate, username, useremail FROM email
    INNER JOIN user ON email.userid = user.userid
    WHERE emailid = :emailid', $parameters);
    return $email->fetch();
}

function allPosts($pdo) {
    $posts = query($pdo, 'SELECT postid, postquestion, postdate, postimage, username, useremail, modulecode, modulename FROM post
    INNER JOIN user ON post.userid = user.userid
    LEFT JOIN module ON post.moduleid = module.moduleid
    ORDER BY postdate DESC');
    return $posts->fetchAll();
}