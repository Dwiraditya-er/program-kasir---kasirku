<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Riwayat Transaksi
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="space-y-6">

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            
            <div>
                <h2 class="text-xl font-bold text-gray-800">Riwayat Transaksi</h2>
                <p class="text-sm text-gray-500">Lihat laporan penjualan berdasarkan periode waktu.</p>
            </div>

            <form action="" method="GET" class="flex flex-col md:flex-row gap-3 items-end w-full md:w-auto">
                <div>
                    <label class="text-xs font-bold text-gray-600 uppercase">Dari Tanggal</label>
                    <input type="date" name="start_date" value="<?= $start_date ?? date('Y-m-01') ?>" class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2 border">
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-600 uppercase">Sampai</label>
                    <input type="date" name="end_date" value="<?= $end_date ?? date('Y-m-d') ?>" class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2 border">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-bold hover:bg-blue-700 transition shadow-md flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl p-5 text-white shadow-lg">
            <p class="text-sm font-medium opacity-90">Total Omset Periode Ini</p>
            <h3 class="text-3xl font-bold mt-1">Rp <?= number_format($total_omset, 0, ',', '.') ?></h3>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Jumlah Transaksi</p>
            <h3 class="text-3xl font-bold mt-1 text-gray-800"><?= count($transactions) ?> <span class="text-lg font-normal text-gray-500">Trx</span></h3>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-700">Data Transaksi</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-6 py-4">No. Invoice</th>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Kasir</th>
                        <th class="px-6 py-4">Total Belanja</th>
                        <th class="px-6 py-4 text-center">Metode</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(empty($transactions)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                Tidak ada data transaksi pada periode ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($transactions as $trx): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-mono text-sm font-bold text-blue-600">
                                #<?= $trx['id'] ?> </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <div class="font-bold"><?= date('d M Y', strtotime($trx['created_at'])) ?></div>
                                <div class="text-xs text-gray-400"><?= date('H:i', strtotime($trx['created_at'])) ?> WITA</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold">
                                        <?= substr($trx['kasir'], 0, 1) ?>
                                    </div>
                                    <?= $trx['kasir'] ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-green-600">
                                Rp <?= number_format($trx['total_price'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600">
                                    Cash
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="#" class="text-blue-500 hover:text-blue-700 font-bold text-sm">Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?= $this->endSection() ?>