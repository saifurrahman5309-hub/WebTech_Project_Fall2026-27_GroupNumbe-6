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
$schedules = getAllSchedules($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Schedules - Ticket Agent Portal</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="portal-header">
        <div>
            <h1>Bus Schedules</h1>
            <p>Welcome, <?php echo $agentName; ?> (<?php echo $username; ?>)</p>
        </div>
        <nav>
            <a href="agent.php">Dashboard</a>
            <a href="booking.php">Bookings</a>
            <a href="schedule.php" class="active">Schedules</a>
            <a href="verification.php">Verification</a>
            <a href="../../controller/logout.php">Logout</a>
        </nav>
    </header>

    <main class="container">
        <div class="card">
            <h2>Active Bus Routes</h2>
            <div class="form-group" style="max-width: 320px; margin-top: 12px;">
                <input type="text" id="searchSchedule" onkeyup="filterSchedules()" placeholder="Search bus or route...">
            </div>

            <table id="scheduleTable">
                <thead>
                    <tr>
                        <th>Bus Number</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Departure Time</th>
                        <th>Available Seats</th>
                        <th>Total Seats</th>
                        <th>Fare (BDT)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schedules as $s): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($s["bus_number"]); ?></strong></td>
                            <td><?php echo htmlspecialchars($s["route_from"]); ?></td>
                            <td><?php echo htmlspecialchars($s["route_to"]); ?></td>
                            <td><?php echo htmlspecialchars($s["departure_time"]); ?></td>
                            <td><?php echo intval($s["available_seats"]); ?></td>
                            <td><?php echo intval($s["total_seats"]); ?></td>
                            <td><?php echo number_format($s["fare"], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="../js/schedule.js"></script>
</body>
</html>
