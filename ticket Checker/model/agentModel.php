<?php
require_once __DIR__ . "/db.php";

function findAgentByUsernameOrEmail($conn, $identifier) {
    $stmt = $conn->prepare("SELECT id, name, email, phone, username, password FROM agents WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();
    $agent = $result->fetch_assoc();
    $stmt->close();
    return $agent;
}

function agentExists($conn, $email, $username) {
    $stmt = $conn->prepare("SELECT id FROM agents WHERE email = ? OR username = ?");
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    return $exists;
}

function createAgent($conn, $name, $email, $phone, $username, $hashedPassword) {
    $stmt = $conn->prepare("INSERT INTO agents (name, email, phone, username, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $username, $hashedPassword);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function getAllSchedules($conn) {
    $schedules = [];
    $result = $conn->query("SELECT * FROM schedules ORDER BY id ASC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $schedules[] = $row;
        }
    }
    return $schedules;
}

function getAgentBookings($conn, $agentId) {
    $bookings = [];
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE agent_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $agentId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
    $stmt->close();
    return $bookings;
}

function findBookingByCode($conn, $ticketCode) {
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE ticket_code = ?");
    $stmt->bind_param("s", $ticketCode);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    $stmt->close();
    return $booking;
}
?>
