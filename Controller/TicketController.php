<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if (!isset($_SESSION["user_id"])) {
    echo "failed|Please login first.";
    exit();
}

$db = new Database();

if (isset($_POST["action"]) && $_POST["action"] === "cancel") {
    $ticket_id   = intval($_POST["ticket_id"] ?? 0);
    $customer_id = $_SESSION["user_id"];

    if ($ticket_id <= 0) {
        echo "failed|Invalid ticket.";
        exit();
    }

    if ($db->cancelTicket($ticket_id, $customer_id)) {
        echo "success|Ticket cancelled successfully.";
    } else {
        echo "failed|Could not cancel ticket.";
    }
    exit();
}
?>