<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Edit Kategori<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow-lg">
    
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Edit Nama Kategori</h2>
        <a href="<?= base_url('category') ?>" class="group flex items-center gap-2 bg-gray-100 text-gray-600 px-3 py-1 rounded-lg hover:bg-gray-200 hover:text-gray-900 transition text-sm">
            <svg class="w-4 h-4 transition-transform duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>
    
    <form action="<?= base_url('category/update/' . $category['id']) ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kategori</label>
            <input type="text" name="name" value="<?= esc($category['name']) ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <button type="submit" class="w-full bg-yellow-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-yellow-600 transition shadow-md">
            Update Perubahan
        </button>
    </form>
</div>
<?= $this->endSection() ?>