<?php
session_start();
if (isset($_SESSION["agent_id"])) {
    header("Location: agent.php");
    exit();
}
$regErrors = $_SESSION["reg_errors"] ?? [];
unset($_SESSION["reg_errors"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Agent Registration - Bus Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <h1>Agent Registration</h1>
            <p class="subtitle">Create a new ticket agent account.</p>

            <?php if (!empty($regErrors)): ?>
                <div class="alert alert-error">
                    <ul style="margin-left: 18px;">
                        <?php foreach ($regErrors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="../../controller/registrationController.php" method="POST">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" placeholder="01XXXXXXXXX" required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="At least 6 characters" required>
                </div>

                <button type="submit" class="btn btn-primary">Register</button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="Login.php">Login here</a>
            </div>
        </div>
    </div>
</body>
</html>
