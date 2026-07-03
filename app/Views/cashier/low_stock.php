<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Request Restock<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <h2 class="text-xl font-bold mb-4 text-gray-800">Daftar Barang Stok Menipis</h2>
    
    <?php if(session()->getFlashdata('success')): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-sm font-bold"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 uppercase text-gray-500 font-bold text-xs">
                <tr>
                    <th class="px-4 py-3">Nama Produk</th>
                    <th class="px-4 py-3">Sisa Stok</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($products as $p) : ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-800"><?= $p['name'] ?></td>
                    <td class="px-4 py-3 font-bold text-red-500"><?= $p['stock'] ?></td>
                    <td class="px-4 py-3 text-center">
                        <?php if ($p['is_requested']) : ?>
                            <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-700 px-3 py-1.5 rounded-lg text-xs font-bold cursor-not-allowed opacity-70">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Menunggu Admin
                            </span>
                        <?php else : ?>
                            <a href="<?= base_url('cashier/request-restock/' . $p['id']) ?>" class="inline-flex items-center gap-1 bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-blue-700 transition shadow-sm shadow-blue-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11"></path></svg>
                                Minta Restock
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>