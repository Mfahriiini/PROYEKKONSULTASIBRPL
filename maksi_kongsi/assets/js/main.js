// maksi_kongsi/assets/js/main.js
document.addEventListener('DOMContentLoaded', function() {
    
    // Blok 1: Logika untuk Dashboard Pengguna (HAPUS)
    // Logika ini (updateUserProjects) tidak lagi diperlukan 
    // karena halaman user_dashboard.php sekarang memuat data secara dinamis dari PHP.

    // Blok 2: Logika untuk Statistik di Halaman Utama (TETAP)
    if (document.querySelector('.stats-section')) {
        const totalUsersChart = document.querySelector('#total-users-chart .circle');
        const projectsCompletedChart = document.querySelector('#projects-completed-chart .circle');
        const totalUsersValue = document.getElementById('total-users-value');
        const projectsCompletedValue = document.getElementById('projects-completed-value');

        async function updateHomepageStats() {
            try {
                // Mengambil data dari api_stats.php yang sudah diperbarui
                const response = await fetch('/maksi_kongsi/api_stats.php'); 
                if (!response.ok) return;
                const data = await response.json();

                // Menggunakan key JSON yang baru
                totalUsersValue.textContent = data.total_users;
                projectsCompletedValue.textContent = data.total_completed;

                // Update chart
                updateChart(totalUsersChart, data.total_users, 100); // Asumsi target 100 user
                updateChart(projectsCompletedChart, data.total_completed, 50); // Asumsi target 50 selesai

            } catch (error) { console.error("Gagal mengambil statistik:", error); }
        }

        function updateChart(chartElement, value, targetMax) {
            const percent = Math.min((value / targetMax) * 100, 100);
            chartElement.style.strokeDasharray = `${percent}, 100`;
        }
        
        updateHomepageStats();
        setInterval(updateHomepageStats, 10000); 
    }
});