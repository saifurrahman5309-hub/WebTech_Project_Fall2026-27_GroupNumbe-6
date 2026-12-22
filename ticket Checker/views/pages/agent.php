<?php
session_start();
require_once __DIR__ . "/../../model/db.php";
$conn = ticketDbConnection();

if (!isset($_SESSION["agent_id"])) {
    header("Location: Login.php");
    exit();
}

$agentName = htmlspecialchars($_SESSION["agent_name"] ?? "Ticket Agent");
$username  = htmlspecialchars($_SESSION["username"] ?? "");
$agentId   = intval($_SESSION["agent_id"]);

$bookings  = getAgentBookings($conn, $agentId);
$schedules = getAllSchedules($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Agent Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="portal-header">
        <div>
            <h1>Ticket Agent Dashboard</h1>
            <p>Welcome, <?php echo $agentName; ?> (<?php echo $username; ?>)</p>
        </div>
        <nav>
            <a href="agent.php" class="active">Dashboard</a>
            <a href="booking.php">Bookings</a>
            <a href="schedule.php">Schedules</a>
            <a href="verification.php">Verification</a>
            <a href="../../controller/logout.php">Logout</a>
        </nav>
    </header>

    <main class="container">
        <section class="card-grid" style="margin-bottom: 24px;">
            <div class="card">
                <h2>Ticket Booking</h2>
                <p>Issue new tickets and manage passenger bookings. Total bookings by you: <strong><?php echo count($bookings); ?></strong></p>
                <a href="booking.php" class="btn btn-primary">Open Booking</a>
            </div>
            <div class="card">
                <h2>Bus Schedules</h2>
                <p>Check active routes, departures, and seat availability. Active buses: <strong><?php echo count($schedules); ?></strong></p>
                <a href="schedule.php" class="btn btn-primary">View Schedules</a>
            </div>
            <div class="card">
                <h2>Ticket Verification</h2>
                <p>Verify passenger ticket codes before boarding.</p>
                <a href="verification.php" class="btn btn-primary">Verify Ticket</a>
            </div>
        </section>

        <section class="card">
            <h2>Recent Bookings</h2>
            <?php if (empty($bookings)): ?>
                <p>No bookings recorded yet. Click "Open Booking" to issue your first ticket.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Ticket Code</th>
                            <th>Passenger</th>
                            <th>Bus</th>
                            <th>Route</th>
                            <th>Seat</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($bookings, 0, 5) as $b): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($b["ticket_code"]); ?></strong></td>
                                <td><?php echo htmlspecialchars($b["passenger_name"]); ?></td>
                                <td><?php echo htmlspecialchars($b["bus_number"]); ?></td>
                                <td><?php echo htmlspecialchars($b["route"]); ?></td>
                                <td><?php echo htmlspecialchars($b["seat_number"]); ?></td>
                                <td><?php echo htmlspecialchars($b["travel_date"]); ?></td>
                                <td>
                                    <span class="badge <?php echo $b["status"] === "Verified" ? "badge-verified" : "badge-confirmed"; ?>">
                                        <?php echo htmlspecialchars($b["status"]); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>

    <script src="../js/agent.js"></script>
</body>
</html>
