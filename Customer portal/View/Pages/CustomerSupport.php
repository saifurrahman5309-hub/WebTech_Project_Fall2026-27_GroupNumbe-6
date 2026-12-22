<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: CustomerLogin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Customer.css">
    <script src="../JS/Customer.js" defer></script>
    <title>Customer Support</title>
</head>
<body>
    <div class="brand-hero">
        <img src="../../Images/logo.jpg" id="logo" alt="Bus Management Logo">
        <h1>Bus Management System</h1>
        <p>Help &amp; Support Center</p>
    </div>

    <div class="main-content">
        <div class="admin-nav">
            <a href="CustomerRegistration.php">Registration</a>
            <a href="CustomerDashboard.php">Dashboard</a>
            <a href="CustomerBookTicket.php">Book Ticket</a>
            <a href="CustomerTickets.php">My Tickets</a>
            <a href="CustomerProfile.php">Profile</a>
            <a href="CustomerSupport.php" class="active">Support</a>
            <a href="../../Controller/LogoutController.php" class="nav-home">Logout</a>
        </div>

        <fieldset>
            <legend>Contact Customer Service</legend>
            <table class="form-layout">
                <tr><td>Customer Hotline:</td><td>16222 (Available 24/7)</td></tr>
                <tr><td>Email Support:</td><td>support@busmanagementsystem.com</td></tr>
                <tr><td>WhatsApp Support:</td><td>+880 1700-000000</td></tr>
                <tr><td>Head Office:</td><td>123 Transit Avenue, Motijheel, Dhaka 1000</td></tr>
            </table>
        </fieldset>

        <fieldset>
            <legend>Send Us a Message</legend>
            <form onsubmit="return validateSupportForm()" novalidate>
                <table class="form-layout">
                    <tr><td>Your Name:</td><td>
                        <input type="text" id="SupportName" placeholder="Enter your full name">
                        <p class="input-error" id="SupportNameError"></p>
                    </td></tr>
                    <tr><td>Email Address:</td><td>
                        <input type="email" id="SupportEmail" placeholder="e.g. name@example.com">
                        <p class="input-error" id="SupportEmailError"></p>
                    </td></tr>
                    <tr><td>Issue Type:</td><td>
                        <select id="IssueType">
                            <option value="">-- Select Issue --</option>
                            <option value="Booking Issue">Booking Issue</option>
                            <option value="Refund Request">Refund Request</option>
                            <option value="Seat Change">Seat Change</option>
                            <option value="Lost Luggage">Lost Luggage</option>
                            <option value="Other">Other</option>
                        </select>
                        <p class="input-error" id="IssueTypeError"></p>
                    </td></tr>
                    <tr><td>Message:</td><td>
                        <textarea id="SupportMessage" rows="4" placeholder="Describe your issue (10 to 300 characters)"></textarea>
                        <p class="input-error" id="SupportMessageError"></p>
                    </td></tr>
                </table>
                <p id="ResultText"></p>
                <div class="form-buttons">
                    <input type="submit" id="SendBtn" value="Send Message">
                    <input type="reset" id="ResetBtn" value="Clear Form">
                </div>
            </form>
        </fieldset>

        <fieldset>
            <legend>Frequently Asked Questions (FAQs)</legend>
            <table class="data-table">
                <tr><td class="faq-q" onclick="toggleFaq(this)">+ How do I cancel a ticket?</td></tr>
                <tr style="display: none;"><td>Go to "My Tickets", find your booking, and click the "Cancel" button. Refunds are processed within 3-5 business days.</td></tr>

                <tr><td class="faq-q" onclick="toggleFaq(this)">+ Can I change my seat after booking?</td></tr>
                <tr style="display: none;"><td>Yes, you can change your seat up to 2 hours before departure, subject to availability.</td></tr>

                <tr><td class="faq-q" onclick="toggleFaq(this)">+ What is the luggage policy?</td></tr>
                <tr style="display: none;"><td>Each passenger can carry up to 20kg of luggage for free. Additional luggage will be charged separately.</td></tr>

                <tr><td class="faq-q" onclick="toggleFaq(this)">+ How long does a refund take?</td></tr>
                <tr style="display: none;"><td>Refunds are typically processed within 3-5 business days to your original payment method.</td></tr>
            </table>
        </fieldset>
    </div>
    <div class="site-footer"><h5>Bus Management System &bull; Final Course Project</h5></div>
</body>
</html>