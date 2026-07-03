<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Approval Restock<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            Permintaan Restock Masuk
            <?php if(!empty($requests)): ?>
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                </span>
            <?php endif; ?>
        </h2>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded-xl mb-4 text-sm font-bold border border-green-200">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded-xl mb-4 text-sm font-bold border border-red-200">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if(empty($requests)): ?>
        <div class="flex flex-col items-center justify-center py-12 border-2 border-dashed border-gray-200 rounded-xl bg-gray-50">
            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-gray-500 font-medium">Tidak ada permintaan restock baru.</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 uppercase text-gray-500 font-bold text-xs">
                    <tr>
                        <th class="px-6 py-4">Waktu & Kasir</th>
                        <th class="px-6 py-4">Nama Produk</th>
                        <th class="px-6 py-4 text-center">Stok Saat Ini</th>
                        <th class="px-6 py-4" width="200">Jml Masuk (Admin)</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($requests as $r) : ?>
                    <tr class="hover:bg-blue-50/30 transition group">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800"><?= $r['cashier_name'] ?></div>
                            <div class="text-xs text-gray-400"><?= date('d M H:i', strtotime($r['created_at'])) ?></div>
                        </td>
                        
                        <td class="px-6 py-4 font-medium text-gray-700">
                            <?= $r['product_name'] ?>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs font-bold">
                                <?= $r['current_stock'] ?>
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <form action="<?= base_url('restock/approve') ?>" method="post" id="form-<?= $r['id'] ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="request_id" value="<?= $r['id'] ?>">
                                <input type="hidden" name="product_id" value="<?= $r['product_id'] ?>">
                                
                                <div class="relative">
                                    <input type="number" name="quantity" class="w-full pl-3 pr-10 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none font-bold text-gray-700" placeholder="0" required min="1">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="text-gray-400 text-xs">Pcs</span>
                                    </div>
                                </div>
                            </form>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <button type="submit" form="form-<?= $r['id'] ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-md shadow-blue-200 transition transform active:scale-95 flex items-center gap-2 mx-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Approve
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>