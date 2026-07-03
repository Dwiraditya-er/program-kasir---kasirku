<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Riwayat Barang Masuk
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="space-y-6">

    <div class="flex flex-col md:flex-row justify-between items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Riwayat Restock</h2>
            <p class="text-sm text-gray-500 mt-1">
                <?php if($startDate && $endDate): ?>
                    Menampilkan data: <span class="font-bold text-blue-600"><?= date('d M Y', strtotime($startDate)) ?></span> s/d <span class="font-bold text-blue-600"><?= date('d M Y', strtotime($endDate)) ?></span>
                <?php else: ?>
                    Menampilkan semua riwayat barang masuk.
                <?php endif; ?>
            </p>
        </div>
        <a href="<?= base_url('restock/create') ?>" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-blue-200 transition transform hover:-translate-y-0.5 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Restock Barang
        </a>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form action="" method="get" class="flex flex-col md:flex-row gap-4 items-end">
            
            <div class="w-full md:w-auto">
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Dari Tanggal</label>
                <input type="date" name="start_date" 
                    value="<?= $startDate ?>" 
                    class="w-full md:w-48 px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-gray-700 text-sm">
            </div>

            <div class="w-full md:w-auto">
                <label class="block text-xs font-bold text-blue-600 uppercase mb-2">Sampai Tanggal</label>
                <input type="date" name="end_date" 
                    value="<?= $endDate ?>" 
                    class="w-full md:w-48 px-4 py-2.5 border border-blue-300 bg-blue-50 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-gray-700 text-sm">
            </div>

            <div class="flex gap-2 w-full md:w-auto">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl font-bold transition shadow-lg shadow-blue-200 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Cari
                </button>
                
                <a href="<?= base_url('restock') ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2.5 rounded-xl transition border border-gray-200 flex items-center justify-center" title="Reset Filter">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </a>
            </div>

        </form>
    </div>

    <?php if(!empty($summary)): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php foreach($summary as $sum): ?>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-blue-100 flex items-center justify-between hover:shadow-md transition group">
            <div class="overflow-hidden">
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-1">Top Restock</p>
                <h4 class="font-bold text-gray-800 text-sm truncate w-full" title="<?= esc($sum['product_name']) ?>">
                    <?= esc($sum['product_name']) ?>
                </h4>
            </div>
            <div class="text-right shrink-0 ml-2">
                <div class="inline-block text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded mb-1 border border-blue-100 group-hover:bg-blue-600 group-hover:text-white transition">
                    <?= $sum['frekuensi'] ?>x Masuk
                </div>
                <p class="text-xs text-gray-500">Total: <span class="font-bold text-gray-800"><?= $sum['total_qty'] ?></span></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="bg-green-50 text-green-800 p-4 rounded-xl border border-green-200 flex items-center gap-3 shadow-sm animate-fade-in-down">
            <div class="bg-green-100 p-2 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <span class="font-medium"><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-xs uppercase text-gray-500 font-semibold tracking-wider border-b border-gray-100">
                        <th class="py-4 px-6">Tanggal</th>
                        <th class="py-4 px-6">Nama Barang</th>
                        <th class="py-4 px-6">Supplier</th>
                        <th class="py-4 px-6 text-right">Harga Beli</th>
                        <th class="py-4 px-6 text-center">Qty Masuk</th>
                        <th class="py-4 px-6 text-center bg-blue-50/30 text-blue-600">Total Restock</th> 
                        <th class="py-4 px-6 text-right">Total Modal</th>
                        <th class="py-4 px-6 text-center">Bukti Nota</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-100">
                    <?php if(empty($restocks)): ?>
                        <tr><td colspan="8" class="py-12 text-center text-gray-400 italic">Belum ada riwayat barang masuk pada periode ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($restocks as $row) : ?>
                        <tr class="hover:bg-blue-50/30 transition duration-150 group">
                            
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span class="font-medium text-gray-700"><?= date('d M Y', strtotime($row['date'])) ?></span>
                                </div>
                            </td>

                            <td class="py-4 px-6 font-bold text-gray-800 group-hover:text-blue-600 transition">
                                <?= esc($row['product_name'] ?? '(Produk Terhapus)') ?>
                            </td>

                            <td class="py-4 px-6 text-gray-500">
                                <span class="inline-flex items-center gap-1 bg-gray-100 px-2 py-1 rounded text-xs border border-gray-200 font-medium">
                                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    <?= esc($row['supplier_name'] ?? '-') ?>
                                </span>
                            </td>

                            <td class="py-4 px-6 text-right font-mono text-gray-600">
                                Rp <?= number_format($row['buy_price'], 0, ',', '.') ?>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200 shadow-sm">
                                    + <?= $row['qty'] ?>
                                </span>
                            </td>

                            <td class="py-4 px-6 text-center bg-blue-50/20">
                                <div class="flex flex-col items-center">
                                    <span class="text-blue-700 font-bold text-lg flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                        <?= isset($row['total_cumulative']) ? $row['total_cumulative'] : '-' ?> Pcs
                                    </span>
                                    <span class="text-[10px] text-gray-500 mt-1 bg-white px-2 py-0.5 rounded border border-gray-100 shadow-sm">
                                        Barang sudah restock sebanyak <strong class="text-gray-700"><?= $row['restock_frequency'] ?>x</strong>
                                    </span>
                                </div>
                            </td>

                            <td class="py-4 px-6 text-right font-bold text-gray-800">
                                Rp <?= number_format($row['buy_price'] * $row['qty'], 0, ',', '.') ?>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <?php if($row['nota_image']): ?>
                                    <button onclick="showNota('<?= base_url('uploads/nota/' . $row['nota_image']) ?>')" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-xs font-bold bg-blue-50 px-3 py-1.5 rounded-lg transition hover:bg-blue-100 border border-blue-100 shadow-sm transform hover:scale-105">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        Lihat Foto
                                    </button>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs italic">- Tidak ada -</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<div id="notaModal" class="fixed inset-0 bg-gray-900 bg-opacity-80 hidden z-50 flex items-center justify-center p-4 backdrop-blur-sm transition-opacity duration-300" onclick="closeNota()">
    <div class="relative bg-white p-2 rounded-2xl shadow-2xl max-w-lg w-full transform scale-95 opacity-0 transition-all duration-300" id="notaContent" onclick="event.stopPropagation()">
        <button onclick="closeNota()" class="absolute -top-10 right-0 text-white hover:text-gray-300 transition p-2 bg-gray-800/50 rounded-full"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        <div class="w-full h-auto max-h-[80vh] bg-gray-100 rounded-xl border border-gray-200 overflow-hidden flex items-center justify-center">
            <img id="imgNota" src="" alt="Bukti Nota" class="w-full h-full object-contain" onerror="this.onerror=null; this.src='https://placehold.co/600x400/f3f4f6/9ca3af?text=Foto+Tidak+Ditemukan';">
        </div>
        <div class="flex justify-between items-center mt-3 px-2">
            <p class="text-xs text-gray-400">Bukti Restock</p>
            <button onclick="closeNota()" class="text-xs font-bold text-red-500 hover:underline">Tutup</button>
        </div>
    </div>
</div>

<script>
    function showNota(url) {
        const modal = document.getElementById('notaModal');
        const content = document.getElementById('notaContent');
        document.getElementById('imgNota').src = url;
        modal.classList.remove('hidden');
        setTimeout(() => { content.classList.remove('scale-95', 'opacity-0'); content.classList.add('scale-100', 'opacity-100'); }, 10);
    }
    function closeNota() {
        const modal = document.getElementById('notaModal');
        const content = document.getElementById('notaContent');
        content.classList.remove('scale-100', 'opacity-100'); content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); document.getElementById('imgNota').src = ""; }, 300);
    }
</script>

<?= $this->endSection() ?>