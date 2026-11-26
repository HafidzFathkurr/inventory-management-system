/**
 * dashboard.js
 * Menggambar grafik transaksi memakai Chart.js.
 * Data berasal dari variabel "chartData" yang dibuat oleh dashboard.php.
 */
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('transactionChart');
    if (!canvas || typeof chartData === 'undefined') return;

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [
                {
                    label: 'Barang Masuk',
                    data: chartData.stockIn,
                    borderColor: '#16a34a',
                    backgroundColor: 'rgba(22, 163, 74, 0.12)',
                    fill: true,
                    tension: 0.35
                },
                {
                    label: 'Barang Keluar',
                    data: chartData.stockOut,
                    borderColor: '#dc2626',
                    backgroundColor: 'rgba(220, 38, 38, 0.12)',
                    fill: true,
                    tension: 0.35
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });
});