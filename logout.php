<?php
session_start();

/* Unset all session variables */
$_SESSION = [];

/* Destroy the session */
session_destroy();

/* Prevent back-button access */
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

/* Redirect to login page */
header("Location: index.php");
exit;
