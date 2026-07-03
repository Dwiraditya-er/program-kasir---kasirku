<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Edit Pegawai
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow">
    
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Input Data Kasir</h2>
            <p class="text-sm text-gray-500 mt-1">Lengkapi form di bawah untuk mendaftarkan pegawai baru.</p>
        </div>

        <a href="<?= base_url('employee') ?>" class="group flex items-center gap-2 bg-gray-100 text-gray-600 px-4 py-2 rounded-lg hover:bg-gray-200 hover:text-gray-900 transition-all duration-300 font-medium text-sm">
            <svg class="w-4 h-4 transition-transform duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>
    
    <form action="<?= base_url('employee/update/'.$employee['id']) ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
            <input type="text" name="fullname" value="<?= $employee['fullname'] ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <input type="email" name="email" value="<?= $employee['email'] ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Password Baru (Opsional)</label>
            <input type="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" placeholder="Kosongkan jika tidak ingin mengubah password">
            <p class="text-xs text-gray-500 mt-1">*Isi hanya jika ingin mereset password pegawai ini.</p>
        </div>

       <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Shift Kerja</label>
            <div class="relative">
                <select name="shift_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 bg-white appearance-none" required>
                    <option value="">-- Pilih Shift --</option>
                    <?php foreach($shifts as $s): ?>
                        <?php 
                            $selected = ($employee['shift_start'] == $s['start_time']) ? 'selected' : '';
                        ?>
                        <option value="<?= $s['id'] ?>" <?= $selected ?>>
                            <?= $s['name'] ?> (<?= substr($s['start_time'], 0, 5) ?> - <?= substr($s['end_time'], 0, 5) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full bg-yellow-500 text-white font-bold py-3 px-4 rounded-lg hover:bg-yellow-600 transition duration-300 shadow-md">
                Update Data Pegawai
            </button>
        </div>

    </form>
</div>

<?= $this->endSection() ?>