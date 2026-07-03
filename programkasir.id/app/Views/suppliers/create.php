<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Tambah Supplier
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow">
    <h2 class="text-xl font-bold text-gray-800 mb-6">Input Supplier Baru</h2>
    
    <form action="<?= base_url('supplier/save') ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Supplier</label>
            <input type="text" name="name" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">No. Telepon</label>
            <input type="text" name="phone" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
            <textarea name="address" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" rows="3"></textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 w-full">Simpan</button>
            <a href="<?= base_url('supplier') ?>" class="bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded-lg hover:bg-gray-300 w-full text-center">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>