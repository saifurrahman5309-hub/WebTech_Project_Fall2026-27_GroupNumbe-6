<?php
session_start();
require_once __DIR__ . "/../model/db.php";
$conn = ticketDbConnection();

if (!isset($_SESSION["agent_id"])) {
    header("Location: ../views/pages/Login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $passengerName  = trim($_POST["passenger_name"] ?? "");
    $passengerPhone = trim($_POST["passenger_phone"] ?? "");
    $busNumber      = trim($_POST["bus_number"] ?? "");
    $route          = trim($_POST["route"] ?? "");
    $seatNumber     = trim($_POST["seat_number"] ?? "");
    $travelDate     = trim($_POST["travel_date"] ?? "");
    $fare           = floatval($_POST["fare"] ?? 0);
    $agentId        = intval($_SESSION["agent_id"]);

    if ($passengerName === "" || $passengerPhone === "" || $busNumber === "" || $seatNumber === "" || $travelDate === "") {
        $_SESSION["booking_error"] = "All booking fields are required.";
        header("Location: ../views/pages/booking.php");
        exit();
    }

    $ticketCode = "TKT-" . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));

    $stmt = $conn->prepare("INSERT INTO agent_bookings (ticket_code, passenger_name, passenger_phone, bus_number, route, seat_number, travel_date, fare, status, agent_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed', ?)");
    $stmt->bind_param("sssssssdi", $ticketCode, $passengerName, $passengerPhone, $busNumber, $route, $seatNumber, $travelDate, $fare, $agentId);

    if ($stmt->execute()) {
        $agentBookingId = $conn->insert_id;
        $upd = $conn->prepare("UPDATE agent_schedules SET available_seats = GREATEST(available_seats - 1, 0) WHERE bus_number = ?");
        $upd->bind_param("s", $busNumber);
        $upd->execute();
        $upd->close();

        $departureTime = "09:00";
        foreach (getAllSchedules($conn) as $sch) {
            if ($sch["bus_number"] === $busNumber) { $departureTime = $sch["departure_time"]; break; }
        }
        $syncDb = new Database();
        $syncDb->syncTicketBookingToAdmin($agentBookingId, $passengerName, $passengerPhone, $route, $seatNumber, $fare, "Confirmed", $busNumber, $departureTime);

        $_SESSION["booking_success"] = "Ticket booked successfully! Ticket Code: " . $ticketCode;
    } else {
        $_SESSION["booking_error"] = "Failed to save booking.";
    }

    $stmt->close();
    $conn->close();
    header("Location: ../views/pages/booking.php");
    exit();
}

header("Location: ../views/pages/booking.php");
exit();
?>
