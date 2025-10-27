<?php
// maksi_kongsi/api_stats.php
require_once 'includes/db.php'; // Diganti ke require_once

// Hitung total user (mahasiswa)
$total_users = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(); 

// Hitung total magang yang selesai (Menggunakan stage baru: '8_selesai')
$total_completed = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE internship_stage = '8_selesai'")->fetchColumn();

$data = [
    'total_users' => $total_users, 
    'total_completed' => $total_completed
];

header('Content-Type: application/json');
echo json_encode($data);
?>