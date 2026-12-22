<?php
require_once __DIR__ . "/../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Log In Page - Bus Management System</title>
        <link rel="stylesheet" href="../Design/Design.css">
        <script src="../JS/password-toggle.js" defer></script>
    </head>
    <body>
        <div class="brand-hero">
            <img src="../Images/logo.jpg" id="logo" alt="Bus Management Logo">
            <h1>Bus Management System</h1>
            <p>Inter-City Rapid Transit &amp; Operations Network</p>
        </div>

        <div class="auth-wrap">
            <div class="auth-card">
                <h2>Log In Page</h2>
                <p class="auth-subtitle">Welcome back — please enter your username and password.</p>

                <?php if ($Message != "") { ?>
                    <p class="auth-message <?php echo (strpos($Message, "Invalid") !== false) ? "error-msg" : "success-msg"; ?>">
                        <?php echo htmlspecialchars($Message); ?>
                    </p>
                <?php } ?>

                <form method="post" action="">
                    <div class="form-group">
                        <label for="username">UserName</label>
                        <input type="text" class="form-control" id="username" name="username" autocomplete="username" placeholder="Enter your username" value="<?php echo htmlspecialchars($UserName); ?>">
                        <span class="error">
                            <?php echo $UserNameError; ?>
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-wrap">
                            <input type="password" class="form-control password-input" id="password" name="password" autocomplete="current-password" placeholder="Enter your password">
                            <button type="button" class="password-toggle" aria-label="Show password" aria-pressed="false"><svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg><svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg></button>
                        </div>
                        <span class="error">
                            <?php echo $PasswordError; ?>
                        </span>
                    </div>

                    <div class="checkbox-row">
                        <input type="checkbox" name="remember" id="remember" <?php if ($Remember) echo "checked"; ?>>
                        <label for="remember">Remember Me</label>
                    </div>

                    <input type="submit" id="submit" value="LogIn">
                </form>

                <p class="auth-switch">Don't have an account <a href="Registration.php">Register</a></p>
                <p class="auth-switch">
                    <a class="portal-home-link" href="../../../index.html">&larr; Back to Portal Home</a>
                </p>
            </div>
        </div>

        <div class="site-footer">
            <h5>Bus Management System &bull; Final Course Project</h5>
        </div>
    </body>
</html>
