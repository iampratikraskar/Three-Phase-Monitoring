<?php
session_start();
include "db.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$q = $conn->prepare("SELECT * FROM users WHERE username=?");
$q->bind_param("s", $username);
$q->execute();
$res = $q->get_result()->fetch_assoc();

if ($res && ($password== $res['password'])) {

    $_SESSION['user'] = $res['username'];
    $_SESSION['role'] = $res['role'];

    header("Location: dashboard.php");
    exit;

} else {

    // store error message in session
    $_SESSION['login_error'] = "❌ Invalid username or password";

    header("Location: index.php");
    exit;
}
