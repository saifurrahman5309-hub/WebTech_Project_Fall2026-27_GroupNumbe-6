<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if (!isset($_SESSION["user_id"])) {
    echo "Please login first.";
    exit();
}

$db = new Database();

// ---------- ১) বাস সার্চ (AJAX) ----------
if (isset($_POST["action"]) && $_POST["action"] === "search") {
    $from = trim($_POST["from"] ?? "");
    $to   = trim($_POST["to"] ?? "");
    $date = $_POST["date"] ?? "";
    $type = $_POST["coach_type"] ?? "Any";

    if ($from === "" || $to === "" || $date === "") {
        echo "Please select departure, destination and travel date.";
        exit();
    }
    if ($from === $to) {
        echo "Departure and destination cannot be the same.";
        exit();
    }

    $buses = $db->searchBuses($from, $to, $date, $type);
    if (count($buses) === 0) {
        echo "No buses found for this route and date.";
        exit();
    }

    echo "<div class='success' style='margin-bottom:10px;'>Available Buses Found:</div>";
    echo "<table class='data-table'><tr><th>Bus</th><th>Type</th><th>Date</th><th>Time</th><th>Fare</th><th>Select</th></tr>";
    foreach ($buses as $b) {
        $busLabel = htmlspecialchars($b["bus_name"]) . " - " . htmlspecialchars($b["coach_type"]);
        echo "<tr>";
        echo "<td>" . htmlspecialchars($b["bus_name"]) . "</td>";
        echo "<td>" . htmlspecialchars($b["coach_type"]) . "</td>";
        echo "<td>" . htmlspecialchars($b["travel_date"]) . "</td>";
        echo "<td>" . htmlspecialchars($b["departure_time"]) . "</td>";
        echo "<td>" . htmlspecialchars($b["fare"]) . " BDT</td>";
        echo "<td><button type='button' class='btn-download' onclick=\"loadSeats(" . $b["id"] . ", '" . addslashes($busLabel) . "', " . $b["fare"] . ")\">Select Bus</button></td>";
        echo "</tr>";
    }
    echo "</table>";
    exit();
}

// ---------- ২) বুকড সিট লিস্ট (কমা দিয়ে, JSON ছাড়া) ----------
if (isset($_POST["action"]) && $_POST["action"] === "getSeats") {
    $schedule_id = intval($_POST["schedule_id"] ?? 0);
    $seats = $db->getBookedSeats($schedule_id);
    echo implode(",", $seats);
    exit();
}

// ---------- ৩) সিট বুকিং ----------
if (isset($_POST["action"]) && $_POST["action"] === "book") {
    $customer_id = $_SESSION["user_id"];
    $schedule_id = intval($_POST["schedule_id"] ?? 0);
    $seats       = $_POST["seats"] ?? "";
    $fare        = floatval($_POST["fare"] ?? 0);

    if ($schedule_id <= 0 || $seats === "") {
        echo "failed|Please select a bus and at least one seat.";
        exit();
    }

    $seatArr = explode(",", $seats);
    if (count($seatArr) > 5) {
        echo "failed|You can select a maximum of 5 seats.";
        exit();
    }

    $booked = $db->getBookedSeats($schedule_id);
    $ticketNos = [];

    foreach ($seatArr as $seat) {
        $seat = trim($seat);
        if ($seat === "") continue;
        if (in_array($seat, $booked)) {
            echo "failed|Seat $seat is already booked.";
            exit();
        }
        $tno = $db->createTicket($customer_id, $schedule_id, $seat, $fare);
        if ($tno) $ticketNos[] = $tno;
    }

    if (count($ticketNos) > 0) {
        echo "success|Booking confirmed! Ticket(s): " . implode(", ", $ticketNos);
    } else {
        echo "failed|Booking failed, try again.";
    }
    exit();
}
?>