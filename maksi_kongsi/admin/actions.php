<?php
// maksi_kongsi/admin/actions.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/crud_users.php';
require_once __DIR__ . '/../includes/crud_projects.php'; 
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php'); exit;
}

$action = $_POST['action'] ?? null;

// Logika membuat user (tetap sama)
if ($action === 'create_user') {
    $username   = $_POST['username'];
    $password   = $_POST['password'];
    $fullname   = $_POST['fullname'] ?? '';
    $email      = $_POST['email'] ?? '';
    $role       = $_POST['role'] ?? 'user';
    $student_id = $_POST['student_id'] ?? '';
    $phone      = $_POST['phone'] ?? '';
    $jabatan    = $_POST['jabatan'] ?? '';
    $divisi     = $_POST['divisi'] ?? '';

    if (!isUsernameExists($username)) {
        // NOTE: Fungsi createUser di crud_users.php harus diupdate agar menerima lebih banyak parameter
        // Sementara ini, asumsikan sudah diupdate atau biarkan kode ini jika Anda sudah update.
        createUser($username, $password, $role, $fullname, $email, $student_id, $phone, $jabatan, $divisi);
    }
    header('Location: dashboard.php'); exit;
}

// Logika menghapus user (tetap sama)
if ($action === 'delete_user') {
    $id = $_POST['user_id'];
    if ($id) { deleteUserById($id); }
    header('Location: dashboard.php'); exit;
}

// --- LOGIKA BARU UNTUK ALUR MAGANG ---

/**
 * Aksi baru untuk admin memproses submission (Menyetujui/Menolak Link)
 */
if ($action === 'review_submission') {
    $submission_id = $_POST['submission_id'];
    $user_id = $_POST['user_id'];
    $submission_type = $_POST['submission_type'];
    $keputusan = $_POST['keputusan']; // 'approved' atau 'rejected'
    $admin_notes = $_POST['admin_notes'] ?? 'Telah direview.';

    // 1. Update status submission (approved / rejected)
    reviewSubmission($submission_id, $keputusan, $admin_notes);

    // 2. Jika di-approve, majukan user ke tahap selanjutnya
    if ($keputusan === 'approved') {
        // Panggil fungsi getNextStage yang kompleks dari crud_projects.php
        $next_stage = getNextStage($submission_id, $submission_type, true);

        // Jika ada perubahan stage, update
        if ($next_stage) {
            updateUserInternshipStage($user_id, $next_stage);
        }
    }
    
    header('Location: dashboard.php'); exit;
}

/**
 * Aksi baru untuk admin mengubah paksa tahapan user
 */
if ($action === 'manual_update_stage') {
    $user_id = $_POST['user_id'];
    $new_stage = $_POST['new_stage'];
    
    if ($user_id && $new_stage) {
        updateUserInternshipStage($user_id, $new_stage);
    }
    header('Location: dashboard.php'); exit;
}

// Jika tidak ada action yang cocok, kembali ke dashboard
header('Location: dashboard.php');
exit;
?>