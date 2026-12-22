<?php
session_start();

$_SESSION = [];
session_destroy();
setcookie(session_name(), "", time() - 86400, "/");

setcookie("remember_user", "", time() - 86400, "/");

header("Location: Login.php");
exit();
?>
