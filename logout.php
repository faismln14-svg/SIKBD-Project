<?php
session_start(); require __DIR__.'/config/database.php'; require __DIR__.'/includes/security.php';
if(isset($_SESSION['user'])) audit($pdo,'LOGOUT');
$_SESSION=[]; session_destroy(); header('Location: login.php'); exit;
