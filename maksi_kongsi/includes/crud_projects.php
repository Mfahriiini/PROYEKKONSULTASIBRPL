<?php
// maksi_kongsi/includes/crud_projects.php
// FILE INI SEKARANG MENGELOLA 'INTERNSHIP_SUBMISSIONS' (ALUR MAGANG)
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/crud_users.php'; // WAJIB: Membutuhkan getUserDetails

// --- DEFINISI TAHAPAN ALUR UTAMA (8 Tahap Sesuai Skema DB Baru) ---
$internship_stages_map = [
    '1_pengajuan_aplikasi'      => ['label' => '1. Pengajuan Aplikasi (Proposal)'],
    '2_penerbitan_persetujuan'  => ['label' => '2. Persetujuan/Penolakan Terbit'],
    '3_pembekalan'              => ['label' => '3. Pembekalan Pra-Magang'], 
    '4_penerbitan_surat_jalan'  => ['label' => '4. Penerbitan Surat Jalan'], 
    '5_pelaksanaan_magang'      => ['label' => '5. Pelaksanaan Magang'],
    '6_seminar_hasil'           => ['label' => '6. Pelaksanaan Seminar Hasil'], 
    '7_dokumen_akhir'           => ['label' => '7. Unggah Dokumen Akhir'], 
    '8_selesai'                 => ['label' => '8. Selesai Magang'], 
];

/**
 * Fungsi untuk mendapatkan semua definisi tahapan
 */
function getAllStages() {
    global $internship_stages_map;
    return $internship_stages_map;
}

/**
 * Fungsi baru untuk membuat submission (link) oleh mahasiswa
 */
function createSubmission($user_id, $submission_type, $content_link) {
    global $pdo;
    
    // Cek duplikat: Jangan izinkan user submit tipe yang sama jika masih 'submitted'
    $cek = $pdo->prepare("SELECT id FROM internship_submissions WHERE user_id = ? AND submission_type = ? AND status = 'submitted'");
    $cek->execute([$user_id, $submission_type]);
    if ($cek->fetch()) {
        return false;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO internship_submissions (user_id, submission_type, content_link, status) 
         VALUES (?, ?, ?, "submitted")'
    );
    return $stmt->execute([$user_id, $submission_type, $content_link]);
}

/**
 * Fungsi baru untuk mengambil riwayat submission seorang user
 */
function getUserSubmissions($user_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM internship_submissions WHERE user_id = ? ORDER BY submitted_at DESC');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Fungsi baru untuk admin: mengambil semua submission yang butuh review
 */
function getPendingSubmissions() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT s.*, u.fullname, u.internship_stage 
        FROM internship_submissions s
        JOIN users u ON s.user_id = u.id
        WHERE s.status = 'submitted'
        ORDER BY s.submitted_at ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Fungsi baru untuk admin: memproses submission (approve/reject)
 */
function reviewSubmission($submission_id, $new_status, $admin_notes) {
    global $pdo;
    $stmt = $pdo->prepare(
        'UPDATE internship_submissions 
         SET status = ?, admin_notes = ?, reviewed_at = NOW() 
         WHERE id = ?'
    );
    return $stmt->execute([$new_status, $admin_notes, $submission_id]);
}

/**
 * Fungsi baru untuk admin: mengubah tahapan utama magang seorang user
 */
function updateUserInternshipStage($user_id, $new_stage) {
    global $pdo;
    $stmt = $pdo->prepare('UPDATE users SET internship_stage = ? WHERE id = ?');
    return $stmt->execute([$new_stage, $user_id]);
}

/**
 * Fungsi untuk mendapatkan definisi tahapan berikutnya setelah submission di-approve
 */
function getNextStage($submission_id, $submission_type, $is_approved) {
    global $pdo;
    
    if (!$is_approved) return null; // Jika ditolak, stage tidak berubah

    // Ambil user_id dari submission
    $stmt_user = $pdo->prepare("SELECT user_id FROM internship_submissions WHERE id = ?");
    $stmt_user->execute([$submission_id]);
    $user_id = $stmt_user->fetchColumn();
    if (!$user_id) return null;

    $user = getUserDetails($user_id);
    $current_stage = $user['internship_stage'];
    
    // Logika Transisi Otomatis
    switch ($submission_type) {
        case 'aplikasi_proposal':
            if ($current_stage === '1_pengajuan_aplikasi') return '2_penerbitan_persetujuan';
            break;
        case 'draft_laporan_seminar':
            if ($current_stage === '5_pelaksanaan_magang') return '6_seminar_hasil';
            break;
        case 'laporan_akhir':
        case 'video_testimoni':
            // Khusus Tahap 7: Pindah ke Selesai HANYA JIKA Laporan Akhir DAN Video Testimoni sudah APPROVED
            if ($current_stage === '7_dokumen_akhir') {
                $stmt_check = $pdo->prepare("SELECT COUNT(id) FROM internship_submissions WHERE user_id = ? AND submission_type IN ('laporan_akhir', 'video_testimoni') AND status = 'approved'");
                $stmt_check->execute([$user_id]);
                $approved_count = $stmt_check->fetchColumn();
                
                // Cek apakah dengan submission yang baru di-approve ini, total approved dokumen akhir sudah 2
                if ($approved_count >= 2) { 
                    return '8_selesai';
                }
            }
            break;
    }
    
    return $current_stage; 
}
?>