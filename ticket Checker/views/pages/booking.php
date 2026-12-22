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
$bookings  = getAgentBookings($conn, intval($_SESSION["agent_id"]));

$success = $_SESSION["booking_success"] ?? "";
$error   = $_SESSION["booking_error"] ?? "";
unset($_SESSION["booking_success"], $_SESSION["booking_error"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Booking - Ticket Agent Portal</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="portal-header">
        <div>
            <h1>Ticket Booking</h1>
            <p>Welcome, <?php echo $agentName; ?> (<?php echo $username; ?>)</p>
        </div>
        <nav>
            <a href="agent.php">Dashboard</a>
            <a href="booking.php" class="active">Bookings</a>
            <a href="schedule.php">Schedules</a>
            <a href="verification.php">Verification</a>
            <a href="../../controller/logout.php">Logout</a>
        </nav>
    </header>

    <main class="container">
        <div class="card" style="margin-bottom: 24px;">
            <h2>Issue New Ticket</h2>
            <?php if ($success !== ""): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if ($error !== ""): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="../../controller/bookingController.php" method="POST">
                <div class="card-grid">
                    <div class="form-group">
                        <label for="passenger_name">Passenger Name</label>
                        <input type="text" id="passenger_name" name="passenger_name" required>
                    </div>
                    <div class="form-group">
                        <label for="passenger_phone">Passenger Phone</label>
                        <input type="text" id="passenger_phone" name="passenger_phone" required>
                    </div>
                    <div class="form-group">
                        <label for="bus_number">Select Bus</label>
                        <select id="bus_number" name="bus_number" required>
                            <option value="">-- Choose Bus --</option>
                            <?php foreach ($schedules as $s): ?>
                                <option value="<?php echo htmlspecialchars($s["bus_number"]); ?>"
                                        data-route="<?php echo htmlspecialchars($s["route_from"] . " - " . $s["route_to"]); ?>"
                                        data-fare="<?php echo htmlspecialchars($s["fare"]); ?>">
                                    <?php echo htmlspecialchars($s["bus_number"] . " | " . $s["route_from"] . " - " . $s["route_to"] . " (" . $s["departure_time"] . ")"); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="route">Route</label>
                        <input type="text" id="route" name="route" readonly required>
                    </div>
                    <div class="form-group">
                        <label for="seat_number">Seat Number</label>
                        <input type="text" id="seat_number" name="seat_number" placeholder="e.g., A1" required>
                    </div>
                    <div class="form-group">
                        <label for="travel_date">Travel Date</label>
                        <input type="date" id="travel_date" name="travel_date" required>
                    </div>
                    <div class="form-group">
                        <label for="fare">Fare (BDT)</label>
                        <input type="number" step="0.01" id="fare" name="fare" readonly required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Confirm Booking</button>
            </form>
        </div>

        <div class="card">
            <h2>All Your Bookings</h2>
            <table>
                <thead>
                    <tr>
                        <th>Ticket Code</th>
                        <th>Passenger</th>
                        <th>Phone</th>
                        <th>Bus</th>
                        <th>Route</th>
                        <th>Seat</th>
                        <th>Date</th>
                        <th>Fare</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($b["ticket_code"]); ?></strong></td>
                            <td><?php echo htmlspecialchars($b["passenger_name"]); ?></td>
                            <td><?php echo htmlspecialchars($b["passenger_phone"]); ?></td>
                            <td><?php echo htmlspecialchars($b["bus_number"]); ?></td>
                            <td><?php echo htmlspecialchars($b["route"]); ?></td>
                            <td><?php echo htmlspecialchars($b["seat_number"]); ?></td>
                            <td><?php echo htmlspecialchars($b["travel_date"]); ?></td>
                            <td><?php echo number_format($b["fare"], 2); ?></td>
                            <td>
                                <span class="badge <?php echo $b["status"] === "Verified" ? "badge-verified" : "badge-confirmed"; ?>">
                                    <?php echo htmlspecialchars($b["status"]); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="../js/booking.js"></script>
</body>
</html>
