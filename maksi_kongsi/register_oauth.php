<?php
// maksi_kongsi/register_oauth.php
require 'includes/db.php';
require 'includes/header.php';
require 'includes/crud_users.php'; 
session_start();

if (!isset($_SESSION['temp_oauth_data'])) {
    header('Location: login.php'); exit;
}

$temp_data = $_SESSION['temp_oauth_data'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id']);
    $phone = trim($_POST['phone']);
    $username = $temp_data['username']; 
    
    if (empty($student_id) || empty($phone)) {
        $error = 'NIM dan Nomor Telepon wajib diisi.';
    } else {
        // Handle duplikasi username (jika username hasil explode email sudah ada)
        $initial_username = $username;
        $counter = 1;
        while (isUsernameExists($username)) {
             $username = $initial_username . $counter;
             $counter++;
        }
        
        // Buat user baru tanpa password (diisi hash dummy)
        $dummy_password_hash = password_hash(uniqid(rand(), true), PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare('INSERT INTO users (google_id, username, password, role, fullname, email, student_id, phone, photo_path, internship_stage) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        
        if ($stmt->execute([
            $temp_data['google_id'],
            $username,
            $dummy_password_hash, 
            'user',
            $temp_data['fullname'],
            $temp_data['email'],
            $student_id,
            $phone,
            $temp_data['photo_path'],
            '1_pengajuan_aplikasi'
        ])) {
            // Bersihkan sesi sementara & LOGIN OTOMATIS
            $new_user_id = $pdo->lastInsertId();
            unset($_SESSION['temp_oauth_data']);
            
            $_SESSION['user'] = [
                'id' => $new_user_id,
                'username' => $username,
                'role' => 'user',
                'fullname' => $temp_data['fullname']
            ];
            
            header('Location: user_dashboard.php'); exit;
        } else {
            $error = 'Gagal menyimpan data ke database. Silakan coba lagi.';
        }
    }
}
?>

<div class="login-layout">
    <div class="login-card">
        <h3>Lengkapi Data Mahasiswa</h3>
        <p>Kami telah mengambil data Anda dari Google. Silakan lengkapi data magang berikut:</p>
        
        <?php if(!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="post" class="form-3d">
            <div class="form-group">
                <label>Nama Lengkap (dari Google):</label>
                <input value="<?php echo htmlspecialchars($temp_data['fullname']); ?>" disabled>
            </div>
            <div class="form-group">
                <label>Email (dari Google):</label>
                <input value="<?php echo htmlspecialchars($temp_data['email']); ?>" disabled>
            </div>
            <div class="form-group">
                <label>NIM / Student ID: <span style="color:red">*</span></label>
                <input name="student_id" required>
            </div>
             <div class="form-group">
                <label>Nomor Telepon: <span style="color:red">*</span></label>
                <input name="phone" required>
            </div>
            <button type="submit">Selesaikan Registrasi & Mulai Magang</button>
        </form>
    </div>
</div>

<?php require 'includes/footer.php'; ?>