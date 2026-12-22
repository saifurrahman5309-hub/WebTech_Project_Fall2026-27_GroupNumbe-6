<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: CustomerLogin.php");
    exit();
}
require_once __DIR__ . "/../../Model/db.php";
$db = new Database();
$user = $db->getUserById($_SESSION["user_id"]);
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Customer.css">
    <script src="../JS/Customer.js" defer></script>
    <title>My Profile</title>
</head>
<body>
    <div class="brand-hero">
        <img src="../../Images/logo.jpg" id="logo" alt="Bus Management Logo">
        <h1>Bus Management System</h1>
        <p>Manage Account Details</p>
    </div>

    <div class="main-content">
        <div class="admin-nav">
            <a href="CustomerRegistration.php">Registration</a>
            <a href="CustomerDashboard.php">Dashboard</a>
            <a href="CustomerBookTicket.php">Book Ticket</a>
            <a href="CustomerTickets.php">My Tickets</a>
            <a href="CustomerProfile.php" class="active">Profile</a>
            <a href="CustomerSupport.php">Support</a>
            <a href="../../Controller/LogoutController.php" class="nav-home">Logout</a>
        </div>

        <fieldset>
            <legend>Account Information</legend>
            <table class="form-layout">
                <tr><td>Full Name:</td><td>
                    <span id="NameView"><?php echo htmlspecialchars($user["name"] ?? ""); ?></span>
                    <input type="text" id="ProfileName" style="display:none;">
                    <p class="input-error" id="ProfileNameError"></p>
                </td></tr>
                <tr><td>Email Address:</td><td>
                    <span id="EmailView"><?php echo htmlspecialchars($user["email"] ?? ""); ?></span>
                    <input type="email" id="ProfileEmail" style="display:none;">
                    <p class="input-error" id="ProfileEmailError"></p>
                </td></tr>
                <tr><td>Mobile Number:</td><td>
                    <span id="PhoneView"><?php echo htmlspecialchars($user["phone"] ?? ""); ?></span>
                    <input type="text" id="ProfilePhone" style="display:none;">
                    <p class="input-error" id="ProfilePhoneError"></p>
                </td></tr>
                <tr><td>Date of Birth:</td><td><?php echo htmlspecialchars($user["dob"] ?? "-"); ?></td></tr>
                <tr><td>NID Number:</td><td><?php echo htmlspecialchars($user["nid"] ?? "-"); ?></td></tr>
                <tr><td>Present Address:</td><td>
                    <span id="AddressView"><?php echo htmlspecialchars($user["address"] ?? "-"); ?></span>
                    <input type="text" id="ProfileAddress" style="display:none;">
                    <p class="input-error" id="ProfileAddressError"></p>
                </td></tr>
            </table>
        </fieldset>

        <fieldset>
            <legend>Membership &amp; Rewards</legend>
            <table class="form-layout">
                <tr><td>Current Tier:</td><td><strong>Gold Member</strong></td></tr>
                <tr><td>Reward Points:</td><td>2,450 Points</td></tr>
                <tr><td>Total Trips Taken:</td><td>15</td></tr>
                <tr><td>Member Since:</td><td><?php echo date("F Y", strtotime($user["created_at"] ?? "now")); ?></td></tr>
            </table>
            <p id="ProfileResult"></p>
            <div class="form-buttons">
                <input type="button" id="EditBtn" value="Edit Profile Information" onclick="startEditProfile()">
                <input type="button" id="SaveBtn" value="Save Changes" onclick="saveProfile()" style="display:none;">
                <input type="button" id="CancelEditBtn" value="Cancel" onclick="cancelEditProfile()" style="display:none;">
            </div>
        </fieldset>
    </div>
    <div class="site-footer"><h5>Bus Management System &bull; Final Course Project</h5></div>
</body>
</html>