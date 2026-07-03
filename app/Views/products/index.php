<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Data Produk<?= $this->endSection() ?>

<?= $this->section('content') ?>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<div class="space-y-6">

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Produk</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data master barang, harga, dan profit margin.</p>
        </div>
        
        <div class="flex flex-col md:flex-row items-center gap-3 w-full md:w-auto">
            <div class="relative w-full md:w-64">
            </div>
            <a href="<?= base_url('product/create') ?>" class="w-full md:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-blue-200 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Tambah Produk
            </a>
        </div>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="bg-green-50 text-green-800 p-4 rounded-xl border border-green-200 flex items-center gap-3 shadow-sm animate-fade-in-down">
            <div class="bg-green-100 p-2 rounded-full"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
            <span class="font-medium"><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="productTable">
                <thead>
                    <tr class="bg-gray-50/50 text-xs uppercase text-gray-500 font-semibold tracking-wider border-b border-gray-100">
                        <th class="py-4 px-6 w-16 text-center">No</th>
                        <th class="py-4 px-6">Info Barang</th>
                        <th class="py-4 px-6">Kategori</th> <th class="py-4 px-6">Supplier</th>
                        <th class="py-4 px-6 text-right">Analisa Harga</th>
                        <th class="py-4 px-6 text-center">Stok</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-100">
                    <?php foreach ($products as $i => $item) : ?>
                    <tr class="hover:bg-blue-50/30 transition duration-150 group">
                        <td class="py-4 px-6 text-center font-medium text-gray-400"><?= $i + 1 ?></td>
                        
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden border border-gray-200 shrink-0">
                                    <?php $thumbUrl = $item['image'] ? base_url('uploads/products/' . $item['image']) : 'https://placehold.co/100x100/e2e8f0/94a3b8?text=' . substr($item['name'], 0, 1); ?>
                                    <img src="<?= $thumbUrl ?>" alt="" class="w-full h-full object-cover">
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-800 text-base group-hover:text-blue-600 transition truncate w-40 md:w-full"><?= esc($item['name']) ?></span>
                                    <span class="font-mono text-xs text-gray-400 tracking-wide bg-gray-100 px-1.5 rounded w-fit"><?= esc($item['barcode']) ?></span>
                                </div>
                            </div>
                        </td>

                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                <?= esc($item['category_name'] ?? 'Umum') ?>
                            </span>
                        </td>

                        <td class="py-4 px-6 text-xs text-gray-500">
                            <div class="flex items-center gap-1">
                                <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <?= esc($item['supplier_name'] ?? '-') ?>
                            </div>
                        </td>

                        <td class="py-4 px-6 text-right">
                            <div class="flex flex-col items-end">
                                <span class="font-bold text-gray-800 text-sm">Rp <?= number_format($item['price'], 0, ',', '.') ?></span>
                                <span class="text-xs text-gray-400 line-through decoration-red-300">Rp <?= number_format($item['buy_price'], 0, ',', '.') ?></span>
                                
                                <?php $profit = $item['price'] - $item['buy_price']; ?>
                                <span class="text-[10px] font-bold <?= $profit > 0 ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50' ?> px-1.5 rounded mt-1">
                                    <?= $profit > 0 ? '+' : '' ?>Rp <?= number_format($profit, 0, ',', '.') ?>
                                </span>
                            </div>
                        </td>
                        
                        <td class="py-4 px-6 text-center">
                            <?php if($item['stock'] <= 5): ?>
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200 animate-pulse"><?= $item['stock'] ?></span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200"><?= $item['stock'] ?></span>
                            <?php endif; ?>
                        </td>

                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-2 opacity-80 group-hover:opacity-100 transition">
                                <?php $itemJson = htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8'); ?>
                                <button onclick="showDetail(<?= $itemJson ?>)" class="p-2 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-500 hover:text-white transition shadow-sm border border-blue-100"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg></button>
                                <a href="<?= base_url('product/edit/' . $item['id']) ?>" class="p-2 rounded-lg bg-yellow-50 text-yellow-600 hover:bg-yellow-500 hover:text-white transition shadow-sm border border-yellow-100"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg></a>
                                <a href="javascript:;" data-href="<?= base_url('product/delete/' . $item['id']) ?>" class="btn-delete p-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-500 hover:text-white transition shadow-sm border border-red-200 hover:border-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="detailModal" class="fixed inset-0 bg-gray-900 bg-opacity-75 hidden z-50 flex items-center justify-center p-4 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg transform transition-all scale-95 opacity-0" id="modalContent">
        <div class="flex justify-between items-center p-6 border-b border-gray-100">
            <h3 class="text-xl font-bold text-gray-800">Detail Produk</h3>
            <button onclick="closeDetail()" class="text-gray-400 hover:text-red-500 transition"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-1">
                <div class="aspect-square bg-gray-50 rounded-xl border border-gray-200 overflow-hidden flex items-center justify-center shadow-inner mb-3">
                    <img id="modalImg" src="" alt="Foto Produk" class="w-full h-full object-contain">
                </div>
                <div class="bg-white p-2 rounded-lg border border-gray-200 text-center">
                    <div class="flex justify-center overflow-hidden"><svg id="barcode-output" class="w-full h-12"></svg></div>
                </div>
            </div>
            <div class="md:col-span-2 space-y-4">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Nama Barang</p>
                    <h4 class="text-xl font-bold text-gray-800 leading-snug" id="modalName">-</h4>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <p class="text-xs font-bold text-blue-500 uppercase mb-1">Harga Jual</p>
                        <p class="text-2xl font-bold text-blue-700" id="modalPrice">Rp 0</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <p class="text-xs font-bold text-gray-500 uppercase mb-1">Harga Beli</p>
                        <p class="text-lg font-bold text-gray-600" id="modalBuyPrice">Rp 0</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-2 text-sm pt-2">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Kategori</p>
                        <span class="inline-block mt-1 bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded border border-gray-200 font-semibold" id="modalCategory">-</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Supplier</p>
                        <p class="text-gray-700 font-medium mt-1" id="modalSupplier">-</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="p-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl text-right">
            <button onclick="closeDetail()" class="bg-white border border-gray-300 text-gray-700 font-bold py-2.5 px-6 rounded-xl hover:bg-gray-100 transition shadow-sm">Tutup</button>
        </div>
    </div>
