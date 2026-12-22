<?php
session_start();
session_unset();
session_destroy();
setcookie("remember_user", "", time() - 3600, "/");
header("Location: ../views/pages/Login.php");
exit();
?>
