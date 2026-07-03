<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Data Kategori
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-semibold text-gray-700">List Kategori Produk</h2>
        <a href="<?= base_url('category/create') ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg flex items-center gap-2 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Tambah Kategori
        </a>
    </div>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Ditolak!</strong>
            <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline"><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 w-16">No</th>
                    <th class="py-3 px-6">Nama Kategori</th>
                    <th class="py-3 px-6 text-center">Jumlah Produk</th> 
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                <?php foreach ($categories as $i => $cat) : ?>
                <tr class="border-b border-gray-200 hover:bg-gray-50 transition duration-150">
                    <td class="py-3 px-6"><?= $i + 1 ?></td>
                    <td class="py-3 px-6 font-medium text-gray-800 text-base">
                        <?= esc($cat['name']) ?>
                    </td>
                    <td class="py-3 px-6 text-center">
                        <?php if($cat['product_count'] > 0): ?>
                            <span class="bg-blue-100 text-blue-800 py-1 px-3 rounded-full text-xs font-bold">
                                <?= $cat['product_count'] ?> Item
                            </span>
                        <?php else: ?>
                            <span class="bg-gray-100 text-gray-500 py-1 px-3 rounded-full text-xs font-bold">
                                Kosong
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center gap-2">
                            <button onclick="showProducts(<?= $cat['id'] ?>, '<?= esc($cat['name']) ?>')" class="w-8 h-8 rounded bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition" title="Lihat Isi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                            <a href="<?= base_url('category/edit/' . $cat['id']) ?>" class="w-8 h-8 rounded bg-yellow-100 text-yellow-600 flex items-center justify-center hover:bg-yellow-200 transition" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </a>
                            <a href="javascript:;" data-href="<?= base_url('category/delete/' . $cat['id']) ?>" class="btn-delete w-8 h-8 rounded bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl transform transition-all scale-95 opacity-0" id="modalContent">
        <div class="flex justify-between items-center p-5 border-b border-gray-200 bg-gray-50 rounded-t-lg">
            <h3 class="text-lg font-bold text-gray-800">
                Produk Kategori: <span id="modalCategoryName" class="text-blue-600"></span>
            </h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-red-500 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-5 max-h-96 overflow-y-auto">
            <table class="w-full text-left text-sm" id="modalTable">
                <thead class="bg-gray-100 text-gray-600 uppercase font-semibold">
                    <tr><th class="px-4 py-2">Barcode</th><th class="px-4 py-2">Nama Barang</th><th class="px-4 py-2 text-right">Harga</th><th class="px-4 py-2 text-center">Stok</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100"></tbody>
            </table>
            <p id="emptyMessage" class="hidden text-center text-gray-400 italic py-8">Tidak ada produk dalam kategori ini.</p>
        </div>
        <div class="p-4 border-t border-gray-200 bg-gray-50 rounded-b-lg text-right">
            <button onclick="closeModal()" class="bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded-lg hover:bg-gray-300 transition">Tutup</button>
        </div>
    </div>
</div>

<script>
    function showProducts(catId, catName) {
        document.getElementById('modalCategoryName').innerText = catName;
        const tbody = document.querySelector('#modalTable tbody');
        const emptyMsg = document.getElementById('emptyMessage');
        const table = document.getElementById('modalTable');
        
        tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4">Memuat data...</td></tr>';
        emptyMsg.classList.add('hidden');
        table.classList.remove('hidden');

        const modal = document.getElementById('productModal');
        const content = document.getElementById('modalContent');
        modal.classList.remove('hidden');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);

        fetch('<?= base_url('category/products/') ?>' + catId)
            .then(response => response.json())
            .then(data => {
                tbody.innerHTML = '';
                if (data.length === 0) {
                    table.classList.add('hidden');
                    emptyMsg.classList.remove('hidden');
                } else {
                    table.classList.remove('hidden');
                    data.forEach(item => {
                        tbody.innerHTML += `<tr><td class="px-4 py-3 text-gray-500">${item.barcode || '-'}</td><td class="px-4 py-3 font-medium text-gray-800">${item.name}</td><td class="px-4 py-3 text-right">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</td><td class="px-4 py-3 text-center"><span class="${item.stock <= 5 ? 'text-red-600 font-bold' : 'text-gray-600'}">${item.stock}</span></td></tr>`;
                    });
                }
            });
    }
    function closeModal() {
        const modal = document.getElementById('productModal');
        const content = document.getElementById('modalContent');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); }, 200);
    }
    // Script Hapus (SweetAlert)
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const url = this.getAttribute('data-href');
                Swal.fire({
                    title: 'Hapus Kategori?', text: "Produk di kategori ini akan kehilangan label kategorinya!", icon: 'warning',
                    showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal'
                }).then((result) => { if (result.isConfirmed) { window.location.href = url; } });
            });
        });
    });
</script>
<?= $this->endSection() ?>