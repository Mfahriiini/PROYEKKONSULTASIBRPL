<?php
require_once 'includes/db.php'; // Diganti ke require_once
require_once 'includes/header.php'; // Diganti ke require_once
require_once 'includes/crud_users.php'; // Diganti ke require_once

// Logika PHP baru yang menggunakan fungsi helper
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $student_id = trim($_POST['student_id']);
    $phone = trim($_POST['phone']);

    // Validasi dasar
    if (empty($username) || empty($password) || empty($fullname) || empty($email) || empty($student_id)) {
        $error = 'Semua field wajib diisi.';
    } else {
        // Cek apakah username atau email sudah digunakan
        if (isUsernameExists($username)) {
            $error = 'Username sudah digunakan.';
        } else {
            // Menggunakan fungsi createUser yang sudah kita definisikan
            $success = createUser($username, $password, 'user', $fullname, $email, $student_id, $phone);

            if ($success) {
                $success = 'Registrasi berhasil! Silakan login untuk melanjutkan.';
            } else {
                $error = 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.';
            }
        }
    }
}
?>

<div class="login-layout">
    <div class="login-card">
        <h3>Registrasi Akun Mahasiswa</h3>
        <p>Buat akun untuk memulai laporan magang Anda di BRPL.</p>

        <?php if(!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if(!empty($success)): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if(empty($success)): // Sembunyikan form jika registrasi berhasil ?>
        <form method="post" class="form-3d">
            <div class="form-group">
                <label>Nama Lengkap:</label>
                <input name="fullname" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input name="email" type="email" required>
            </div>
            <div class="form-group">
                <label>NIM / Student ID:</label>
                <input name="student_id" required>
            </div>
             <div class="form-group">
                <label>Nomor Telepon:</label>
                <input name="phone" required>
            </div>
            <div class="form-group">
                <label>Username:</label>
                <input name="username" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Daftar</button>
        </form>
        <?php endif; ?>

        <div class="login-footer">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
        <hr style="margin: 25px 0;">
        <a href="google_oauth/login_google.php" class="action-btn" style="background-color: #db4437; display: block; padding: 15px; text-align: center; border-radius: 10px; color: white; text-decoration: none; font-weight: bold;">
            Daftar dengan Google
        </a>
    </div>
</div>

<?php require 'includes/footer.php'; ?>