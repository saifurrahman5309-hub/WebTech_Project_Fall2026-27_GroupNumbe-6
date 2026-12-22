<?php
require_once __DIR__ . "/../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration - Bus Management System</title>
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
                <h2>Registration Page</h2>
                <p class="auth-subtitle">Create your account to access the Bus Management System.</p>

                <form method="post" action="">
                    <div class="form-group">
                        <label for="Name">Name</label>
                        <input type="text" class="form-control" id="Name" name="Name" autocomplete="name" placeholder="Enter your full name" value="<?php echo htmlspecialchars($Name); ?>">
                        <span class="error">
                            <?php echo $NameError; ?>
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="Phone">Phone</label>
                        <input type="tel" class="form-control" id="Phone" name="Phone" autocomplete="tel" inputmode="tel" placeholder="e.g. 01712345678" value="<?php echo htmlspecialchars($Phone); ?>">
                        <span class="error">
                            <?php echo $PhoneError; ?>
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="Email">Email</label>
                        <input type="email" class="form-control" id="Email" name="Email" autocomplete="email" placeholder="name@example.com" value="<?php echo htmlspecialchars($Email); ?>">
                        <span class="error">
                            <?php echo $EmailError; ?>
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" autocomplete="username" placeholder="4-20 letters, numbers or underscore" value="<?php echo htmlspecialchars($UserName); ?>" oninput="checkUser()">
                        <span id="userresponse" class="error">
                            <?php echo $UserNameError; ?>
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="Password">Password</label>
                        <input type="password" class="form-control" id="Password" name="password" autocomplete="new-password" placeholder="Min. 8 characters with upper, lower, number &amp; symbol">
                        <span class="error">
                            <?php echo $PasswordError; ?>
                        </span>
                    </div>

                    <input type="submit" id="submit" value="Register">
                </form>

                <p class="auth-switch">Already have an account <a href="Login.php">Login</a></p>
                <p class="auth-switch">
                    <a class="portal-home-link" href="../../../index.php">&larr; Back to Portal Home</a>
                </p>
            </div>
        </div>

        <div class="site-footer">
            <h5>Bus Management System &bull; Final Course Project</h5>
        </div>
    </body>
    <script src="../JS/checkUser.js"></script>
</html>
