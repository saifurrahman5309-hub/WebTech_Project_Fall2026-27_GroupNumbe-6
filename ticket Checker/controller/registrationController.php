<?php
session_start();
require_once __DIR__ . "/../model/db.php";
$conn = ticketDbConnection();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $phone    = trim($_POST["phone"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $errors = [];

    if ($name === "") {
        $errors[] = "Full name is required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if ($phone === "") {
        $errors[] = "Phone number is required.";
    }
    if ($username === "") {
        $errors[] = "Username is required.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (empty($errors) && agentExists($conn, $email, $username)) {
        $errors[] = "Email or username is already registered.";
    }

    if (!empty($errors)) {
        $_SESSION["reg_errors"] = $errors;
        $conn->close();
        header("Location: ../views/pages/Registration.php");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    if (createAgent($conn, $name, $email, $phone, $username, $hashedPassword)) {
        $conn->close();
        $_SESSION["success_msg"] = "Registration successful! Please log in.";
        header("Location: ../views/pages/Login.php");
        exit();
    } else {
        $conn->close();
        $_SESSION["reg_errors"] = ["Database error: could not register agent."];
        header("Location: ../views/pages/Registration.php");
        exit();
    }
}

header("Location: ../views/pages/Registration.php");
exit();
?>
