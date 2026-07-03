<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Stok Expired
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                Daftar Barang Kadaluarsa
            </h2>
            <p class="text-sm text-gray-500 mt-1">Barang di bawah ini telah melewati tanggal kadaluarsa dan masih memiliki stok.</p>
        </div>
        
        <a href="<?= base_url('product') ?>" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition text-sm font-medium">
            &larr; Kembali 
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-100">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-red-50 text-red-700 uppercase font-bold text-xs">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Barcode</th>
                    <th class="px-6 py-4">Nama Produk</th>
                    <th class="px-6 py-4">Sisa Stok</th>
                    <th class="px-6 py-4">Tanggal Expired</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if(empty($expired_products)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <svg class="w-10 h-10 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="font-medium">Aman! Tidak ada barang expired hari ini.</span>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($expired_products as $key => $item) : ?>
                    <tr class="hover:bg-red-50/30 transition">
                        <td class="px-6 py-4 font-medium"><?= $key + 1 ?></td>
                        <td class="px-6 py-4 font-mono text-xs bg-gray-50 rounded mx-2"><?= $item['barcode'] ?></td>
                        <td class="px-6 py-4 font-bold text-gray-800"><?= $item['name'] ?></td>
                        <td class="px-6 py-4 font-bold text-red-600"><?= $item['stock'] ?> Unit</td>
                        <td class="px-6 py-4">
                            <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold shadow-sm">
                                <?= date('d M Y', strtotime($item['expired_date'])) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button data-href="<?= base_url('product/delete/' . $item['id']) ?>" class="btn-delete inline-flex items-center gap-2 bg-white border border-red-200 text-red-600 px-3 py-1.5 rounded-lg hover:bg-red-600 hover:text-white transition shadow-sm text-xs font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>