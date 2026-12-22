<?php
session_start();
if (isset($_SESSION["agent_id"])) {
    header("Location: agent.php");
    exit();
}
$rememberedUser = htmlspecialchars($_COOKIE["remember_user"] ?? "");
$loginError = $_SESSION["login_error"] ?? "";
$successMsg = $_SESSION["success_msg"] ?? "";
unset($_SESSION["login_error"], $_SESSION["success_msg"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Agent Login - Bus Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <h1>Ticket Agent Login</h1>
            <p class="subtitle">Sign in to manage bus bookings, schedules, and tickets.</p>

            <?php if ($loginError !== ""): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($loginError); ?></div>
            <?php endif; ?>

            <?php if ($successMsg !== ""): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($successMsg); ?></div>
            <?php endif; ?>

            <form action="../../controller/loginController.php" method="POST">
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" value="<?php echo $rememberedUser; ?>" placeholder="Enter username or email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required>
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" id="remember" name="remember" <?php echo $rememberedUser !== "" ? "checked" : ""; ?>>
                    <label for="remember">Remember username</label>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
            </form>

            <div class="auth-footer">
                Don't have an account? <a href="Registration.php">Register as Ticket Agent</a>
            </div>
        </div>
    </div>
</body>
</html>
