<?php
require 'includes/db.php';
require 'includes/header.php';
?>
<link rel="stylesheet" href="assets/css/landing.css">

<section class="hero">
  <div class="left">
    <h1>MaksiKongsi — Platform Magang BRPL</h1>
    <p>Daftarkan dirimu, unggah laporan, dan pantau perkembangan magang secara terstruktur dan profesional.</p>
    <div>
      <a class="btn" href="register.php">Daftar Sekarang</a>
      <a class="btn secondary" href="login.php" style="margin-left:8px;">Login</a>
    </div>
  </div>
  <div class="right">
    <img src="assets/img/logooooo.jpg" alt="Ilustrasi BRPL" style="width:100%;max-width:450px;">
  </div>
</section>

<section class="stats-section">
    <h2>Aktivitas Platform Terkini</h2>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="chart" id="total-users-chart" data-percent="0">
                <svg viewBox="0 0 36 36">
                    <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                    <path class="circle" stroke-dasharray="0, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                </svg>
                <div class="chart-text" id="total-users-value">0</div>
            </div>
            <h3>Total Peserta</h3>
            <p>Jumlah seluruh mahasiswa yang terdaftar di platform.</p>
        </div>
        <div class="stat-card">
            <div class="chart" id="projects-completed-chart" data-percent="0">
                <svg viewBox="0 0 36 36">
                    <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                    <path class="circle" stroke-dasharray="0, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                </svg>
                <div class="chart-text" id="projects-completed-value">0</div>
            </div>
            <h3>Proyek Selesai</h3>
            <p>Total laporan & proyek yang telah diselesaikan oleh peserta.</p>
        </div>
    </div>
</section>

<section class="activities-section">
    <h2>Kegiatan & Fitur Unggulan</h2>
    <div class="activities-container">
        <div class="activity-card">
            <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=2069&auto=format&fit=crop" alt="Pendaftaran">
            <div class="card-content">
                <h3>Pendaftaran Online</h3>
                <p>Mahasiswa dapat mendaftar secara mandiri melalui sistem yang terintegrasi.</p>
            </div>
        </div>
        <div class="activity-card">
            <img src="https://images.unsplash.com/photo-1554224155-1696413565d3?q=80&w=2070&auto=format&fit=crop" alt="Upload Laporan">
            <div class="card-content">
                <h3>Upload Laporan Progres</h3>
                <p>Kirimkan laporan kemajuan mingguan atau bulanan dengan mudah.</p>
            </div>
        </div>
        <div class="activity-card">
            <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?q=80&w=2070&auto=format&fit=crop" alt="Monitoring">
            <div class="card-content">
                <h3>Monitoring Real-time</h3>
                <p>Pembimbing dapat memantau dan mengubah status progres magang.</p>
            </div>
        </div>
        </div>
</section>

<?php require 'includes/footer.php'; ?>