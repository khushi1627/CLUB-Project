<?php
session_start();
include("conn.php");

// ----------------- Clear All Session Data -----------------
$_SESSION = [];
session_unset();
session_destroy();

// ----------------- Clear Remember Me Cookies -----------------
setcookie("email", "", time() - 3600, "/");
setcookie("role", "", time() - 3600, "/");
setcookie("name", "", time() - 3600, "/");

// ----------------- Prevent Back Button After Logout -----------------
header("Cache-Control: no-cache, no-store, must-revalidate"); // For modern browsers
header("Pragma: no-cache"); // For HTTP/1.0
header("Expires: 0"); // For proxies

// ----------------- Redirect to Login Page -----------------
header("Location: login.php");
exit;
?>
