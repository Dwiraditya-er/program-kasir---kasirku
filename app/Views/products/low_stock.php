<?= $this->extend('layout/template'); ?>
<?= $this->section('title') ?>Stok Menipis<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="space-y-6 relative">

    <div id="requestModal" class="hidden fixed top-24 left-0 right-0 z-50 mx-auto max-w-5xl px-4 transition-all duration-300 ease-in-out transform">
        <div class="bg-white rounded-2xl shadow-[0_20px_60px_-15px_rgba(0,0,0,0.15)] border border-gray-100 overflow-hidden ring-1 ring-black/5">
            <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                    </span>
                    Permintaan Restock dari Kasir
                </h3>
                <button type="button" onclick="toggleModal()" class="text-gray-400 hover:text-gray-600 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="bg-slate-50/50 px-6 py-4 max-h-[60vh] overflow-y-auto custom-scrollbar">
                <?php if(empty($requests)): ?>
                    <div class="text-center py-8">
                        <p class="text-gray-400 text-sm">Tidak ada permintaan aktif.</p>
                    </div>
                <?php else: ?>
                    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold border-b border-gray-100">
                                <tr>
                                    <th class="px-5 py-3">Kasir</th>
                                    <th class="px-5 py-3">Produk</th>
                                    <th class="px-5 py-3 text-center">Sisa Stok</th>
                                    <th class="px-5 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach ($requests as $r) : ?>
                                <tr class="hover:bg-blue-50 transition group">
                                    <td class="px-5 py-3">
                                        <div class="font-bold text-gray-800"><?= $r['cashier_name'] ?></div>
                                        <div class="text-[10px] text-gray-400"><?= date('H:i', strtotime($r['created_at'])) ?></div>
                                    </td>
                                    <td class="px-5 py-3 font-medium text-gray-700"><?= $r['product_name'] ?></td>
                                    <td class="px-5 py-3 text-center">
                                        <span class="bg-red-100 text-red-600 px-2.5 py-1 rounded-lg text-xs font-bold border border-red-200">
                                            <?= $r['current_stock'] ?>
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-center">
                                        <a href="<?= base_url('restock/create/' . $r['product_id']) ?>" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-md shadow-blue-100 transition active:scale-95">
                                            Restock
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
            
            <div class="flex items-center gap-3 w-full md:w-auto">
                <div class="bg-orange-50 text-orange-600 p-2 rounded-xl shrink-0 border border-orange-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Daftar Stok Menipis</h2>
                    <p class="text-sm text-gray-500">Barang dengan stok kurang dari 10.</p>
                </div>
            </div>

            <div class="flex items-center gap-3 w-full md:w-auto justify-end">
                
                <?php if (!empty($requests)) : ?>
                    <button onclick="toggleModal()" class="relative group bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 p-2.5 rounded-xl transition shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="absolute -top-2 -right-2 flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-[10px] font-bold text-white shadow-sm ring-2 ring-white animate-bounce">
                            <?= count($requests) ?>
                        </span>
                    </button>
                <?php endif; ?>

                <a href="<?= base_url('restock/create') ?>" class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-blue-200 hover:shadow-blue-300 transition transform active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Restock Manual
                </a>
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 uppercase text-gray-500 font-bold text-xs">
                    <tr>
                        <th class="px-6 py-4">Info Barang</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Supplier</th>
                        <th class="px-6 py-4 text-center">Sisa Stok</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(empty($products)): ?>
                        <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <svg class="w-10 h-10 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="font-medium">Aman! Stok barang terkendali.</span>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($products as $p) : ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-bold text-gray-800"><?= $p['name'] ?></td>
                            <td class="px-6 py-4">
                                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs"><?= $p['category_name'] ?></span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <?= $p['supplier_name'] ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold flex items-center justify-center gap-1 w-fit mx-auto">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    <?= $p['stock'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="<?= base_url('restock/create/' . $p['id']) ?>" class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1 mx-auto w-24">
                                    + Restock
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    function toggleModal() {
        const modal = document.getElementById('requestModal');
        modal.classList.toggle('hidden');
    }
</script>

<?= $this->endSection(); ?>