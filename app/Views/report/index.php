<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Laporan & Analisis
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-8">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Omset Bulan Ini</p>
                <h3 class="text-2xl font-bold text-gray-800">Rp <?= number_format($omset_month, 0, ',', '.') ?></h3>
            </div>
        </div>

        <div class="bg-gradient-to-r from-emerald-500 to-green-600 p-6 rounded-2xl shadow-lg shadow-green-100 flex items-center gap-4 text-white">
            <div class="p-3 bg-white/20 rounded-xl text-white">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-green-100 uppercase tracking-wider">Keuntungan Bersih</p>
                <h3 class="text-2xl font-bold">Rp <?= number_format($profit_month, 0, ',', '.') ?></h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-purple-50 rounded-xl text-purple-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Transaksi</p>
                <h3 class="text-2xl font-bold text-gray-800"><?= number_format($trx_month) ?> Transaksi</h3>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                <div class="p-2 bg-blue-100 rounded-lg text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                </div>
                Omset vs Profit (Harian)
            </h3>
            <div class="flex items-center gap-3">
                <span class="flex items-center gap-1 text-xs font-medium text-gray-500"><span class="w-3 h-3 rounded-full bg-blue-500"></span> Omset</span>
                <span class="flex items-center gap-1 text-xs font-medium text-gray-500"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Profit</span>
            </div>
        </div>
        <div class="relative h-80 w-full">
            <canvas id="dailySalesChart"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
            <div class="p-6 border-b border-gray-100 bg-gray-50">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Top Performa Kasir
                </h3>
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-sm text-left text-gray-600" id="tableCashier">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4">Nama Kasir</th>
                            <th class="px-6 py-4 text-center">Transaksi</th>
                            <th class="px-6 py-4 text-right">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100"></tbody>
                </table>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center">
            <h3 class="text-lg font-bold text-gray-800 mb-6 w-full text-left flex items-center gap-2">
                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                Persentase Kontribusi
            </h3>
            <div class="h-64 w-64">
                <canvas id="cashierChart"></canvas>
            </div>
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadDailyChart();
        loadCashierChart();
    });

    // 1. Logic Grafik Double Line (Omset & Profit)
    function loadDailyChart() {
        fetch('<?= base_url('report/chart-daily') ?>')
            .then(response => response.json())
            .then(data => {
                
                const labels = data.map(item => {
                    const date = new Date(item.tgl);
                    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
                });

                // Dataset 1: Omset (Biru)
                const dataOmset = data.map(item => item.omset);
                
                // Dataset 2: Profit (Hijau)
                const dataProfit = data.map(item => item.profit);

                const ctx = document.getElementById('dailySalesChart').getContext('2d');
                if (window.myLineChart) window.myLineChart.destroy();

                // Gradient Biru
                let gradientBlue = ctx.createLinearGradient(0, 0, 0, 400);
                gradientBlue.addColorStop(0, 'rgba(59, 130, 246, 0.2)');
                gradientBlue.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

                // Gradient Hijau
                let gradientGreen = ctx.createLinearGradient(0, 0, 0, 400);
                gradientGreen.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
                gradientGreen.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

                window.myLineChart = new Chart(ctx, {
                    type: 'line',
                    data: { 
                        labels: labels, 
                        datasets: [
                            {
                                label: 'Omset',
                                data: dataOmset,
                                borderColor: '#3B82F6', // Biru
                                backgroundColor: gradientBlue,
                                borderWidth: 3,
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#fff',
                                pointBorderColor: '#3B82F6',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6
                            },
                            {
                                label: 'Profit',
                                data: dataProfit,
                                borderColor: '#10B981', // Emerald
                                backgroundColor: gradientGreen,
                                borderWidth: 3,
                                tension: 0.4,
                                fill: true,
                                borderDash: [5, 5], // Garis putus-putus
                                pointBackgroundColor: '#fff',
                                pointBorderColor: '#10B981',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6
                            }
                        ] 
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false }, // Legenda custom di header
                            tooltip: {
                                backgroundColor: 'rgba(255, 255, 255, 0.95)',
                                titleColor: '#1f2937',
                                bodyColor: '#4b5563',
                                borderColor: '#e5e7eb',
                                borderWidth: 1,
                                padding: 12,
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) label += ': ';
                                        label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.raw);
                                        return label;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { 
                                beginAtZero: true, 
                                grid: { borderDash: [4, 4], color: '#f3f4f6' },
                                ticks: { callback: function(value) { return 'Rp ' + (value/1000).toLocaleString('id-ID') + 'k'; } }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });
            });
    }

    // 2. Logic Grafik Donat & Tabel
    function loadCashierChart() {
        fetch('<?= base_url('report/chart-cashier') ?>')
            .then(response => response.json())
            .then(data => {
                let html = '';
                const labels = [];
                const totals = [];

                if (data.length === 0) {
                    html = '<tr><td colspan="3" class="text-center py-6 text-gray-400">Belum ada data.</td></tr>';
                } else {
                    data.forEach((item, index) => {
                        labels.push(item.kasir);
                        totals.push(item.total_pendapatan);
                        
                        // Badge Nomor
                        const colors = ['bg-blue-100 text-blue-600', 'bg-green-100 text-green-600', 'bg-orange-100 text-orange-600'];
                        const badgeColor = colors[index] || 'bg-gray-100 text-gray-600';

                        html += `
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800 flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold ${badgeColor}">
                                        ${index + 1}
                                    </span>
                                    ${item.kasir}
                                </td>
                                <td class="px-6 py-4 text-center font-mono text-gray-500">${item.jumlah_transaksi}</td>
                                <td class="px-6 py-4 text-right font-bold text-blue-600">
                                    Rp ${new Intl.NumberFormat('id-ID').format(item.total_pendapatan)}
                                </td>
                            </tr>
                        `;
                    });
                }
                document.querySelector('#tableCashier tbody').innerHTML = html;

                const ctx = document.getElementById('cashierChart').getContext('2d');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: totals,
                            backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'],
                            hoverOffset: 4,
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
                        },
                        cutout: '70%' // Lubang tengah donat
                    }
                });
            });
    }
</script>

<?= $this->endSection() ?>