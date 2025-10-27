<?php
// maksi_kongsi/google_oauth/config.php
// FILE INI BERISI KREDENSIAL RAHASIA. JANGAN DIBAGIKAN!

// Ganti nilai-nilai berikut dengan Kredensial Google Anda
define('GOOGLE_CLIENT_ID', '80615413815-t9hg7j2utp4i0t383evv7ttcpau7bcem.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', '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');
define('GOOGLE_REDIRECT_URI', 'http://localhost/maksi_kongsi/google_oauth/callback.php');

// URL API Google
define('GOOGLE_AUTH_URL', 'https://accounts.google.com/o/oauth2/auth');
define('GOOGLE_TOKEN_URL', 'https://oauth2.googleapis.com/token');
define('GOOGLE_USERINFO_URL', 'https://www.googleapis.com/oauth2/v2/userinfo');
?>