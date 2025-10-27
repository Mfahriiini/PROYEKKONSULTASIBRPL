<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MaksiKongsi - Platform Magang BRPL</title>
  
  <link rel="stylesheet" href="/maksi_kongsi/assets/css/style.css?v=<?php echo time(); ?>">
  
  <script defer src="/maksi_kongsi/assets/js/main.js"></script>
</head>
<body>
  <header class="header">
    <div class="brand">MaksiKongsi BRPL</div>
    <nav>
      <a href="/maksi_kongsi/index.php">Home</a>
      <?php if(isset($_SESSION['user'])): ?>
        <?php if($_SESSION['user']['role'] === 'admin'): ?>
          <a href="/maksi_kongsi/admin/dashboard.php">Admin Dashboard</a>
        <?php else: ?>
          <a href="/maksi_kongsi/user_dashboard.php">My Dashboard</a>
        <?php endif; ?>
        <a href="/maksi_kongsi/logout.php">Logout</a>
      <?php else: ?>
        <a href="/maksi_kongsi/login.php">Login</a>
        <a href="/maksi_kongsi/register.php">Register</a>
      <?php endif; ?>
    </nav>
  </header>