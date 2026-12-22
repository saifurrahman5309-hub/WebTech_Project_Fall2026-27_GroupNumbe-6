<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: CustomerLogin.php");
    exit();
}
require_once __DIR__ . "/../../Model/db.php";
$db = new Database();
$tickets = $db->getTicketsByCustomer($_SESSION["user_id"]);
$upcoming = array_filter($tickets, function($t){ return $t["status"] === "Confirmed" || $t["status"] === "Pending"; });
$completed = array_filter($tickets, function($t){ return $t["status"] === "Completed"; });
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Customer.css">
    <title>Customer Dashboard</title>
</head>
<body>
    <div class="brand-hero">
        <img src="../../Images/logo.jpg" id="logo" alt="Bus Management Logo">
        <h1>Bus Management System</h1>
        <p>Passenger Services Dashboard</p>
    </div>

    <div class="main-content">
        <div class="admin-nav">
            <a href="CustomerRegistration.php">Registration</a>
            <a href="CustomerDashboard.php" class="active">Dashboard</a>
            <a href="CustomerBookTicket.php">Book Ticket</a>
            <a href="CustomerTickets.php">My Tickets</a>
            <a href="CustomerProfile.php">Profile</a>
            <a href="CustomerSupport.php">Support</a>
            <a href="../../Controller/LogoutController.php" class="nav-home">Logout</a>
        </div>

        <div class="stats-grid">
            <div class="stat-box"><h2><?php echo count($upcoming); ?></h2><p>Upcoming Trips</p></div>
            <div class="stat-box"><h2><?php echo count($completed); ?></h2><p>Completed Trips</p></div>
            <div class="stat-box"><h2>$120.50</h2><p>Wallet Balance</p></div>
            <div class="stat-box"><h2>2,450</h2><p>Reward Points</p></div>
        </div>

        <fieldset>
            <legend>Upcoming Journey Details</legend>
            <?php if (count($upcoming) === 0): ?>
                <p style="text-align:center;">No upcoming trips. <a href="CustomerBookTicket.php" style="color:#7c3aed; font-weight:bold;">Book a ticket now!</a></p>
            <?php else: ?>
            <table class="data-table">
                <tr><th>Ticket #</th><th>Route</th><th>Date</th><th>Departure</th><th>Seat</th><th>Status</th></tr>
                <?php foreach ($upcoming as $t): ?>
                <tr>
                    <td><?php echo htmlspecialchars($t["ticket_no"]); ?></td>
                    <td><?php echo htmlspecialchars($t["from_city"]); ?> → <?php echo htmlspecialchars($t["to_city"]); ?></td>
                    <td><?php echo htmlspecialchars($t["travel_date"]); ?></td>
                    <td><?php echo htmlspecialchars($t["departure_time"]); ?></td>
                    <td><?php echo htmlspecialchars($t["seat_no"]); ?></td>
                    <td><span class="status-confirmed"><?php echo htmlspecialchars($t["status"]); ?></span></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php endif; ?>
        </fieldset>

        <fieldset>
            <legend>Recent Wallet Transactions</legend>
            <table class="data-table">
                <tr><th>Date</th><th>Transaction ID</th><th>Description</th><th>Amount</th><th>Status</th></tr>
                <tr><td>Nov 20, 2025</td><td>TXN-88912</td><td>Ticket Purchase</td><td class="amount-neg">-$25.00</td><td>Completed</td></tr>
                <tr><td>Nov 15, 2025</td><td>TXN-88103</td><td>Wallet Top-up via bKash</td><td class="amount-pos">+$50.00</td><td>Completed</td></tr>
            </table>
        </fieldset>
    </div>
    <div class="site-footer"><h5>Bus Management System &bull; Final Course Project</h5></div>
</body>
</html>