<?php
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','path'=>'/']);
session_start();
if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
function h($v){return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');}
function require_login(){if(empty($_SESSION['uid'])){header('Location: login.php');exit;}}
function csrf(){if(!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))){http_response_code(403);exit('Invalid request token');}}
