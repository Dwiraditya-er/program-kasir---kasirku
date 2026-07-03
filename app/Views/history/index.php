<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Riwayat Penjualan
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="space-y-6">

    <div class="flex flex-col md:flex-row justify-between items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Data Transaksi</h2>
            <p class="text-sm text-gray-500 mt-1">
                Menampilkan data periode: 
                <span class="font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">
                    <?= date('d M Y', strtotime($start_date)) ?>
                </span>
                s/d 
                <span class="font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">
                    <?= date('d M Y', strtotime($end_date)) ?>
                </span>
            </p>
        </div>
        <div class="bg-blue-50 text-blue-700 px-5 py-2.5 rounded-xl font-bold text-sm border border-blue-100 shadow-sm flex items-center gap-2">
            <span>Total:</span>
            <span class="text-lg"><?= count($transactions) ?></span>
            <span>Transaksi</span>
        </div>
    </div>

     <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form action="" method="get" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="w-full md:w-auto">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Dari Tanggal</label>
                <input type="date" name="start_date" value="<?= $start_date ?>" 
                    class="w-full md:w-48 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>
            
            <div class="w-full md:w-auto">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Sampai Tanggal</label>
                <input type="date" name="end_date" value="<?= $end_date ?>" 
                    class="w-full md:w-48 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>

            <div class="flex gap-2 w-full md:w-auto">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-xl font-bold text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-600/20 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Cari
                </button>
                
                <a href="<?= base_url('history') ?>" class="bg-gray-100 text-gray-600 px-4 py-2 rounded-xl font-bold text-sm hover:bg-gray-200 transition border border-gray-200" title="Reset ke Hari Ini">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </a>
            </div>
        </form>
    </div>


    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-xs uppercase text-gray-500 font-semibold tracking-wider border-b border-gray-100">
                        <th class="py-4 px-6 text-center w-24">Jam</th>
                        <th class="py-4 px-6">No. Invoice</th>
                        <th class="py-4 px-6">Kasir</th>
                        <th class="py-4 px-6 text-right">Total Belanja</th>
                        <th class="py-4 px-6 text-right">Uang Masuk</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-100">
                    <?php if(empty($transactions)): ?>
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12 mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                    <p>Tidak ada transaksi pada periode tanggal ini.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $trx) : ?>
                        <tr class="hover:bg-blue-50/30 transition duration-150 group">
                            <td class="py-4 px-6 text-center font-mono text-gray-500 bg-gray-50/50 group-hover:bg-blue-50/30">
                                <?= date('H:i', strtotime($trx['created_at'])) ?>
                            </td>
                            
                            <td class="py-4 px-6">
                                <span class="font-bold text-gray-800 tracking-wide group-hover:text-blue-600 transition">
                                    <?= $trx['invoice_no'] ?>
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-[10px]">
                                        <?= substr($trx['kasir_name'], 0, 1) ?>
                                    </div>
                                    <span class="text-xs font-medium text-gray-600 uppercase">
                                        <?= esc($trx['kasir_name']) ?>
                                    </span>
                                </div>
                            </td>

                            <td class="py-4 px-6 text-right font-bold text-gray-800">
                                Rp <?= number_format($trx['total_price'], 0, ',', '.') ?>
                            </td>
                            <td class="py-4 px-6 text-right text-gray-500 font-medium">
                                Rp <?= number_format($trx['pay_amount'], 0, ',', '.') ?>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <button onclick="reprintStruk('<?= $trx['invoice_no'] ?>')" class="inline-flex items-center gap-1.5 bg-white border border-gray-300 text-gray-700 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-gray-50 hover:text-blue-600 hover:border-blue-300 transition shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                    Cetak
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    </div> <div class="p-4 border-t border-gray-100 bg-gray-50/30">
            <?= $pager->links('history', 'tailwind_pagination') ?>
        </div>
</div>


<script>
    function reprintStruk(invoice) {
        const url = '<?= base_url('transaction/print/') ?>' + invoice;
        window.open(url, '_blank', 'width=400,height=600');
    }
</script>
<?= $this->endSection() ?>