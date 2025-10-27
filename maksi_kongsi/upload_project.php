<?php
// upload_project.php
require 'includes/db.php';
session_start(); // bayi: "mulai session supaya tahu siapa"
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; } // bayi: "kalo belum login, balik"
$user_id = $_SESSION['user']['id']; // bayi: "ambil id user"

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title']; // bayi: "ambil judul"
    $description = $_POST['description']; // bayi: "ambil deskripsi"
    $fileName = null; // bayi: "siapkan nama file"

    if (!empty($_FILES['report']['name'])) {
        $uploadDir = __DIR__ . '/assets/uploads/'; // bayi: "folder upload"
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true); // bayi: "buat folder kalo belum ada"
        $tmp = $_FILES['report']['tmp_name']; // bayi: "file sementara"
        $orig = basename($_FILES['report']['name']); // bayi: "nama file asli"
        $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION)); // bayi: "ekstensi"

        // validasi dasar
        $allowed = ['pdf','doc','docx','zip']; // bayi: "ekstensi boleh"
        $maxSize = 5 * 1024 * 1024; // bayi: "maks 5MB"
        if (!in_array($ext, $allowed)) { die('Tipe file tidak diijinkan'); } // bayi: "tolak kalo salah"
        if ($_FILES['report']['size'] > $maxSize) { die('File terlalu besar'); } // bayi: "tolak kalo kebesaran"

        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.\-]/', '_', $orig); // bayi: "bersihin nama"
        move_uploaded_file($tmp, $uploadDir . $fileName); // bayi: "pindahin file"
    }

    $ins = $pdo->prepare('INSERT INTO projects (user_id, title, description, file_path, stage) VALUES (?, ?, ?, ?, ?)'); // bayi: "siapin insert"
    $ins->execute([$user_id, $title, $description, $fileName, 'submitted']); // bayi: "jalanin insert"
    header('Location: user_dashboard.php'); exit; // bayi: "balik ke dashboard"
}
?>