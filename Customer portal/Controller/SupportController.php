<?php
require_once __DIR__ . "/../Model/db.php";

if (isset($_POST["action"]) && $_POST["action"] === "send") {
    $name    = trim($_POST["name"] ?? "");
    $email   = trim($_POST["email"] ?? "");
    $issue   = trim($_POST["issue_type"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (strlen($name) < 3) {
        echo "failed|Name must be at least 3 characters.";
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "failed|Enter a valid email.";
        exit();
    }
    if ($issue === "") {
        echo "failed|Select an issue type.";
        exit();
    }
    if (strlen($message) < 10 || strlen($message) > 300) {
        echo "failed|Message must be 10 to 300 characters.";
        exit();
    }

    $db = new Database();
    if ($db->saveSupportMessage($name, $email, $issue, $message)) {
        echo "success|Message sent! Our team will contact you soon.";
    } else {
        echo "failed|Message could not be sent.";
    }
    exit();
}
?>