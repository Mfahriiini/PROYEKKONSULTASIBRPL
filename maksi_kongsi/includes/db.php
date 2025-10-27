<?php
// includes/db.php
// bayi: "file ini nyambungin web kita ke database MySQL"

$DB_HOST = '127.0.0.1'; // bayi: "alamat server mysql"
$DB_USER = 'root'; // bayi: "user mysql (default XAMPP)"
$DB_PASS = ''; // bayi: "password mysql (biasanya kosong di XAMPP)"
$DB_NAME = 'maksi_kongsi'; // bayi: "nama database yang kita buat"

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS); // bayi: "buat koneksi PDO"
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // bayi: "kalau error, bilang"
} catch (PDOException $e) {
    // bayi: "kalau nggak konek, tunjukin pesan dan stop"
    die('DB ERROR: ' . $e->getMessage());
}
?>

