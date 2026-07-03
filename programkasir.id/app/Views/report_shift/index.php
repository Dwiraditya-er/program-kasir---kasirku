<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Laporan Shift
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto space-y-8">

    <div class="flex flex-col md:flex-row justify-between items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Laporan Akhir Shift</h2>
            <p class="text-sm text-gray-500 mt-1">
                Kasir: <span class="font-bold text-blue-600"><?= session()->get('fullname') ?></span> &nbsp;|&nbsp; 
                Tanggal: <span class="font-medium text-gray-700"><?= $date ?></span>
            </p>
        </div>
        <button onclick="window.print()" class="bg-gray-800 text-white font-bold py-2.5 px-6 rounded-xl hover:bg-gray-900 transition flex items-center gap-2 shadow-lg shadow-gray-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Laporan
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Jumlah transaksi</p>
                <h3 class="text-2xl font-bold text-gray-800"><?= number_format($summary['jumlah']) ?></h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-yellow-400 flex items-center gap-4">
            <div class="p-3 bg-yellow-50 rounded-xl text-yellow-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Uang Diterima</p>
                <h3 class="text-2xl font-bold text-yellow-600">Rp <?= number_format($summary['uang_fisik'], 0, ',', '.') ?></h3>
                <p class="text-[10px] text-gray-400 mt-0.5">Uang fisik dari pembeli</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-green-500 flex items-center gap-4">
            <div class="p-3 bg-green-50 rounded-xl text-green-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Setoran (Omset)</p>
                <h3 class="text-2xl font-bold text-green-600">Rp <?= number_format($summary['omset'], 0, ',', '.') ?></h3>
                <p class="text-[10px] text-gray-400 mt-0.5">Setelah dikurangi kembalian</p>
            </div>
        </div>

    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex items-center gap-2">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            <h3 class="font-bold text-gray-800">Rincian Barang Terjual</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white text-xs uppercase text-gray-500 font-semibold border-b border-gray-100">
                        <th class="px-6 py-4">Nama Barang</th>
                        <th class="px-6 py-4 text-center">Barcode</th>
                        <th class="px-6 py-4 text-center">Qty Terjual</th>
                        <th class="px-6 py-4 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-50">
                    <?php if(empty($items)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-8 text-gray-400 italic">Belum ada penjualan hari ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($items as $item): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-800"><?= $item['name'] ?></td>
                            <td class="px-6 py-4 text-center font-mono text-xs"><?= $item['barcode'] ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-blue-100 text-blue-700 py-1 px-3 rounded-lg font-bold text-xs">
                                    <?= $item['total_qty'] ?> Pcs
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-gray-700">
                                Rp <?= number_format($item['total_sales'], 0, ',', '.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<style>
    @media print {
        aside, header, button { display: none !important; }
        body { background: white; -webkit-print-color-adjust: exact; }
        .shadow-sm, .shadow-lg, .border { box-shadow: none !important; border: none !important; }
        .max-w-5xl { max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
    }
</style>

<?= $this->endSection() ?>