<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Input Stok<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    
    <div class="flex justify-between items-start mb-8 border-b border-gray-100 pb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Penerimaan Barang</h2>
            <p class="text-sm text-gray-500 mt-1">Catat stok masuk dan update harga modal.</p>
        </div>

        <a href="<?= base_url('restock') ?>" class="group flex items-center gap-2 bg-gray-50 text-gray-600 px-4 py-2 rounded-xl hover:bg-gray-100 hover:text-gray-900 transition-all duration-300 font-medium text-sm">
            <svg class="w-4 h-4 transition-transform duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    <form action="<?= base_url('restock/save') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-red-50 text-red-700 p-4 rounded-xl mb-6 text-sm flex items-center gap-2 border border-red-100 animate-pulse">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="mb-8">
            <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal Terima</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <input type="date" name="date" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-gray-700 font-medium" value="<?= date('Y-m-d') ?>" required>
            </div>
        </div>

        <div class="bg-blue-50/50 p-6 rounded-2xl border border-blue-100 mb-8">
            <div class="flex items-center gap-2 mb-4">
                <div class="p-1.5 bg-blue-100 rounded-lg text-blue-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <h3 class="text-sm font-bold text-blue-800">Cari Produk</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Filter Kategori</label>
                    <div class="relative">
                        <select id="categoryFilter" onchange="filterProducts()" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white appearance-none cursor-pointer text-sm">
                            <option value="">-- Semua Kategori --</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Nama Barang</label>
                    <div class="relative">
                        <select name="product_id" id="productSelect" onchange="autoFillData()" class="w-full px-4 py-3 border border-blue-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white appearance-none cursor-pointer text-sm font-semibold text-gray-800" required>
                            <option value="">-- Cari Barang --</option>
                            <?php foreach($products as $p): ?>
                                <option value="<?= $p['id'] ?>" 
                                        data-cat="<?= $p['category_id'] ?>" 
                                        data-sup="<?= $p['supplier_id'] ?>"
                                        data-stock="<?= $p['stock'] ?>"
                                        data-price="<?= $p['price'] ?>"
                                        data-buy-price="<?= $p['buy_price'] ?>">
                                    <?= $p['barcode'] ?> - <?= $p['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center mt-4 px-1 pt-3 border-t border-blue-100/50">
                <p class="text-xs text-gray-500 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <span id="supplierInfo">Supplier: -</span>
                </p>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-white border border-blue-100 text-blue-600 text-xs font-bold shadow-sm">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <span id="stockInfo">Stok: -</span>
                </span>
            </div>
        </div>

        <input type="hidden" name="supplier_id" id="supplierInput">

        <div class="mb-8">
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Supplier (Bisa Diganti)</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <select name="supplier_id" id="supplierSelect" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white appearance-none cursor-pointer transition" required>
                    <option value="">-- Pilih Supplier --</option>
                    <?php foreach($suppliers as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Harga Beli (Satuan)</label>
                <div class="relative group">
                    <span class="absolute left-3 top-3 text-gray-400 font-bold text-sm group-focus-within:text-blue-500">Rp</span>
                    <input type="number" name="buy_price" id="buyPriceInput" class="w-full pl-9 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition font-mono font-medium" placeholder="0" required>
                </div>
                <p class="text-[10px] text-gray-400 mt-1">Harga modal dari supplier</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-green-600 uppercase mb-2">Harga Jual (Toko)</label>
                <div class="relative group">
                    <span class="absolute left-3 top-3 text-green-500 font-bold text-sm">Rp</span>
                    <input type="number" name="sell_price" id="sellPriceInput" class="w-full pl-9 px-4 py-3 border border-green-300 bg-green-50/30 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 transition font-mono font-bold text-green-700" placeholder="0" required>
                </div>
                <p class="text-[10px] text-green-600 mt-1 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Akan mengupdate master data
                </p>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">QTY Masuk</label>
                <div class="relative group">
                    <span class="absolute left-4 top-3 text-gray-400 text-sm font-bold group-focus-within:text-blue-500">+</span>
                    <input type="number" name="qty" class="w-full pl-10 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition font-bold text-gray-800 text-lg" placeholder="0" min="1" required>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-red-500 uppercase mb-2">
                Tanggal Expired <span class="text-gray-400 font-normal normal-case">(Opsional)</span>
            </label>
            <input type="date" name="expired_date" value="<?= old('expired_date') ?>" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 outline-none">
        </div>


        <div class="mb-8">
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Bukti Transaksi</label>
            
            <div class="flex items-center justify-center w-full">
                <label id="drop-area" for="dropzone-file" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 border-dashed rounded-2xl cursor-pointer bg-gray-50 hover:bg-gray-100 hover:border-blue-400 transition duration-300 relative overflow-hidden group">
                    
                    <div id="upload-placeholder" class="flex flex-col items-center justify-center pt-5 pb-6 group-hover:scale-105 transition-transform duration-300">
                        <div class="p-3 bg-blue-100 rounded-full text-blue-600 mb-3 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <p class="text-sm text-gray-600 font-medium">Klik untuk upload foto nota</p>
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP (Max. 5MB)</p>
                    </div>

                    <img id="image-preview" class="hidden w-full h-full object-contain absolute top-0 left-0 bg-white p-4" />
                    
                    <input id="dropzone-file" type="file" name="nota" class="hidden" accept="image/*" onchange="previewImage(this)" required />
                </label>
            </div>
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition transform hover:-translate-y-0.5 active:scale-95 flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
            Simpan Stok Masuk
        </button>

    </form>
</div>

<script>
    // Data Supplier untuk Auto Select Nama
    const suppliersData = <?= json_encode($suppliers) ?>;

    function previewImage(input) {
        const placeholder = document.getElementById('upload-placeholder');
        const preview = document.getElementById('image-preview');
        const dropArea = document.getElementById('drop-area');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Sembunyikan placeholder, tampilkan gambar
                placeholder.style.display = 'none';
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                
                // Ubah border jadi solid hijau
                dropArea.classList.remove('border-gray-300', 'border-dashed');
                dropArea.classList.add('border-green-500', 'border-solid', 'ring-2', 'ring-green-100');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Logic Filter & Auto-Fill
    let allOptions = []; 
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById('productSelect');
        // Backup opsi produk
        for (let i = 1; i < select.options.length; i++) {
            allOptions.push({
                value: select.options[i].value,
                text: select.options[i].text,
                catId: select.options[i].getAttribute('data-cat'),
                supId: select.options[i].getAttribute('data-sup'),
                stock: select.options[i].getAttribute('data-stock'),
                price: select.options[i].getAttribute('data-price'),
                buyPrice: select.options[i].getAttribute('data-buy-price')
            });
        }

        // Cek Pre-selected
        <?php if(isset($preselected) && $preselected): ?>
            const preId = "<?= $preselected['id'] ?>";
            const preCat = "<?= $preselected['category_id'] ?>";
            if(preCat) { document.getElementById('categoryFilter').value = preCat; filterProducts(); }
            document.getElementById('productSelect').value = preId;
            autoFillData();
        <?php endif; ?>
    });

    function filterProducts() {
        const catId = document.getElementById('categoryFilter').value;
        const productSelect = document.getElementById('productSelect');
        productSelect.innerHTML = '<option value="">-- Cari Barang --</option>';
        
        allOptions.forEach(option => {
            if (catId === "" || option.catId === catId) {
                let newOption = document.createElement('option');
                newOption.value = option.value;
                newOption.text = option.text;
                newOption.setAttribute('data-sup', option.supId);
                newOption.setAttribute('data-stock', option.stock);
                newOption.setAttribute('data-price', option.price);
                newOption.setAttribute('data-buy-price', option.buyPrice);
                productSelect.add(newOption);
            }
        });
    }

    function autoFillData() {
        const productSelect = document.getElementById('productSelect');
        const supplierSelect = document.getElementById('supplierSelect');
        const sellPriceInput = document.getElementById('sellPriceInput');
        const buyPriceInput = document.getElementById('buyPriceInput');
        const stockInfo = document.getElementById('stockInfo');
        const supplierInfo = document.getElementById('supplierInfo');
        
        if (productSelect.selectedIndex > 0) {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const supplierId = selectedOption.getAttribute('data-sup');
            const currentStock = selectedOption.getAttribute('data-stock');
            const currentPrice = selectedOption.getAttribute('data-price');
            const currentBuyPrice = selectedOption.getAttribute('data-buy-price');
            
            // Auto Select Supplier di Dropdown
            if (supplierId) supplierSelect.value = supplierId; else supplierSelect.value = "";

            // Update Text Info
            const supName = suppliersData.find(s => s.id == supplierId)?.name || '-';
            supplierInfo.innerText = "Supplier Asal: " + supName;

            stockInfo.innerText = "Stok: " + currentStock;
            sellPriceInput.value = currentPrice;
            buyPriceInput.value = currentBuyPrice; // Isi harga beli terakhir
        } else {
            supplierSelect.value = "";
            supplierInfo.innerText = "Supplier: -";
            stockInfo.innerText = "Stok: -";
            sellPriceInput.value = "";
            buyPriceInput.value = "";
        }
    }
</script>
<?= $this->endSection() ?>