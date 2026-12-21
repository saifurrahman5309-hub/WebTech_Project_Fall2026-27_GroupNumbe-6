<?php
session_start();
if (empty($_SESSION["loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }
require_once __DIR__ . "/../../Model/db.php";
$db = new Database();
$totalUsers = $db->userCount();
include __DIR__ . "/Dashboard.html";
?>
