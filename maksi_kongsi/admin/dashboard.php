<?php
// maksi_kongsi/admin/dashboard.php
require '../includes/db.php';
require '../includes/header.php';
require '../includes/crud_projects.php'; // Menggunakan file baru

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php'); exit;
}

// 1. Ambil data MAHASISWA (termasuk tahapan magang)
$mahasiswa = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// 2. Ambil data ADMIN (termasuk jabatan/divisi)
$admins = $pdo->query("SELECT u.*, ad.jabatan, ad.divisi FROM users u LEFT JOIN admin_details ad ON u.id = ad.admin_id WHERE u.role = 'admin' ORDER BY u.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// 3. Ambil data SUBMISSION YANG PERLU DIREVIEW
$pending_submissions = getPendingSubmissions();

// Daftar tahapan untuk form manual update diambil dari helper (PERBAIKAN 1)
$internship_stages_map = getAllStages();
$internship_stages = []; // Siapkan array untuk form select
foreach($internship_stages_map as $key => $data) {
    $internship_stages[$key] = $data['label'];
}
?>

<main class="app-layout">
    <section class="app-main-content">
        <div class="content-card">
            <h3>Admin Dashboard</h3>
            <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['user']['fullname'] ?: $_SESSION['user']['username']); ?>!</p>
        </div>

        <div class="content-card">
            <h3>Pengajuan Butuh Review (<?php echo count($pending_submissions); ?>)</h3>
            <div class="table-container">
                <table>
                    <tr><th>Mahasiswa</th><th>Tipe Dokumen</th><th>Link</th><th>Aksi</th></tr>
                    <?php if (empty($pending_submissions)): ?>
                        <tr><td colspan="4">Tidak ada pengajuan yang perlu direview.</td></tr>
                    <?php endif; ?>
                    <?php foreach($pending_submissions as $sub): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($sub['fullname']); ?></td>
                        <td><?php echo ucfirst(str_replace('_', ' ', $sub['submission_type'])); ?></td>
                        <td><a href="<?php echo htmlspecialchars($sub['content_link']); ?>" target="_blank" class="action-btn edit">Lihat Dokumen</a></td>
                        <td>
                            <form method="post" action="actions.php" class="stage-form">
                                <input type="hidden" name="action" value="review_submission">
                                <input type="hidden" name="submission_id" value="<?php echo $sub['id']; ?>">
                                <input type="hidden" name="user_id" value="<?php echo $sub['user_id']; ?>">
                                <input type="hidden" name="submission_type" value="<?php echo $sub['submission_type']; ?>">
                                
                                <input name="admin_notes" placeholder="Catatan (opsional)..." style="width: 150px; padding: 8px;">
                                <select name="keputusan" required>
                                    <option value="approved">Setujui</option>
                                    <option value="rejected">Tolak</option>
                                </select>
                                <button type="submit">Proses</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <div class="content-card">
            <h3>Daftar Mahasiswa (User)</h3>
            <div class="table-container">
                <table>
                    <tr><th>Nama</th><th>NIM</th><th>Tahapan Magang</th><th>Update Manual</th><th>Aksi</th></tr>
                    <?php foreach($mahasiswa as $mhs): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($mhs['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($mhs['student_id'] ?: '-'); ?></td>
                        <td><span class="project-status in-progress"><?php echo $internship_stages[$mhs['internship_stage']] ?? 'N/A'; ?></span></td>
                        <td>
                            <form method="post" action="actions.php" class="stage-form">
                                <input type="hidden" name="action" value="manual_update_stage">
                                <input type="hidden" name="user_id" value="<?php echo $mhs['id']; ?>">
                                <select name="new_stage" style="width: 150px;">
                                    <?php foreach ($internship_stages as $key => $value): ?>
                                    <option value="<?php echo $key; ?>" <?php if ($mhs['internship_stage'] == $key) echo 'selected'; ?>>
                                        <?php echo $value; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit">Ubah</button>
                            </form>
                        </td>
                        <td>
                             <a href="edit_user.php?id=<?php echo $mhs['id']; ?>" class="action-btn edit">Edit User</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <div class="content-card">
            <h3>Daftar Admin (Staf BRPL)</h3>
            <div class="table-container">
                <table>
                    <tr><th>ID</th><th>Nama Lengkap</th><th>Jabatan</th><th>Divisi</th><th>Aksi</th></tr>
                    <?php foreach($admins as $admin): ?>
                    <tr>
                        <td><?php echo $admin['id']; ?></td>
                        <td><?php echo htmlspecialchars($admin['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($admin['jabatan'] ?: '-'); ?></td>
                        <td><?php echo htmlspecialchars($admin['divisi'] ?: '-'); ?></td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $admin['id']; ?>" class="action-btn edit">Edit</a>
                            <form method="post" action="actions.php" onsubmit="return confirm('Anda yakin ingin menghapus admin ini?');" style="display: inline;">
                                <input type="hidden" name="action" value="delete_user">
                                <input type="hidden" name="user_id" value="<?php echo $admin['id']; ?>">
                                <button type="submit" class="action-btn delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <div class="content-card">
            <h3>Tambah User Manual</h3>
            <p>Pilih peran terlebih dahulu untuk menampilkan kolom input yang sesuai.</p>
            <form method="post" action="actions.php" class="form-3d">
                <input type="hidden" name="action" value="create_user">
                </form>
        </div>
    </section>
</main>

<script>
    // ... (Kode script form dinamis Anda sudah benar) ...
</script>

<?php require '../includes/footer.php'; ?>