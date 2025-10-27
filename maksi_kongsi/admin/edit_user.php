<?php
// maksi_kongsi/admin/edit_user.php
require '../includes/db.php';
require '../includes/header.php';

// ... (Kode keamanan dan pengambilan data user awal - TIDAK BERUBAH) ...
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php'); exit;
}
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard.php'); exit;
}
$stmt = $pdo->prepare("SELECT u.*, ad.jabatan, ad.divisi FROM users u LEFT JOIN admin_details ad ON u.id = ad.admin_id WHERE u.id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    header('Location: dashboard.php'); exit;
}


// --- LOGIKA UNTUK MENYIMPAN PERUBAHAN ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // 1. Ambil data umum
        $fullname   = $_POST['fullname'] ?? '';
        $email      = $_POST['email'] ?? '';

        // 2. Update data umum di 'users'
        $stmt_user = $pdo->prepare('UPDATE users SET fullname = ?, email = ? WHERE id = ?');
        $stmt_user->execute([$fullname, $email, $id]);

        // 3. Update data spesifik berdasarkan role
        if ($user['role'] === 'admin') {
            $jabatan = $_POST['jabatan'] ?? '';
            $divisi  = $_POST['divisi'] ?? '';
            // Gunakan ON DUPLICATE KEY UPDATE untuk admin_details (sudah benar)
            $stmt_admin = $pdo->prepare(
                'INSERT INTO admin_details (admin_id, jabatan, divisi) VALUES (?, ?, ?)
                 ON DUPLICATE KEY UPDATE jabatan = VALUES(jabatan), divisi = VALUES(divisi)'
            );
            $stmt_admin->execute([$id, $jabatan, $divisi]);
        } else { // Jika role adalah 'user'
            $student_id = $_POST['student_id'] ?? '';
            $phone      = $_POST['phone'] ?? '';
            
            // Ambil link dokumen BARU (Perbaikan 1)
            $approval_link = $_POST['approval_letter_link'] ?? null; 
            $surat_jalan_link = $_POST['surat_jalan_link'] ?? null; 
            $certificate_link = $_POST['certificate_link'] ?? null; 
            
            // Update NIM, Telepon, DAN link dokumen terbitan admin di 'users' (Perbaikan 1)
            $stmt_mhs = $pdo->prepare('UPDATE users SET student_id = ?, phone = ?, approval_letter_link = ?, surat_jalan_link = ?, certificate_link = ? WHERE id = ?');
            $stmt_mhs->execute([$student_id, $phone, $approval_link, $surat_jalan_link, $certificate_link, $id]);
        }
        
        $pdo->commit();
        header('Location: dashboard.php?status=updated');
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error updating record: " . $e->getMessage());
    }
}
?>

<main class="app-layout">
    <section class="app-main-content">
        <div class="content-card">
            <h3>Edit User: <?php echo htmlspecialchars($user['username']); ?></h3>
            <p>Perbarui detail informasi untuk pengguna ini.</p>
            <form method="post" class="form-3d">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Lengkap:</label>
                        <input name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Email:</label>
                        <input name="email" type="email" value="<?php echo htmlspecialchars($user['email']); ?>">
                    </div>
                </div>
                
                <?php if ($user['role'] === 'admin'): ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Jabatan:</label>
                            <input name="jabatan" value="<?php echo htmlspecialchars($user['jabatan'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Divisi:</label>
                            <input name="divisi" value="<?php echo htmlspecialchars($user['divisi'] ?? ''); ?>">
                        </div>
                    </div>
                <?php else: ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label>NIM / Student ID:</label>
                            <input name="student_id" value="<?php echo htmlspecialchars($user['student_id']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Nomor Telepon:</label>
                            <input name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Link Surat Persetujuan/Penolakan (Tahap 2):</label>
                        <input name="approval_letter_link" type="url" placeholder="https://..." value="<?php echo htmlspecialchars($user['approval_letter_link'] ?? ''); ?>">
                        <small>Link yang akan diunduh mahasiswa. Jika link ini diisi, user dapat melanjutkan ke Tahap 3 (Pembekalan).</small>
                    </div>

                    <div class="form-group">
                        <label>Link Surat Jalan ke Pulau Kongsi (Tahap 4):</label>
                        <input name="surat_jalan_link" type="url" placeholder="https://..." value="<?php echo htmlspecialchars($user['surat_jalan_link'] ?? ''); ?>">
                        <small>Link yang akan diunduh mahasiswa. Jika link ini diisi, user dapat melanjutkan ke Tahap 5 (Pelaksanaan Magang).</small>
                    </div>

                    <div class="form-group">
                        <label>Link Sertifikat Kelulusan (Tahap 8):</label>
                        <input name="certificate_link" type="url" placeholder="https://..." value="<?php echo htmlspecialchars($user['certificate_link'] ?? ''); ?>">
                        <small>Link yang akan diunduh mahasiswa. Diisi saat user sudah menyelesaikan semua tahapan.</small>
                    </div>
                <?php endif; ?>
                
                <button type="submit">Simpan Perubahan</button>
            </form>
        </div>
    </section>
</main>

<?php require '../includes/footer.php'; ?>