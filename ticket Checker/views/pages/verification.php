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
$ticket = null;
$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = strtoupper(trim($_POST["ticket_code"] ?? ""));
    if ($code === "") {
        $error = "Please enter a ticket code.";
    } else {
        $ticket = findBookingByCode($conn, $code);
        if (!$ticket) {
            $error = "No ticket found with code: " . $code;
        } elseif (isset($_POST["mark_verified"]) && $ticket["status"] !== "Verified") {
            $stmt = $conn->prepare("UPDATE agent_bookings SET status = 'Verified' WHERE ticket_code = ?");
            $stmt->bind_param("s", $code);
            $stmt->execute();
            $stmt->close();
            $ticket["status"] = "Verified";
            $message = "Ticket " . $code . " has been verified for boarding.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Verification - Ticket Agent Portal</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="portal-header">
        <div>
            <h1>Ticket Verification</h1>
            <p>Welcome, <?php echo $agentName; ?> (<?php echo $username; ?>)</p>
        </div>
        <nav>
            <a href="agent.php">Dashboard</a>
            <a href="booking.php">Bookings</a>
            <a href="schedule.php">Schedules</a>
            <a href="verification.php" class="active">Verification</a>
            <a href="../../controller/logout.php">Logout</a>
        </nav>
    </header>

    <main class="container">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h2>Verify Passenger Ticket</h2>
            <?php if ($error !== ""): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($message !== ""): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="ticket_code">Ticket Code</label>
                    <input type="text" id="ticket_code" name="ticket_code" placeholder="e.g., TKT-A1B2C3" value="<?php echo htmlspecialchars($_POST["ticket_code"] ?? ""); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Search Ticket</button>
            </form>

            <?php if ($ticket): ?>
                <div style="margin-top: 22px; padding-top: 18px; border-top: 1px solid #e2e8f0;">
                    <p><strong>Ticket Code:</strong> <?php echo htmlspecialchars($ticket["ticket_code"]); ?></p>
                    <p><strong>Passenger:</strong> <?php echo htmlspecialchars($ticket["passenger_name"]); ?> (<?php echo htmlspecialchars($ticket["passenger_phone"]); ?>)</p>
                    <p><strong>Bus / Route:</strong> <?php echo htmlspecialchars($ticket["bus_number"] . " | " . $ticket["route"]); ?></p>
                    <p><strong>Seat / Date:</strong> <?php echo htmlspecialchars($ticket["seat_number"] . " | " . $ticket["travel_date"]); ?></p>
                    <p><strong>Status:</strong>
                        <span class="badge <?php echo $ticket["status"] === "Verified" ? "badge-verified" : "badge-confirmed"; ?>">
                            <?php echo htmlspecialchars($ticket["status"]); ?>
                        </span>
                    </p>

                    <?php if ($ticket["status"] !== "Verified"): ?>
                        <form method="POST" style="margin-top: 14px;">
                            <input type="hidden" name="ticket_code" value="<?php echo htmlspecialchars($ticket["ticket_code"]); ?>">
                            <button type="submit" name="mark_verified" class="btn btn-primary">Mark as Verified</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="../js/verification.js"></script>
</body>
</html>
