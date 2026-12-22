<?php
session_start();
require_once __DIR__ . "/../model/db.php";
$conn = ticketDbConnection();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $remember = isset($_POST["remember"]);

    if ($username === "" || $password === "") {
        $_SESSION["login_error"] = "Username and password are required.";
        header("Location: ../views/pages/Login.php");
        exit();
    }

    $agent = findAgentByUsernameOrEmail($conn, $username);

    if ($agent && password_verify($password, $agent["password"])) {
        $_SESSION["agent_id"]   = $agent["id"];
        $_SESSION["agent_name"] = $agent["name"];
        $_SESSION["username"]   = $agent["username"];
        $_SESSION["email"]      = $agent["email"];

        if ($remember) {
            setcookie("remember_user", $agent["username"], time() + (86400 * 7), "/");
        } else {
            setcookie("remember_user", "", time() - 3600, "/");
        }

        $conn->close();
        header("Location: ../views/pages/agent.php");
        exit();
    }

    $conn->close();
    $_SESSION["login_error"] = "Invalid username or password.";
    header("Location: ../views/pages/Login.php");
    exit();
}

header("Location: ../views/pages/Login.php");
exit();
?>
