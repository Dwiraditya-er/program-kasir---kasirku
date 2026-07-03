<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Atur Shift Kerja<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">

    <div class="md:col-span-1">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                <div class="bg-blue-100 p-2 rounded-lg text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-lg text-gray-800">Buat Shift Baru</h3>
                    <p class="text-xs text-gray-500">Tambahkan opsi jam kerja.</p>
                </div>
            </div>

            <form action="<?= base_url('shift/save') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Nama Shift</label>
                    <input type="text" name="name" class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 transition" placeholder="Contoh: Shift Lembur" required>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Jam Masuk</label>
                    <input type="time" name="start_time" class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" required>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Jam Pulang</label>
                    <input type="time" name="end_time" class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" required>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-200 transform hover:-translate-y-0.5">
                    Simpan Shift
                </button>
            </form>
        </div>
    </div>

    <div class="md:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                <h3 class="font-bold text-gray-800">Daftar Shift Tersedia</h3>
                <span class="text-xs bg-white border border-gray-200 px-2 py-1 rounded text-gray-500"><?= count($shifts) ?> Opsi</span>
            </div>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white text-xs uppercase text-gray-500 font-semibold border-b border-gray-100">
                        <th class="p-4 pl-6">Nama Shift</th>
                        <th class="p-4 text-center">Durasi Waktu</th>
                        <th class="p-4 pr-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    <?php foreach($shifts as $s): ?>
                    <tr class="hover:bg-blue-50/30 transition group">
                        <td class="p-4 pl-6 font-medium text-gray-800">
                            <?= esc($s['name']) ?>
                        </td>
                        <td class="p-4 text-center">
                            <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold border border-indigo-100">
                                <?= substr($s['start_time'], 0, 5) ?> - <?= substr($s['end_time'], 0, 5) ?>
                            </span>
                        </td>
                        <td class="p-4 pr-6 text-center">
                            <a href="<?= base_url('shift/delete/'.$s['id']) ?>" onclick="return confirm('Hapus shift ini?')" class="inline-flex items-center gap-1 text-red-500 hover:text-red-700 font-bold text-xs bg-red-50 px-2 py-1 rounded border border-red-100 transition">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?= $this->endSection() ?>