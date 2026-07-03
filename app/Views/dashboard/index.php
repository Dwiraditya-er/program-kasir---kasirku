<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Dashboard Utama
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-8">

    <div class="relative bg-white rounded-2xl p-6 shadow-sm border border-gray-100 overflow-hidden">
        <div class="relative z-10 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Selamat Datang, <?= session()->get('fullname') ?>! 👋
                </h2>
                <p class="text-gray-500 mt-1">Pantau performa toko Anda secara realtime.</p>
            </div>
            <div class="hidden md:block text-right">
                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wide">
                    Administrator
                </span>
                <p class="text-sm text-gray-400 mt-2">
                    <?php
                    $bulan = [
                        'January' => 'Januari',
                        'February' => 'Februari',
                        'March' => 'Maret',
                        'April' => 'April',
                        'May' => 'Mei',
                        'June' => 'Juni',
                        'July' => 'Juli',
                        'August' => 'Agustus',
                        'September' => 'September',
                        'October' => 'Oktober',
                        'November' => 'November',
                        'December' => 'Desember'
                    ];

                    $tgl = date('d');
                    $blnInggris = date('F');
                    $thn = date('Y');

                    echo $tgl . ' ' . $bulan[$blnInggris] . ' ' . $thn;
                    ?>
                </p>
            </div>
        </div>
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-gray-50 rounded-full blur-2xl opacity-50"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <a href="<?= base_url('report') ?>" class="bg-green-600 rounded-2xl p-6 text-white shadow-md hover:bg-green-700 transition duration-200 block relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-green-100 text-xs font-bold uppercase tracking-wider flex items-center gap-2">Omset Hari Ini</p>
                <h3 class="text-2xl font-bold mt-1">Rp <?= number_format($omset_today, 0, ',', '.') ?></h3>
            </div>
            <div class="absolute right-4 bottom-4 opacity-20">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </a>

        <a href="<?= base_url('report') ?>" class="bg-yellow-500 rounded-2xl p-6 text-white shadow-md hover:bg-yellow-600 transition duration-200 block relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-yellow-100 text-xs font-bold uppercase tracking-wider flex items-center gap-2">Profit Hari Ini</p>
                <h3 class="text-2xl font-bold mt-1">Rp <?= number_format($profit_today, 0, ',', '.') ?></h3>
            </div>
            <div class="absolute right-4 bottom-4 opacity-20">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
        </a>

        <div class="bg-cyan-600 rounded-2xl p-6 text-white shadow-md hover:bg-cyan-700 transition duration-200 relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-cyan-100 text-xs font-bold uppercase tracking-wider flex items-center gap-2">Total Omset (All)</p>
                <h3 class="text-2xl font-bold mt-1">Rp <?= number_format($total_omset, 0, ',', '.') ?></h3>
            </div>
            <div class="absolute right-4 bottom-4 opacity-20">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
        </div>

        <a href="<?= base_url('history') ?>" class="bg-blue-600 rounded-2xl p-6 text-white shadow-md hover:bg-blue-700 transition duration-200 block relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-blue-200 text-xs font-bold uppercase tracking-wider flex items-center gap-2">Transaksi Hari Ini</p>
                <h3 class="text-2xl font-bold mt-1"><?= $trx_today ?> Transaksi</h3>
            </div>
            <div class="absolute right-4 bottom-4 opacity-20">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </div>
        </a>

        <a href="<?= base_url('product/low-stock') ?>" class="bg-orange-600 rounded-2xl p-6 text-white shadow-md hover:bg-orange-700 transition duration-200 block relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-orange-100 text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                    Stok Menipis
                    <?php if($low_stock > 0): ?><span class="bg-white text-orange-600 text-[10px] px-2 py-0.5 rounded-full font-bold animate-pulse">!</span><?php endif; ?>
                </p>
                <h3 class="text-2xl font-bold mt-1"><?= $low_stock ?> Item</h3>
            </div>
            <div class="absolute right-4 bottom-4 opacity-20">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
            </div>
        </a>

        <a href="<?= base_url('product/expired') ?>" class="bg-red-600 rounded-2xl p-6 text-white shadow-md hover:bg-red-700 transition duration-200 block relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-red-100 text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                    Stok Kadaluarsa
                    <?php if(isset($expired_count) && $expired_count > 0): ?>
                        <span class="bg-white text-red-600 text-[10px] px-2 py-0.5 rounded-full font-bold animate-pulse">!</span>
                    <?php endif; ?>
                </p>
                <h3 class="text-2xl font-bold mt-1"><?= isset($expired_count) ? $expired_count : 0 ?> Item</h3>
            </div>
            <div class="absolute right-4 bottom-4 opacity-20">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
        </a>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Tren Penjualan (7 Hari)</h3>
                    <p class="text-xs text-gray-500">Performa omset seminggu terakhir.</p>
                </div>
                <a href="<?= base_url('report') ?>" class="bg-blue-50 text-blue-600 text-xs px-3 py-1.5 rounded-lg font-bold hover:bg-blue-100 transition">Lihat Detail &rarr;</a>
            </div>
            <div class="h-72 w-full">
                <canvas id="weeklyChart"></canvas>
            </div>
            <div class="mt-6 pt-6 border-t border-gray-100 grid grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Total 7 Hari</p>
                    <p class="text-lg font-bold text-gray-800 mt-1" id="statTotal">Rp 0</p>
                </div>
                <div class="border-l border-gray-100">
                    <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Rata-rata</p>
                    <p class="text-lg font-bold text-gray-800 mt-1" id="statAvg">Rp 0</p>
                </div>
                <div class="border-l border-gray-100">
                    <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Tertinggi</p>
                    <p class="text-lg font-bold text-green-600 mt-1" id="statMax">Rp 0</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col h-full">
            <h3 class="text-lg font-bold text-gray-800 mb-6">Transaksi Terakhir</h3>
            <div class="flex-1 overflow-y-auto pr-2 space-y-4 custom-scrollbar" style="max-height: 340px;">
                <?php if(empty($recent_trx)): ?>
                    <div class="text-center py-10">
                        <div class="bg-gray-50 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-gray-400 text-sm">Belum ada transaksi</p>
                    </div>
                <?php else: ?>
                    <?php foreach($recent_trx as $rt): ?>
                        <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-xl transition duration-200 border border-transparent hover:border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="bg-blue-50 text-blue-600 w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs shrink-0">TRX</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800"><?= $rt['invoice_no'] ?></p>
                                    <p class="text-xs text-gray-500"><?= date('H:i', strtotime($rt['created_at'])) ?> • <?= $rt['kasir'] ?></p>
                                </div>
                            </div>
                            <span class="text-green-600 font-bold text-sm bg-green-50 px-2 py-1 rounded-lg">+<?= number_format($rt['total_price'] / 1000, 0) ?>k</span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <a href="<?= base_url('history') ?>" class="mt-6 block w-full py-3 text-center text-sm font-semibold text-blue-600 bg-blue-50 rounded-xl hover:bg-blue-100 transition">Lihat Semua Riwayat</a>
        </div>

    </div>

