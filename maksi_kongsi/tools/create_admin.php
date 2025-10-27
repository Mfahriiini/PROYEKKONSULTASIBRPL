<?php
// maksi_kongsi/tools/create_admin.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/crud_users.php'; // Diganti ke require_once

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $fullname = $_POST['fullname'] ?? 'Admin BRPL';
    $email = $_POST['email'] ?? 'admin@brpl.local';
    
    if (empty($username) || empty($password)) {
        $msg = 'Isi username dan password yang mudah diingat.';
    } else {
        if (isUsernameExists($username)) {
            $msg = 'Username sudah ada.';
        } else {
            // Menggunakan fungsi createUser() dari crud_users.php
            $success = createUser($username, $password, 'admin', $fullname, $email);
            
            if ($success) {
                $msg = 'Admin berhasil dibuat. Silakan hapus file ini setelah penggunaan.';
            } else {
                 $msg = 'Gagal membuat admin. Cek koneksi DB atau log server.';
            }
        }
    }
}
?>

<!doctype html>
<html><body>
<h2>Buat Admin Awal</h2>
<?php if(!empty($msg)) echo '<p>'.htmlspecialchars($msg).'</p>'; ?>
<form method="post">
  Username: <input name="username"><br>
  Password: <input name="password" type="password"><br>
  Fullname: <input name="fullname" value="Admin BRPL"><br>
  Email: <input name="email" value="admin@brpl.local"><br>
  <button type="submit">Buat Admin</button>
</form>
</body></html>