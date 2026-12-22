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
                        <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" placeholder="Enter your password">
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
                    <a class="portal-home-link" href="../../../index.php">&larr; Back to Portal Home</a>
                </p>
            </div>
        </div>

        <div class="site-footer">
            <h5>Bus Management System &bull; Final Course Project</h5>
        </div>
    </body>
</html>
