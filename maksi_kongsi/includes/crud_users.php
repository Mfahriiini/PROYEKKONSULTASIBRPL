<?php
// includes/crud_users.php
require_once __DIR__ . '/db.php'; 

/**
 * Membuat user baru di tabel 'users' dan opsional di 'admin_details'.
 */
function createUser($username, $password_plain, $role='user', $fullname='', $email='', $student_id='', $phone='', $jabatan='', $divisi='') {
    global $pdo;
    
    try {
        $pdo->beginTransaction();

        $hash = password_hash($password_plain, PASSWORD_DEFAULT);
        
        // Masukkan data ke tabel utama 'users'
        $stmt_user = $pdo->prepare(
            'INSERT INTO users (username, password, role, fullname, email, student_id, phone, internship_stage) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt_user->execute([$username, $hash, $role, $fullname, $email, $student_id, $phone, '1_pengajuan_aplikasi']);
        
        // Jika role adalah 'admin', masukkan data ke admin_details
        if ($role === 'admin') {
            $admin_id = $pdo->lastInsertId();
            
            $stmt_admin = $pdo->prepare(
                'INSERT INTO admin_details (admin_id, jabatan, divisi) 
                 VALUES (?, ?, ?)'
            );
            $stmt_admin->execute([$admin_id, $jabatan, $divisi]);
        }
        
        $pdo->commit();
        return true;

    } catch (Exception $e) {
        $pdo->rollBack();
        // error_log($e->getMessage()); 
        return false;
    }
}

function updateUser($id, $fullname, $email, $phone, $student_id) {
    global $pdo; 
    $stmt = $pdo->prepare('UPDATE users SET fullname = ?, email = ?, phone = ?, student_id = ? WHERE id = ?');
    return $stmt->execute([$fullname, $email, $phone, $student_id, $id]);
}

function changeUserPassword($id, $new_password_plain) {
    global $pdo; 
    $hash = password_hash($new_password_plain, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
    return $stmt->execute([$hash, $id]);
}

function isUsernameExists($username) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    return (bool) $stmt->fetchColumn(); 
}

function deleteUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    return $stmt->execute([$id]);
}

/**
 * Mengambil semua detail user.
 */
function getUserDetails($id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1'); 
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>