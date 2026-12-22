<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

function validateUserName($UserName) {
    if ($UserName == "") return "Username Is Required";
    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName)) {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
    }
    return "";
}

function validatePassword($Password) {
    if ($Password == "") return "Password Is Required";
    if (strlen($Password) < 8) return "Password Must be at least 8 characters";
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Please follow the rules";
    }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

// Remember Me cookie চেক
if (isset($_COOKIE["remember_user"])) {
    $UserName = $_COOKIE["remember_user"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);

    if ($UserNameError == "" && $PasswordError == "") {
        $db = new Database();
        $User = $db->customerLoginUser($UserName, $Password);

        if ($User) {
            // শুধু customer রোলকেই ঢুকতে দেওয়া হবে
            if (isset($User["role"]) && $User["role"] !== "customer") {
                $Message = "This account is not a Customer account.";
            } else {
                session_regenerate_id(true);
                $_SESSION["loged_in"] = true;
                $_SESSION["username"] = $UserName;
                $_SESSION["user_id"]  = $User["id"];
                $_SESSION["name"]     = $User["name"];

                if ($Remember) {
                    setcookie("remember_user", $UserName, time() + 86400, "/");
                } else {
                    setcookie("remember_user", "", time() - 86400, "/");
                }

                header("Location: CustomerDashboard.php");
                exit();
            }
        } else {
            $Message = "Invalid Username or Password";
        }
    }
}
?>