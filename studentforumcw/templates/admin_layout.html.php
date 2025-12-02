<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" href="../posts.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
        <title><?=$title?></title>
</head>
<body>
    <header id= "admin" >
        <h1>UOG STUDENT FORUM - ADMIN DASHBOARD</h1></header>
    <nav>
        <ul>
            <li><a href="admin_home.php">Home</a></li>
            <li><a href="admin_categories.php">Categories Management</a></li>
            <li><a href="admin_mailbox.php">Mailbox</a></li>
            <li><a href="admin_profile.php">My Profile</a></li>
            <li style="float: right;"><a href="admin_logout.php">Logout</a></li>
            <li style="float: right;"><span style="color: white; padding: 1em;">Welcome, <?= htmlspecialchars($_SESSION['adminname'], ENT_QUOTES, 'UTF-8') ?></span></li>
</ul>
</nav>
<main>
    <?=$output?>
</main>
<footer>&copy; UOGSFDB 2025</footer>
</body>
</html>