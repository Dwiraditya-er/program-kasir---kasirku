<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Tambah Produk Baru<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    
    <div class="flex justify-between items-start mb-8 border-b border-gray-100 pb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Tambah Produk Baru</h2>
            <p class="text-sm text-gray-500 mt-1">Isi informasi produk dengan lengkap.</p>
        </div>
        <a href="<?= base_url('product') ?>" class="group flex items-center gap-2 bg-gray-50 text-gray-600 px-4 py-2 rounded-xl hover:bg-gray-100 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Kembali
        </a>
    </div>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700"><?= session()->getFlashdata('error') ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('product/save') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-8 flex items-center gap-6">
            <div class="w-28 h-28 rounded-2xl overflow-hidden border-2 border-dashed border-gray-300 bg-gray-50 flex items-center justify-center relative shrink-0">
                <img id="imgPreview" src="#" alt="Preview" class="w-full h-full object-cover hidden">
                <div id="placeholder" class="text-gray-400 text-xs text-center px-2">Upload Foto</div>
            </div>
            <div class="flex-1">
                <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer transition" accept="image/*" onchange="previewFile(this)">
            </div>
        </div>

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Barcode / Kode Barang</label>
                <input type="text" name="barcode" value="<?= old('barcode') ?>" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Scan atau ketik kode...">
            </div>
            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Barang</label>
                <input type="text" name="name" value="<?= old('name') ?>" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Contoh: Indomie Goreng">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white cursor-pointer outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= (old('category_id') == $cat['id']) ? 'selected' : '' ?>>
                                <?= $cat['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Supplier <span class="text-red-500">*</span></label>
                    <select name="supplier_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white cursor-pointer outline-none">
                        <option value="">-- Pilih Supplier --</option>
                        <?php foreach($suppliers as $sup): ?>
                             <option value="<?= $sup['id'] ?>" <?= (old('supplier_id') == $sup['id']) ? 'selected' : '' ?>>
                                <?= $sup['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Harga Beli (Modal)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400 font-bold text-sm">Rp</span>
                        <input type="number" name="buy_price" value="<?= old('buy_price') ?>" class="w-full pl-9 px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none font-medium">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-green-600 uppercase mb-2">Harga Jual</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400 font-bold text-sm">Rp</span>
                        <input type="number" name="price" value="<?= old('price') ?>" class="w-full pl-9 px-4 py-3 border border-green-300 rounded-xl focus:ring-2 focus:ring-green-500 outline-none font-bold text-green-700">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Stok Awal</label>
                    <input type="number" name="stock" value="<?= old('stock') ?>" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none font-bold">
                </div>
            </div>
            
            <div>
                <label class="block text-xs font-bold text-red-500 uppercase mb-2">
                    Tanggal Expired <span class="text-gray-400 font-normal normal-case">(Opsional)</span>
                </label>
                <input type="date" name="expired_date" value="<?= old('expired_date') ?>" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 outline-none">
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100">
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3.5 rounded-xl shadow-lg transition transform active:scale-95">
                    Simpan Produk
                </button>
            </div>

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