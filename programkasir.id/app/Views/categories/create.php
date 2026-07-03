<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Tambah Kategori
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow">
    <h2 class="text-xl font-bold text-gray-800 mb-6">Input Kategori Baru</h2>
    
    <form action="<?= base_url('category/save') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kategori</label>
            <input type="text" name="name" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Makanan Ringan" required autofocus>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 w-full">Simpan</button>
            <a href="<?= base_url('category') ?>" class="bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded-lg hover:bg-gray-300 w-full text-center">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>