</div>

<script>
    function searchTable() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("searchInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("productTable");
        tr = table.getElementsByTagName("tr");
        for (i = 0; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td")[1];
            if (td) {
                txtValue = td.textContent || td.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) { tr[i].style.display = ""; } else { tr[i].style.display = "none"; }
            }       
        }
    }

    const baseUrl = '<?= base_url() ?>';
    function showDetail(item) {
        document.getElementById('modalName').innerText = item.name;
        document.getElementById('modalPrice').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(item.price);
        // Tampilkan Harga Beli
        document.getElementById('modalBuyPrice').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(item.buy_price);
        document.getElementById('modalCategory').innerText = item.category_name ? item.category_name : 'Umum';
        document.getElementById('modalSupplier').innerText = item.supplier_name ? item.supplier_name : '-';

        const imgElement = document.getElementById('modalImg');
        if (item.image && item.image !== 'default.png') { imgElement.src = baseUrl + 'uploads/products/' + item.image; } else { imgElement.src = 'https://placehold.co/400x400/e2e8f0/94a3b8?text=' + item.name.charAt(0).toUpperCase(); }

        try { JsBarcode("#barcode-output", item.barcode, { format: "CODE128", lineColor: "#333", width: 2, height: 40, displayValue: true }); } catch (e) {}

        const modal = document.getElementById('detailModal');
        const content = document.getElementById('modalContent');
        modal.classList.remove('hidden');
        setTimeout(() => { content.classList.remove('scale-95', 'opacity-0'); content.classList.add('scale-100', 'opacity-100'); }, 10);
    }
    function closeDetail() {
        const modal = document.getElementById('detailModal');
        const content = document.getElementById('modalContent');
        content.classList.remove('scale-100', 'opacity-100'); content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); }, 200);
    }
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const url = this.getAttribute('data-href');
                Swal.fire({ title: 'Hapus Produk?', text: "Data akan dihapus permanen!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Ya, Hapus!' }).then((result) => { if (result.isConfirmed) { window.location.href = url; } });
            });
        });
    });
</script>

<?= $this->endSection() ?>