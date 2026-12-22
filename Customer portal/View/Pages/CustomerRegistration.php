<?php
include __DIR__ . "/../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Customer.css">
    <title>Customer Registration</title>
</head>
<body>
    <div class="brand-hero">
        <img src="../../Images/logo.jpg" id="logo" alt="Bus Management Logo">
        <h1>Bus Management System</h1>
        <p>Passenger Registration Portal</p>
    </div>

    <div class="main-content">
        <div class="admin-nav">
            <a href="CustomerRegistration.php" class="active">Registration</a>
            <a href="CustomerLogin.php">Login</a>
            <a href="CustomerDashboard.php">Dashboard</a>
            <a href="CustomerBookTicket.php">Book Ticket</a>
            <a href="CustomerTickets.php">My Tickets</a>
            <a href="CustomerProfile.php">Profile</a>
            <a href="CustomerSupport.php">Support</a>
            <a href="../../../index.php" class="nav-home">← Portal Home</a>
        </div>

        <form method="post" action="">
            <fieldset>
                <legend>Personal Information</legend>
                <table class="form-layout">
                    <tr><td>Full Name:</td><td>
                        <input type="text" id="Name" name="Name" value="<?php echo htmlspecialchars($Name); ?>" placeholder="Enter full name">
                        <span class="error"><?php echo $NameError; ?></span>
                    </td></tr>
                    <tr><td>Email Address:</td><td>
                        <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>" placeholder="e.g. name@example.com">
                        <span class="error"><?php echo $EmailError; ?></span>
                    </td></tr>
                    <tr><td>Mobile Contact:</td><td>
                        <input type="tel" id="Phone" name="Phone" value="<?php echo htmlspecialchars($Phone); ?>" placeholder="e.g. 01712345678">
                        <span class="error"><?php echo $PhoneError; ?></span>
                    </td></tr>
                    <tr><td>Gender:</td><td>
                        <label class="choice-label"><input type="radio" name="gender" value="Male" <?php if($Gender=="Male") echo "checked"; ?>> Male</label>
                        <label class="choice-label"><input type="radio" name="gender" value="Female" <?php if($Gender=="Female") echo "checked"; ?>> Female</label>
                        <label class="choice-label"><input type="radio" name="gender" value="Other" <?php if($Gender=="Other") echo "checked"; ?>> Other</label>
                        <span class="error"><?php echo $GenderError; ?></span>
                    </td></tr>
                    <tr><td>Date of Birth:</td><td>
                        <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($DOB); ?>">
                        <span class="error"><?php echo $DOBError; ?></span>
                    </td></tr>
                    <tr><td>NID Number:</td><td>
                        <input type="text" id="nid" name="nid" value="<?php echo htmlspecialchars($NID); ?>" placeholder="10 digit NID">
                        <span class="error"><?php echo $NIDError; ?></span>
                    </td></tr>
                    <tr><td>Present Address:</td><td>
                        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($Address); ?>" placeholder="Enter your full address">
                        <span class="error"><?php echo $AddressError; ?></span>
                    </td></tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Account Details</legend>
                <table class="form-layout">
                    <tr><td>Username:</td><td>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>" oninput="checkUser()" placeholder="4 - 20 characters">
                        <span id="userresponse" class="error"><?php echo $UserNameError; ?></span>
                    </td></tr>
                    <tr><td>Password:</td><td>
                        <input type="password" id="Password" name="password" placeholder="Strong@S123">
                        <span class="error"><?php echo $PasswordError; ?></span>
                    </td></tr>
                    <tr><td>Confirm Password:</td><td>
                        <input type="password" id="ConfirmPassword" name="confirm_password" placeholder="Re-enter password">
                        <span class="error"><?php echo $ConfirmError; ?></span>
                    </td></tr>
                </table>
            </fieldset>

            <div class="form-buttons">
                <input type="submit" id="submit" value="Register Customer">
                <input type="reset" id="reset" value="Clear Form">
            </div>
        </form>

        <p style="margin-top:15px; text-align:center;">
            Already have an account? <a href="CustomerLogin.php" style="color:#7c3aed; font-weight:bold;">Login</a>
        </p>
    </div>
    <div class="site-footer"><h5>Bus Management System &bull; Final Course Project</h5></div>
    <script src="../JS/checkUser.js"></script>
</body>
</html>