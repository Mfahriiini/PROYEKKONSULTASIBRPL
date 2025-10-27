<?php
require 'includes/db.php';
require 'includes/header.php'; // Memanggil header yang sudah diperbaiki

// Logika PHP untuk login tetap sama, tidak perlu diubah
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role'],
            'fullname' => $user['fullname']
        ];

        if ($user['role'] === 'admin') {
            header('Location: admin/dashboard.php');
        } else {
            header('Location: user_dashboard.php');
        }
        exit;
    } else {
        $error = 'Login gagal. Cek kembali username dan password Anda.';
    }
}
?>

<div class="login-layout">
    <div class="login-card">
        <h3>Login Akun</h3>
        <p>Selamat datang kembali! Silakan masuk untuk melanjutkan.</p>

        <?php if(!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" class="form-3d">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required placeholder="Masukkan username Anda">
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required placeholder="Masukkan password Anda">
            </div>
            <button type="submit">Login</button>
        </form>
        <hr style="margin: 25px 0;">
        <a href="google_oauth/login_google.php" class="action-btn" style="background-color: #db4437; display: block; padding: 15px; text-align: center; border-radius: 10px; color: white; text-decoration: none; font-weight: bold;">
            Login dengan Google
        </a>
         <div class="login-footer">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>