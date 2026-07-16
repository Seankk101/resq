<?php
session_start();
$con = new mysqli('localhost', 'root', '', 'resq');
if ($con->connect_error) die('DB Error: ' . $con->connect_error);
function auth() { if (!isset($_SESSION['uid'])) { header('Location: login.php'); exit; } }