</div>

<script>
    const chartData = <?= json_encode($chart_data) ?>;
    let totalRevenue = 0; let maxRevenue = 0;
    const totals = chartData.map(item => {
        const val = parseFloat(item.total);
        totalRevenue += val;
        if(val > maxRevenue) maxRevenue = val;
        return val;
    });
    const avgRevenue = totalRevenue / (totals.length || 1); 
    const fmt = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
    
    if(document.getElementById('statTotal')) document.getElementById('statTotal').innerText = fmt.format(totalRevenue);
    if(document.getElementById('statAvg')) document.getElementById('statAvg').innerText = fmt.format(avgRevenue);
    if(document.getElementById('statMax')) document.getElementById('statMax').innerText = fmt.format(maxRevenue);

    const labels = chartData.map(item => { const date = new Date(item.tgl); return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }); });
    const ctx = document.getElementById('weeklyChart').getContext('2d');
    let gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(59, 130, 246, 0.5)'); gradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{ label: 'Pendapatan', data: totals, borderColor: '#3B82F6', backgroundColor: gradient, borderWidth: 3, tension: 0.4, fill: true, pointBackgroundColor: '#ffffff', pointBorderColor: '#3B82F6', pointBorderWidth: 2, pointRadius: 5, pointHoverRadius: 7 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#f3f4f6' }, ticks: { callback: function(value) { if(value >= 1000000) return 'Rp ' + value/1000000 + 'jt'; if(value >= 1000) return 'Rp ' + value/1000 + 'k'; return value; }} },
                x: { grid: { display: false } }
            }
        }
    });
</script>

<?= $this->endSection() ?>