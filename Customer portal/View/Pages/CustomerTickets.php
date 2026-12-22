<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: CustomerLogin.php");
    exit();
}
require_once __DIR__ . "/../../Model/db.php";
$db = new Database();
$tickets = $db->getTicketsByCustomer($_SESSION["user_id"]);
$active = array_filter($tickets, function($t){ return $t["status"] === "Confirmed" || $t["status"] === "Pending"; });
$past = array_filter($tickets, function($t){ return $t["status"] === "Completed" || $t["status"] === "Cancelled"; });
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Customer.css">
    <script src="../JS/Customer.js" defer></script>
    <title>My Tickets</title>
</head>
<body>
    <div class="brand-hero">
        <img src="../../Images/logo.jpg" id="logo" alt="Bus Management Logo">
        <h1>Bus Management System</h1>
        <p>Manage Your Tickets</p>
    </div>

    <div class="main-content">
        <div class="admin-nav">
            <a href="CustomerRegistration.php">Registration</a>
            <a href="CustomerDashboard.php">Dashboard</a>
            <a href="CustomerBookTicket.php">Book Ticket</a>
            <a href="CustomerTickets.php" class="active">My Tickets</a>
            <a href="CustomerProfile.php">Profile</a>
            <a href="CustomerSupport.php">Support</a>
            <a href="../../Controller/LogoutController.php" class="nav-home">Logout</a>
        </div>

        <fieldset>
            <legend>Active Bookings</legend>
            <p id="TicketResult"></p>
            <?php if (count($active) === 0): ?>
                <p style="text-align:center;">No active bookings.</p>
            <?php else: ?>
            <table class="data-table">
                <tr><th>Ticket #</th><th>Route</th><th>Date</th><th>Seat</th><th>Fare</th><th>Action</th></tr>
                <?php foreach ($active as $t): ?>
                <tr>
                    <td><?php echo htmlspecialchars($t["ticket_no"]); ?></td>
                    <td><?php echo htmlspecialchars($t["from_city"]); ?> → <?php echo htmlspecialchars($t["to_city"]); ?></td>
                    <td><?php echo htmlspecialchars($t["travel_date"]); ?></td>
                    <td><?php echo htmlspecialchars($t["seat_no"]); ?></td>
                    <td><?php echo htmlspecialchars($t["fare"]); ?> BDT</td>
                    <td>
                        <button type="button" class="btn-cancel" onclick="cancelTicket(this, <?php echo $t['id']; ?>)">Cancel</button>
                        <button type="button" class="btn-download" onclick="downloadTicket(this)">Download</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php endif; ?>
        </fieldset>

        <fieldset>
            <legend>Past Bookings</legend>
            <?php if (count($past) === 0): ?>
                <p style="text-align:center;">No past bookings.</p>
            <?php else: ?>
            <table class="data-table">
                <tr><th>Ticket #</th><th>Route</th><th>Date</th><th>Seat</th><th>Status</th></tr>
                <?php foreach ($past as $t): ?>
                <tr>
                    <td><?php echo htmlspecialchars($t["ticket_no"]); ?></td>
                    <td><?php echo htmlspecialchars($t["from_city"]); ?> → <?php echo htmlspecialchars($t["to_city"]); ?></td>
                    <td><?php echo htmlspecialchars($t["travel_date"]); ?></td>
                    <td><?php echo htmlspecialchars($t["seat_no"]); ?></td>
                    <td><span class="status-completed"><?php echo htmlspecialchars($t["status"]); ?></span></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php endif; ?>
        </fieldset>
    </div>
    <div class="site-footer"><h5>Bus Management System &bull; Final Course Project</h5></div>
</body>
</html>