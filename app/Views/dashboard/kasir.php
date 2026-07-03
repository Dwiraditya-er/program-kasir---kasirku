<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Dashboard Kasir
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="space-y-8">

    <div class="bg-gradient-to-r from-blue-600 to-blue-500 rounded-xl p-6 text-white shadow-lg flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold">Halo, <?= session()->get('fullname') ?>! 👋</h2>
            <p class="mt-2 opacity-90">Selamat bekerja, semoga harimu menyenangkan.</p>
        </div>
        <div class="text-right hidden md:block">
            <p class="text-sm font-semibold uppercase tracking-wider opacity-75">HARI INI</p>
            <p class="text-2xl font-bold">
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


    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-green-500 flex items-center gap-4">
            <div class="bg-green-100 p-3 rounded-full text-green-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-bold">PENJUALAN SAYA HARI INI</p>
                <h3 class="text-2xl font-bold text-gray-800">Rp <?= number_format($my_sales, 0, ',', '.') ?></h3>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-purple-500 flex items-center gap-4">
            <div class="bg-purple-100 p-3 rounded-full text-purple-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-bold">TOTAL TRANSAKSI</p>
                <h3 class="text-2xl font-bold text-gray-800"><?= $my_count ?> Transaksi</h3>
            </div>
        </div>
    </div>

    <h3 class="text-lg font-bold text-gray-700 mt-6">Menu Cepat</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        
        <a href="<?= base_url('transaction') ?>" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition transform hover:-translate-y-1 text-center group border border-gray-100">
            <div class="bg-blue-50 text-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <h4 class="font-bold text-gray-800">Transaksi Baru</h4>
            <p class="text-xs text-gray-500 mt-1">Mulai penjualan</p>
        </a>

        <a href="<?= base_url('cashier/product') ?>" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition transform hover:-translate-y-1 text-center group border border-gray-100">
            <div class="bg-green-50 text-green-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-green-600 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <h4 class="font-bold text-gray-800">Cek Harga</h4>
            <p class="text-xs text-gray-500 mt-1">Lihat stok barang</p>
        </a>

        <a href="<?= base_url('cashier/low-stock') ?>" class="relative bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition transform hover:-translate-y-1 text-center group border border-gray-100">
            <?php if (isset($low_stock) && $low_stock > 0) : ?>
                <div class="absolute top-3 right-3 bg-red-600 text-white text-xs font-bold w-6 h-6 flex items-center justify-center rounded-full shadow-md animate-bounce border-2 border-white z-10">
                    <?= $low_stock ?>
                </div>
            <?php endif; ?>

            <div class="bg-red-50 text-red-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-red-600 group-hover:text-white transition duration-300">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h4 class="font-bold text-gray-800">Request Stock</h4>

            <p class="text-xs mt-1">
                <?php if(isset($low_stock) && $low_stock > 0): ?>
                    <span class="text-red-600 font-bold"><?= $low_stock ?> Item Menipis!</span>
                <?php else: ?>
                    <span class="text-gray-500">Lihat stok menipis</span>
                <?php endif; ?>
            </p>
        </a>

        <a href="<?= base_url('history') ?>" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition transform hover:-translate-y-1 text-center group border border-gray-100">
            <div class="bg-yellow-50 text-yellow-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-yellow-600 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h4 class="font-bold text-gray-800">Riwayat</h4>
            <p class="text-xs text-gray-500 mt-1">Lihat penjualan tadi</p>
        </a>

        <a href="<?= base_url('report-shift') ?>" class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition transform hover:-translate-y-1 text-center group border border-gray-100">
            <div class="bg-red-50 text-red-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-red-600 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <h4 class="font-bold text-gray-800">Setoran Akhir</h4>
            <p class="text-xs text-gray-500 mt-1">Laporan tutup shift</p>
        </a>

    </div>

</div>

<?= $this->endSection() ?>