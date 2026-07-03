<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Edit Produk<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    
    <div class="flex justify-between items-start mb-8 border-b border-gray-100 pb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Edit Data Produk</h2>
            <p class="text-sm text-gray-500 mt-1">Perbarui informasi dasar dan harga.</p>
        </div>
        <a href="<?= base_url('product') ?>" class="group flex items-center gap-2 bg-gray-50 text-gray-600 px-4 py-2 rounded-xl hover:bg-gray-100 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Kembali
        </a>
    </div>

    <form action="<?= base_url('product/update/' . $product['id']) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-8 flex items-center gap-6">
            <div class="w-28 h-28 rounded-2xl overflow-hidden border-2 border-dashed border-gray-300 bg-gray-50 flex items-center justify-center relative shrink-0">
                <?php 
                    $fotoLama = $product['image'] ? base_url('uploads/products/' . $product['image']) : '';
                    $classImg = $product['image'] ? '' : 'hidden';
                    $classPlaceholder = $product['image'] ? 'hidden' : '';
                ?>
                <img id="imgPreview" src="<?= $fotoLama ?>" alt="Preview" class="w-full h-full object-cover <?= $classImg ?>">
                <div id="placeholder" class="text-gray-400 text-xs text-center px-2 <?= $classPlaceholder ?>">Ganti Foto</div>
            </div>
            <div class="flex-1">
                <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer transition" accept="image/*" onchange="previewFile(this)">
            </div>
        </div>

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Barcode (Read Only)</label>
                <input type="text" value="<?= $product['barcode'] ?>" class="w-full px-4 py-3 border border-gray-200 bg-gray-100 text-gray-500 rounded-xl cursor-not-allowed" readonly>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Barang</label>
                <input type="text" name="name" value="<?= esc($product['name']) ?>" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                    <select name="category_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white cursor-pointer outline-none">
                        <option value="">-- Tanpa Kategori --</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $product['category_id']) ? 'selected' : '' ?>><?= $cat['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Supplier</label>
                    <select name="supplier_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white cursor-pointer outline-none">
                        <option value="">-- Tanpa Supplier --</option>
                        <?php foreach($suppliers as $sup): ?>
                            <option value="<?= $sup['id'] ?>" <?= ($sup['id'] == $product['supplier_id']) ? 'selected' : '' ?>><?= $sup['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Harga Beli (Modal)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400 font-bold text-sm">Rp</span>
                        <input type="number" name="buy_price" value="<?= $product['buy_price'] ?>" class="w-full pl-9 px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none font-medium" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-green-600 uppercase mb-2">Harga Jual</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400 font-bold text-sm">Rp</span>
                        <input type="number" name="price" value="<?= $product['price'] ?>" class="w-full pl-9 px-4 py-3 border border-green-300 rounded-xl focus:ring-2 focus:ring-green-500 outline-none font-bold text-green-700" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Stok Saat Ini</label>
                    <input type="text" value="<?= $product['stock'] ?>" class="w-full px-4 py-3 border border-yellow-200 bg-yellow-50 text-yellow-700 rounded-xl font-bold cursor-not-allowed" readonly>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-xs font-bold text-red-500 uppercase mb-2">
                Tanggal Expired <span class="text-gray-400 font-normal normal-case">(Opsional)</span>
            </label>
            <input type="date" 
                   name="expired_date" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 outline-none"
                   value="<?= !empty($product['expired_date']) ? date('Y-m-d', strtotime($product['expired_date'])) : '' ?>">
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100">
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3.5 rounded-xl shadow-lg transition transform active:scale-95">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
<script>
    function previewFile(input) {
        const preview = document.getElementById('imgPreview');
        const placeholder = document.getElementById('placeholder');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) { preview.src = e.target.result; preview.classList.remove('hidden'); placeholder.classList.add('hidden'); }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<?= $this->endSection() ?>