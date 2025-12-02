<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../posts.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <title>User Login</title>
</head>
<body>
    <header>
        <div style="text-align: center;">
        <h1>UOG GLOBAL STUDENT FORUM</h1>
    </header>
    <nav>
        <ul>
        </ul>
    </nav>
    <main>
        <div style="max-width: 400px; margin: 2em auto; padding: 2em; border: 1px solid #ccc; border-radius: 5px;">
    <h2>User Login</h2>
    
    <?php if ($error): ?>
        <div style="padding: 1em; border: 1px solid red; background-color: lightyellow; color: red; margin-bottom: 1em;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
    
    <form method="post">
        <div style="margin-bottom: 1em;">
            <label for="username" style="display: block; margin-bottom: 0.3em;">Username:</label>
            <input type="text" id="username" name="username" required style="width: 100%; padding: 0.5em; box-sizing: border-box;">
        </div>
        
        <div style="margin-bottom: 1em;">
            <label for="password" style="display: block; margin-bottom: 0.3em;">Password:</label>
            <input type="password" id="password" name="password" required style="width: 100%; padding: 0.5em; box-sizing: border-box;">
        </div>
        
        <input type="submit" name="login" value="Login" style="width: 100%; padding: 0.7em; background-color: #0066cc; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 1em;">
    </form>
    
    <p style="text-align: center; margin-top: 1.5em;">
        Don't have an account? <a href="usersignup.php">Sign up here</a>
    </p>
    
    <p style="text-align: center; margin-top: 1em;">
        <a href="../index.php">Back to Home</a>
    </p>
</div>
    </main>
    <footer>&copy; UOGSFDB 2025</footer>
</body>
</html>
