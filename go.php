<?php
session_start();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$server = $_GET['id'];

/* 🔐 FLOW INIT */
$_SESSION['flow_started'] = true;
$_SESSION['secure_ip'] = $_SERVER['REMOTE_ADDR'];
$_SESSION['secure_agent'] = $_SERVER['HTTP_USER_AGENT'];
$_SESSION['start_time'] = time();
$_SESSION['magic_token'] = bin2hex(random_bytes(8));

/* 🔗 DIFFERENT SHORTLINKS */
$links = [
    "1" => "https://example.com/shortlink1",
    "2" => "https://example.com/shortlink2",
    "3" => "https://example.com/shortlink3"
];

$_SESSION['server_id'] = $server;

/* ⚠️ REAL SHORTLINK yahan paste karna */
header("Location: verify.php"); 
exit;
