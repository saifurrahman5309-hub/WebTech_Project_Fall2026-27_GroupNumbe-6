<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if (!isset($_SESSION["user_id"])) {
    echo "failed|Please login first.";
    exit();
}

$db = new Database();

if (isset($_POST["action"]) && $_POST["action"] === "update") {
    $id      = $_SESSION["user_id"];
    $name    = trim($_POST["name"] ?? "");
    $email   = trim($_POST["email"] ?? "");
    $phone   = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if (strlen($name) < 3) {
        echo "failed|Name must be at least 3 characters.";
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "failed|Enter a valid email.";
        exit();
    }
    if (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $phone)) {
        echo "failed|Enter a valid Bangladeshi phone number (e.g. 01712345678).";
        exit();
    }
    if (strlen($address) < 10) {
        echo "failed|Address must be at least 10 characters.";
        exit();
    }

    if ($db->updateCustomer($id, $name, $email, $phone, $address)) {
        $_SESSION["name"] = $name; // সেশনের নামও আপডেট করে দিলাম
        echo "success|Profile updated successfully!";
    } else {
        echo "failed|Profile update failed.";
    }
    exit();
}
?>