<?php
require_once __DIR__.'/session.php';
require_once __DIR__.'/../model/Database.php';

function validateUserName($UserName)
{
    if ($UserName == "")
    {
        return "Username Is Required";
    }
    if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/D', $UserName))
    {
        return "Username must be 4–20 letters, numbers or underscores.";
    }
    return "";
}

if (isset($_POST["checkUser"]))
{
    csrf();
    $UserName = trim($_POST["username"] ?? "");
    $UserNameError = validateUserName($UserName);
    if ($UserNameError == "")
    {
        try {
            $db = new Database();
            if ($db->supervisorUserExist($UserName, ""))
            {
                $UserNameError = "Username already exists.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit("Unable to check username.");
        }
    }
    echo $UserNameError == "" ? "<span class='success'>User Name Available</span>" : $UserNameError;
    exit();
}

$error = '';
$register = true;
$user = $_COOKIE['remember_user'] ?? '';
$Remember = isset($_COOKIE['remember_user']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf();
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $Remember = isset($_POST['remember']);
    try {
        $UserNameError = validateUserName($user);
        if ($UserNameError != "")
            throw new InvalidArgumentException($UserNameError);
        if (strlen($pass)>72 || !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[\\W_]).{8,}$/D', $pass))
            throw new InvalidArgumentException('Password needs 8–72 bytes, uppercase, lowercase, number and special character.');

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if (!$name || strlen($name)>100 || !preg_match('/^[\\p{L} .-]+$/u', $name))
            throw new InvalidArgumentException('Enter a valid name.');
        if (!preg_match('/^(?:\\+880|0)1[3-9]\\d{8}$/D', $phone))
            throw new InvalidArgumentException('Enter a valid Bangladeshi phone number.');
        if (strlen($email)>190 || !filter_var($email, FILTER_VALIDATE_EMAIL))
            throw new InvalidArgumentException('Enter a valid email.');
        $db = database();
        if ($db->supervisorUserExist($user, $email))
            throw new InvalidArgumentException('Username or email already exists.');
        if (!$db->supervisorCreateUser($name,$phone,$email,$user,$pass))
            throw new RuntimeException('Registration failed.');
        header('Location: login.php?registered=1');
        exit;

    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (Throwable $e) {
        $error = databaseError($e);
    }
}
