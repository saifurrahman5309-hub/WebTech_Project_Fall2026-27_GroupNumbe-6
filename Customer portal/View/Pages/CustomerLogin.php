<?php
include __DIR__ . "/../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Customer.css">
    <title>Customer Login</title>
</head>
<body>
    <div class="brand-hero">
        <img src="../../Images/logo.jpg" id="logo" alt="Bus Management Logo">
        <h1>Bus Management System</h1>
        <p>Passenger Login Portal</p>
    </div>

    <div class="main-content">
        <div class="admin-nav">
            <a href="CustomerRegistration.php">Registration</a>
            <a href="CustomerLogin.php" class="active">Login</a>
            <a href="CustomerDashboard.php">Dashboard</a>
            <a href="CustomerBookTicket.php">Book Ticket</a>
            <a href="CustomerTickets.php">My Tickets</a>
            <a href="CustomerProfile.php">Profile</a>
            <a href="CustomerSupport.php">Support</a>
            <a href="../../../index.php" class="nav-home">← Portal Home</a>
        </div>

        <fieldset>
            <legend>Customer Login</legend>
            <form method="post" action="">
                <table class="form-layout">
                    <tr>
                        <td>Username:</td>
                        <td>
                            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>" placeholder="Enter your username">
                            <span class="error"><?php echo $UserNameError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td>Password:</td>
                        <td>
                            <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($Password); ?>" placeholder="Enter your password">
                            <span class="error"><?php echo $PasswordError; ?></span>
                        </td>
                    </tr>
                    <tr class="checkbox-row">
                        <td>Remember Me:</td>
                        <td>
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember" id="remember" <?php if($Remember) echo "checked"; ?>>
                                <span>Keep me logged in</span>
                            </label>
                        </td>
                    </tr>
                </table>
                <p class="error"><?php echo $Message; ?></p>
                <div class="form-buttons">
                    <input type="submit" id="submit" value="Log In">
                </div>
            </form>
            <p style="margin-top:15px;">Don't have an account? <a href="CustomerRegistration.php" style="color:#7c3aed; font-weight:bold;">Register</a></p>
        </fieldset>
    </div>
    <div class="site-footer"><h5>Bus Management System &bull; Final Course Project</h5></div>
</body>
</html>