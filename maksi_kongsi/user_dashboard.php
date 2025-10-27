<?php
// maksi_kongsi/user_dashboard.php
require_once 'includes/db.php'; // Diganti ke require_once
require_once 'includes/header.php'; // Diganti ke require_once
require_once 'includes/crud_projects.php'; // Diganti ke require_once
require_once 'includes/crud_users.php'; // Diganti ke require_once

if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user']['id'];

// Ambil data user TERMASUK TAHAPAN MAGANG
$user = getUserDetails($user_id); // Gunakan fungsi baru
$current_stage = $user['internship_stage'];

// Ambil definisi semua tahapan
$all_stages = getAllStages();

// Ambil riwayat submission
$submissions = getUserSubmissions($user_id);

// Logika untuk form submission
$error_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'submit_link') {
        $submission_type = $_POST['submission_type'];
        $content_link = $_POST['content_link'];
        
        if (!empty($submission_type) && !empty($content_link)) {
            
            // Hanya user yang di stage yang benar yang boleh submit
            $allowed_stages = ['1_pengajuan_aplikasi', '5_pelaksanaan_magang', '7_dokumen_akhir'];
            if (!in_array($current_stage, $allowed_stages)) {
                 $error_msg = 'Anda tidak diizinkan mengajukan dokumen saat ini. Harap tunggu proses admin.';
            } else {
            
                // Buat submission
                if (createSubmission($user_id, $submission_type, $content_link)) {
                    // Tahap 1, 5, dan 7 tidak perlu pindah stage, hanya submit dokumen. 
                    
                    // Refresh halaman untuk melihat status baru
                    header('Location: user_dashboard.php');
                    exit;
                } else {
                    $error_msg = 'Anda sudah memiliki pengajuan untuk tipe ini yang sedang direview.';
                }
            }
        }
    }
}

// Menentukan tahapan saat ini untuk visualisasi
$stage_keys = array_keys($all_stages);
$current_stage_index = array_search($current_stage, $stage_keys);
$last_stage_index = array_search('8_selesai', $stage_keys); // Untuk menentukan apakah sudah selesai
?>

