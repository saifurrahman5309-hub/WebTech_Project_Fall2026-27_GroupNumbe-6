<?php
require_once __DIR__.'/session.php';
require_once __DIR__.'/../model/Database.php';
$error = '';
$register = false;
$user = $_COOKIE['remember_user'] ?? '';
$Remember = isset($_COOKIE['remember_user']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf();
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $Remember = isset($_POST['remember']);
    try {
        if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/D', $user))
            throw new InvalidArgumentException('Username must be 4–20 letters, numbers or underscores.');
        if (strlen($pass)>72 || !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[\\W_]).{8,}$/D', $pass))
            throw new InvalidArgumentException('Password needs 8–72 bytes, uppercase, lowercase, number and special character.');

        $db = database();
        $row = $db->supervisorLoginUser($user, $pass);
        if (!$row) throw new InvalidArgumentException('Invalid username or password.');
        session_regenerate_id(true);
        $_SESSION['uid'] = $row['id'];
        $_SESSION['loged_in'] = true;
        $_SESSION['username'] = $row['username'];
        setcookie('remember_user', $Remember ? $user : '', [
            'expires'=>$Remember ? time()+86400 : time()-86400,
            'path'=>'/', 'httponly'=>true, 'samesite'=>'Lax',
            'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
        ]);
        header('Location: dashboard.php');
        exit;

    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (Throwable $e) {
        $error = databaseError($e);
    }
}
