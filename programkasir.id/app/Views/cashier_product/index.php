<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Cek Harga & Stok
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<div class="space-y-6">

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Cek Harga & Stok</h2>
            <p class="text-sm text-gray-500 mt-1">Cari info barang tanpa bisa mengubah data.</p>
        </div>
        
        <div class="w-full md:w-1/3 relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" id="searchInput" onkeyup="searchTable()" class="block w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" placeholder="Ketik Nama / Barcode...">
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="productTable">
                <thead>
                    <tr class="bg-blue-50 border-b border-blue-100 text-xs uppercase text-blue-800 font-semibold tracking-wider">
                        <th class="py-4 px-6 w-16 text-center">No</th>
                        <th class="py-4 px-6">Info Barang</th>
                        <th class="py-4 px-6">Kategori</th>
                        <th class="py-4 px-6 text-right">Harga Jual</th>
                        <th class="py-4 px-6 text-center">Sisa Stok</th>
                        <th class="py-4 px-6 text-center">Detail</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-100">
                    <?php if(empty($products)): ?>
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 italic">
                                Belum ada data produk di sistem.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $i => $item) : ?>
                        <tr class="hover:bg-blue-50/30 transition duration-150 group">
                            <td class="py-4 px-6 text-center font-medium text-gray-400"><?= $i + 1 ?></td>
                            
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden border border-gray-200 shrink-0">
                                        <?php 
                                            $thumbUrl = $item['image'] ? base_url('uploads/products/' . $item['image']) : 'https://placehold.co/100x100/e2e8f0/94a3b8?text=' . substr($item['name'], 0, 1);
                                        ?>
                                        <img src="<?= $thumbUrl ?>" alt="" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-gray-800 text-base group-hover:text-blue-600 transition">
                                            <?= esc($item['name']) ?>
                                        </span>
                                        <span class="font-mono text-xs text-gray-400 tracking-wide">
                                            <?= esc($item['barcode']) ?>
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                    <?= esc($item['category_name'] ?? 'Umum') ?>
                                </span>
                            </td>

                            <td class="py-4 px-6 text-right font-mono font-bold text-slate-700">
                                Rp <?= number_format($item['price'], 0, ',', '.') ?>
                            </td>
                            
                            <td class="py-4 px-6 text-center">
                                <?php if($item['stock'] <= 5): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200 animate-pulse">
                                        ⚠️ <?= $item['stock'] ?> (Tipis)
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                        ✔ <?= $item['stock'] ?>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <?php $itemJson = htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8'); ?>
                                <button onclick="showDetail(<?= $itemJson ?>)" class="p-2 rounded-lg bg-white border border-gray-200 text-gray-500 hover:text-blue-600 hover:border-blue-300 transition shadow-sm" title="Lihat Detail">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="detailModal" class="fixed inset-0 bg-gray-900 bg-opacity-60 hidden z-50 flex items-center justify-center p-4 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl transform transition-all scale-95 opacity-0" id="modalContent">
        
        <div class="flex justify-between items-center p-6 border-b border-gray-100">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Detail Produk</h3>
                <p class="text-sm text-gray-500">Informasi Stok & Harga</p>
            </div>
            <button onclick="closeDetail()" class="text-gray-400 hover:text-red-500 transition p-2 rounded-full hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-1">
                <div class="aspect-square bg-gray-50 rounded-xl border border-gray-200 overflow-hidden flex items-center justify-center shadow-inner mb-3">
                    <img id="modalImg" src="" alt="Foto Produk" class="w-full h-full object-contain">
                </div>
                <div class="bg-white p-2 rounded-lg border border-gray-200 text-center">
                    <div class="flex justify-center overflow-hidden">
                        <svg id="barcode-output" class="w-full h-12"></svg>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2 space-y-5">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Nama Barang</p>
                    <h4 class="text-xl font-bold text-gray-800 leading-snug" id="modalName">-</h4>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <p class="text-xs font-bold text-blue-500 uppercase mb-1">Harga</p>
                        <p class="text-2xl font-bold text-blue-700" id="modalPrice">Rp 0</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <p class="text-xs font-bold text-gray-500 uppercase mb-1">Stok</p>
                        <p class="text-2xl font-bold text-gray-700" id="modalStock">0</p>
                    </div>
                </div>

                <div class="pt-2">
                    <p class="text-gray-400 text-xs font-bold uppercase">Kategori</p>
                    <span class="inline-block mt-1 bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded border border-gray-200 font-semibold" id="modalCategory">-</span>
                </div>
            </div>
        </div>

        <div class="p-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl text-right">
            <button onclick="closeDetail()" class="bg-white border border-gray-300 text-gray-700 font-bold py-2.5 px-6 rounded-xl hover:bg-gray-50 transition shadow-sm">Tutup</button>
        </div>
    </div>
</div>

<script>
    // Fitur Pencarian Tabel Sederhana
    function searchTable() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("searchInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("productTable");
        tr = table.getElementsByTagName("tr");
        for (i = 0; i < tr.length; i++) {
            // Cari di kolom Nama (index 1) dan Barcode (hidden inside index 1 too)
            td = tr[i].getElementsByTagName("td")[1]; 
            if (td) {
                txtValue = td.textContent || td.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }       
        }
    }

    const baseUrl = '<?= base_url() ?>';

    function showDetail(item) {
        document.getElementById('modalName').innerText = item.name;
        document.getElementById('modalStock').innerText = item.stock;
        document.getElementById('modalPrice').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(item.price);
        document.getElementById('modalCategory').innerText = item.category_name ? item.category_name : 'Umum';

        const imgElement = document.getElementById('modalImg');
        if (item.image && item.image !== 'default.png') {
            imgElement.src = baseUrl + 'uploads/products/' + item.image;
        } else {
            imgElement.src = 'https://placehold.co/400x400/e2e8f0/94a3b8?text=' + item.name.charAt(0).toUpperCase();
        }

        try {
            JsBarcode("#barcode-output", item.barcode, {
                format: "CODE128", lineColor: "#333", width: 2, height: 40, displayValue: true, fontSize: 14, margin: 0
            });
        } catch (e) { console.error(e); }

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
</script>

<?= $this->endSection() ?>