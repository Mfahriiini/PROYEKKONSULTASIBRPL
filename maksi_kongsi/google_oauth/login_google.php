<?php
// maksi_kongsi/google_oauth/login_google.php
require_once 'config.php';

// Parameter untuk permintaan otorisasi Google
$params = [
    'response_type' => 'code',
    'client_id'     => GOOGLE_CLIENT_ID,
    'redirect_uri'  => GOOGLE_REDIRECT_URI,
    'scope'         => 'email profile', // Meminta akses ke email dan info profil
    'access_type'   => 'offline',
    'prompt'        => 'select_account' 
];

// Buat URL otorisasi dan arahkan user ke sana
$auth_url = GOOGLE_AUTH_URL . '?' . http_build_query($params);
header('Location: ' . $auth_url);
exit;
?>