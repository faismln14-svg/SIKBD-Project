<?php
ob_start();
session_start();
require __DIR__ . '/config/database.php';
require __DIR__ . '/config/crypto.php';
require __DIR__ . '/includes/security.php';
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
$role = $_SESSION['user']['role'] ?? 'bank';
$page = $_GET['page'] ?? 'dashboard';
 $allowedByRole = [
 'admin' => ['dashboard','banks','services','requests','reports','audit','account'],
 'staff_it' => ['dashboard','banks','services','requests','reports','account'],
 'bank' => ['dashboard','services','requests','account']
];
$allowed = $allowedByRole[$role] ?? ['dashboard'];
if (!in_array($page, $allowed, true)) { audit($pdo,'AKSES_DITOLAK','Halaman '.substr($page,0,50)); http_response_code(403); $page='dashboard'; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') csrf_check();
$counts = [
 'banks' => (int)$pdo->query('SELECT COUNT(*) FROM banks')->fetchColumn(),
 'services' => (int)$pdo->query('SELECT COUNT(*) FROM services')->fetchColumn(),
 'requests' => (int)$pdo->query('SELECT COUNT(*) FROM service_requests')->fetchColumn()
];
if ($role === 'bank') { $bid=(int)$_SESSION['user']['bank_id'];
 $counts['requests']=(int)$pdo->query("SELECT COUNT(*) FROM service_requests WHERE id_bank=$bid")->fetchColumn(); }
include __DIR__ . '/includes/header.php';
include __DIR__ . '/pages/' . $page . '.php';
include __DIR__ . '/includes/footer.php';
