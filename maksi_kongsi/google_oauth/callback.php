<?php
// maksi_kongsi/google_oauth/callback.php
require_once '../includes/db.php';
require_once '../includes/crud_users.php'; // Digunakan untuk fungsi helper
require_once 'config.php';
session_start();

if (!isset($_GET['code'])) {
    header('Location: ../login.php?error=Akses Google Dibatalkan');
    exit;
}

$code = $_GET['code'];

// 1. TUKAR CODE DENGAN ACCESS TOKEN
$token_params = [
    'code'          => $code,
    'client_id'     => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri'  => GOOGLE_REDIRECT_URI,
    'grant_type'    => 'authorization_code'
];

$ch = curl_init(GOOGLE_TOKEN_URL);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_params));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// Tambahan: Pastikan cURL mengabaikan verifikasi SSL jika menggunakan localhost (tidak disarankan di produksi)
// curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
$response = curl_exec($ch);
curl_close($ch);

$token_data = json_decode($response, true);
if (!isset($token_data['access_token'])) {
    header('Location: ../login.php?error=Gagal mendapatkan token dari Google.');
    exit;
}
$access_token = $token_data['access_token'];

// 2. GUNAKAN ACCESS TOKEN UNTUK MENDAPATKAN INFO USER
$userinfo_url = GOOGLE_USERINFO_URL . '?access_token=' . $access_token;
$ch = curl_init($userinfo_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Tambahan: Jika perlu
$user_info_response = curl_exec($ch);
curl_close($ch);

$google_user = json_decode($user_info_response, true);
$google_id = $google_user['id'] ?? null;
$google_email = $google_user['email'] ?? null;
$google_name = $google_user['name'] ?? null;
$google_picture = $google_user['picture'] ?? 'default.png';

if (!$google_id) {
    header('Location: ../login.php?error=Gagal mendapatkan ID Google.');
    exit;
}

// 3. LOGIKA LOGIN / REGISTRASI OTOMATIS
$stmt = $pdo->prepare('SELECT * FROM users WHERE google_id = ?');
$stmt->execute([$google_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    // LOGIN SUKSES
    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'role' => $user['role'],
        'fullname' => $user['fullname']
    ];
    
    if ($user['role'] === 'admin') {
        header('Location: ../admin/dashboard.php');
    } else {
        header('Location: ../user_dashboard.php');
    }
    exit;
    
} else {
    // REGISTRASI PERTAMA KALI -> Arahkan ke halaman pelengkap data
    $_SESSION['temp_oauth_data'] = [
        'google_id' => $google_id,
        'email'     => $google_email,
        'fullname'  => $google_name,
        'photo_path'=> $google_picture,
        'username'  => explode('@', $google_email)[0] 
    ];
    header('Location: ../register_oauth.php');
    exit;
}
?>