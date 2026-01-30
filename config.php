<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "pos_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// check login session
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $res = $conn->query("SELECT username, role FROM users WHERE id=$uid");
    if ($res && $res->num_rows > 0) {
        $u = $res->fetch_assoc();
        $_SESSION['user'] = $u['username'];
        $_SESSION['role'] = $u['role'];
    }
}