<main class="app-layout">
    <aside class="app-sidebar">
        <div class="sidebar-card text-center">
             <img src="assets/uploads/photos/<?php echo htmlspecialchars($user['photo_path'] ?: 'default.png'); ?>" 
                 alt="Foto Profil" class="profile-photo">
            <h4><?php echo htmlspecialchars($user['fullname'] ?: $user['username']); ?></h4>
            <p><?php echo htmlspecialchars($user['email']); ?></p>
            <hr>
            <p><strong>NIM:</strong> <?php echo htmlspecialchars($user['student_id'] ?: '-'); ?></p>
        </div>
        
        <div class="sidebar-card">
            <h3>Status Magang Anda</h3>
            <p>Anda saat ini berada di tahap:</p>
            <span class="project-status in-progress" style="display: block; text-align: center; font-size: 1.1em; padding: 10px;">
                <?php echo $all_stages[$current_stage]['label'] ?? 'N/A'; ?>
            </span>
        </div>
    </aside>

    <section class="app-main-content">
        <div class="content-card">
            <h3>Alur Progress Magang</h3>
            <div class="stepper-container">
                <?php 
                foreach ($all_stages as $key => $stage_data): 
                    $stage_map_index = array_search($key, $stage_keys);
                    $is_completed = $stage_map_index < $current_stage_index;
                    $is_active = $key === $current_stage;
                    $icon_text = ($is_completed && $key !== '8_selesai') ? '&#10003;' : $key[0]; // Ceklis untuk selesai
                ?>
                <div class="step <?php echo $is_active ? 'active' : ''; ?> <?php echo $is_completed ? 'completed' : ''; ?>">
                    <div class="step-icon">
                         <?php echo $icon_text; ?>
                    </div>
                    <div class="step-label"><?php echo $stage_data['label']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="content-card">
            <h3>Tugas Anda Berikutnya</h3>
            
            <?php if(!empty($error_msg)): ?>
                <div class="error-message"><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <?php if ($current_stage === '1_pengajuan_aplikasi'): ?>
                <p>Silakan ajukan proposal dan surat pengantar Anda dalam satu link (Google Drive, dll) untuk memulai proses magang. <span class="project-status submitted">Menunggu Review</span> jika sudah submit.</p>
                <?php $is_submitted = !empty(array_filter($submissions, fn($sub) => $sub['submission_type'] === 'aplikasi_proposal' && $sub['status'] === 'submitted')); ?>
                <?php if(!$is_submitted): ?>
                <form method="post" class="form-3d">
                    <input type="hidden" name="action" value="submit_link">
                    <input type="hidden" name="submission_type" value="aplikasi_proposal">
                    <div class="form-group">
                        <label>Link Dokumen Aplikasi (Proposal, dll):</label>
                        <input name="content_link" type="url" placeholder="https://drive.google.com/..." required>
                    </div>
                    <button type="submit">Kirim Pengajuan</button>
                </form>
                <?php endif; ?>
                
            <?php elseif ($current_stage === '2_penerbitan_persetujuan'): ?>
                <p>Pengajuan aplikasi Anda telah **direview**. Silakan <span style="font-weight:bold;">unduh dokumen Persetujuan/Penolakan</span> Anda di bawah ini.</p>
                <?php if (!empty($user['approval_letter_link'])): ?>
                    <a href="<?php echo htmlspecialchars($user['approval_letter_link']); ?>" target="_blank" class="action-btn edit" style="display:inline-block; margin-top: 15px;">
                        Unduh Dokumen Persetujuan/Penolakan
                    </a>
                <?php else: ?>
                    <p style="margin-top: 15px;"><em>Dokumen persetujuan/penolakan belum tersedia.</em></p>
                <?php endif; ?>
                <p style="margin-top: 10px; font-size: 0.9em;">**Tugas Anda:** Setelah mengunduh, hubungi admin/pembimbing Anda untuk dikonfirmasi dan dipindahkan ke tahap Pembekalan.</p>

            <?php elseif ($current_stage === '3_pembekalan'): ?>
                <p>Anda dalam tahap pembekalan. Silakan ikuti pelatihan yang dijadwalkan (emilea/tatap muka). Admin akan memindahkan Anda ke tahap selanjutnya.</p>
                
            <?php elseif ($current_stage === '4_penerbitan_surat_jalan'): ?>
                <p>Surat Jalan ke Pulau Kongsi Anda telah terbit. Silakan <span style="font-weight:bold;">unduh Surat Jalan</span> Anda.</p>
                <?php if (!empty($user['surat_jalan_link'])): ?>
                    <a href="<?php echo htmlspecialchars($user['surat_jalan_link']); ?>" target="_blank" class="action-btn edit" style="display:inline-block; margin-top: 15px;">
                        Unduh Surat Jalan
                    </a>
                <?php else: ?>
                    <p style="margin-top: 15px;"><em>Surat jalan belum tersedia.</em></p>
                <?php endif; ?>
                <p style="margin-top: 10px; font-size: 0.9em;">**Tugas Anda:** Setelah mengunduh, hubungi admin/pembimbing Anda untuk dikonfirmasi dan dipindahkan ke tahap Pelaksanaan Magang.</p>

            <?php elseif ($current_stage === '5_pelaksanaan_magang'): ?>
                <p>Anda sedang dalam tahap pelaksanaan magang. Lakukan pelaporan berkala dan **siapkan draft laporan untuk seminar.**</p>
                <?php $is_submitted = !empty(array_filter($submissions, fn($sub) => $sub['submission_type'] === 'draft_laporan_seminar' && $sub['status'] === 'submitted')); ?>
                <?php if(!$is_submitted): ?>
                <form method="post" class="form-3d">
                    <input type="hidden" name="action" value="submit_link">
                    <input type="hidden" name="submission_type" value="draft_laporan_seminar">
                    <div class="form-group">
                        <label>Link Draft Laporan (untuk seminar):</label>
                        <input name="content_link" type="url" placeholder="https://drive.google.com/..." required>
                    </div>
                    <button type="submit">Kirim Draft Laporan</button>
                </form>
                <?php else: ?>
                    <p style="color: green; font-weight: bold;">[&#10003;] Draft Laporan sudah diajukan. Menunggu Review.</p>
                <?php endif; ?>

            <?php elseif ($current_stage === '6_seminar_hasil'): ?>
                <p>Draft laporan Anda telah dikirim dan disetujui. **Silakan tunggu jadwal seminar hasil magang** yang akan diinfokan oleh admin.</p>

            <?php elseif ($current_stage === '7_dokumen_akhir'): ?>
                <p>Tahap akhir! Silakan unggah link Laporan Akhir final dan link Video Testimoni Anda. Kedua dokumen harus di-approve untuk pindah ke tahap Selesai.</p>
                
                <?php 
                $has_laporan_akhir = !empty(array_filter($submissions, fn($sub) => $sub['submission_type'] === 'laporan_akhir' && $sub['status'] === 'submitted'));
                $has_video = !empty(array_filter($submissions, fn($sub) => $sub['submission_type'] === 'video_testimoni' && $sub['status'] === 'submitted'));
                ?>
                
                <?php if (!$has_laporan_akhir): ?>
                <form method="post" class="form-3d" style="margin-bottom: 20px;">
                    <input type="hidden" name="action" value="submit_link">
                    <input type="hidden" name="submission_type" value="laporan_akhir">
                    <div class="form-group">
                        <label>Link Laporan Akhir (Final):</label>
                        <input name="content_link" type="url" placeholder="https://drive.google.com/..." required>
                    </div>
                    <button type="submit">Kirim Laporan Akhir</button>
                </form>
                <?php else: ?>
                    <p style="color: green; font-weight: bold; margin-bottom: 20px;">[&#10003;] Laporan Akhir sudah diajukan. Menunggu Review.</p>
                <?php endif; ?>

                <?php if (!$has_video): ?>
                <form method="post" class="form-3d">
                    <input type="hidden" name="action" value="submit_link">
                    <input type="hidden" name="submission_type" value="video_testimoni">
                    <div class="form-group">
                        <label>Link Video Testimoni (YouTube, GDrive, dll):</label>
                        <input name="content_link" type="url" placeholder="https://youtube.com/..." required>
                    </div>
                    <button type="submit">Kirim Video Testimoni</button>
                </form>
                <?php else: ?>
                    <p style="color: green; font-weight: bold;">[&#10003;] Video Testimoni sudah diajukan. Menunggu Review.</p>
                <?php endif; ?>

            <?php elseif ($current_stage === '8_selesai'): ?>
                <p>Selamat! Anda telah menyelesaikan seluruh rangkaian magang. Dokumen akhir Anda (sertifikat, dll) dapat diunduh di bawah ini.</p>
                <?php if (!empty($user['certificate_link'])): ?>
                    <a href="<?php echo htmlspecialchars($user['certificate_link']); ?>" target="_blank" class="action-btn edit" style="display:inline-block; margin-top: 15px; background-color: #28a745;">
                        Unduh Sertifikat Kelulusan
                    </a>
                <?php else: ?>
                     <p style="margin-top: 15px;"><em>Sertifikat Kelulusan belum diterbitkan.</em></p>
                <?php endif; ?>
            
            <?php endif; ?>
        </div>

        <div class="content-card">
            <h3>Riwayat Pengajuan Saya</h3>
            <div class="table-container">
                <table>
                    <tr><th>Tipe Dokumen</th><th>Link</th><th>Status</th><th>Catatan Admin</th><th>Tanggal</th></tr>
                    <?php foreach($submissions as $sub): ?>
                    <tr>
                        <td><?php echo ucfirst(str_replace('_', ' ', $sub['submission_type'])); ?></td>
                        <td><a href="<?php echo htmlspecialchars($sub['content_link']); ?>" target="_blank">Lihat</a></td>
                        <td><span class="project-status <?php echo $sub['status']; ?>"><?php echo ucfirst($sub['status']); ?></span></td>
                        <td><?php echo htmlspecialchars($sub['admin_notes'] ?: '-'); ?></td>
                        <td><?php echo date('d M Y', strtotime($sub['submitted_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </section>
</main>

<script src="/maksi_kongsi/assets/js/main.js"></script>

<?php require 'includes/footer.php'; ?>