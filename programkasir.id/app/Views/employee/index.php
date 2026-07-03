<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Manajemen SDM
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="space-y-8">

    <?php if(!empty($requests)): ?>
        <div class="mb-8 bg-white rounded-2xl shadow-lg shadow-orange-100 border border-orange-100 overflow-hidden relative">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-orange-100 rounded-full blur-2xl opacity-50"></div>
            <div class="px-6 py-4 border-b border-orange-50 bg-gradient-to-r from-orange-50 to-white flex items-center gap-3">
                <div class="bg-orange-100 text-orange-600 p-2 rounded-lg animate-bounce">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Permintaan Reset Password</h3>
                    <p class="text-xs text-gray-500">Ada pegawai yang lupa kata sandi. Mohon tinjau segera.</p>
                </div>
            </div>
            <div class="p-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach($requests as $req): ?>
                    <div class="group bg-white border border-gray-200 hover:border-orange-300 rounded-xl p-4 transition-all duration-300 hover:shadow-md relative flex flex-col justify-between">
                        <div class="flex items-start gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm shrink-0"><?= substr($req['fullname'], 0, 1) ?></div>
                            <div class="overflow-hidden">
                                <h4 class="font-bold text-gray-800 truncate"><?= esc($req['fullname']) ?></h4>
                                <p class="text-xs text-gray-500 truncate"><?= esc($req['email']) ?></p>
                                <span class="inline-flex items-center gap-1 mt-1 text-[10px] font-medium bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <?= date('d M, H:i', strtotime($req['req_date'])) ?>
                                </span>
                            </div>
                        </div>
                        <button onclick="approveReset(<?= $req['req_id'] ?>, <?= $req['user_id'] ?>, '<?= esc($req['fullname']) ?>')" class="w-full bg-gradient-to-r from-orange-500 to-amber-600 hover:from-orange-600 hover:to-amber-700 text-white text-sm font-bold py-2 rounded-lg shadow-md shadow-orange-200 transition transform active:scale-95 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                            Proses Reset
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-r-lg shadow-sm flex items-center gap-3 animate-pulse">
            <div class="text-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div>
                <h4 class="font-bold text-green-800 text-sm">Berhasil!</h4>
                <p class="text-xs text-green-700"><?= session()->getFlashdata('success') ?></p>
            </div>
            <button onclick="this.parentElement.remove()" class="ml-auto text-green-400 hover:text-green-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    <?php endif; ?>

    <div class="flex flex-col md:flex-row justify-between items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Pegawai</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola akses, jabatan, dan jadwal shift karyawan.</p>
        </div>
        <a href="<?= base_url('employee/create') ?>" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-blue-200 transition transform hover:-translate-y-0.5 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            Tambah Pegawai
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex items-center gap-3">
            <div class="bg-blue-100 p-2 rounded-lg text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Administrator</h3>
                <p class="text-xs text-gray-500">Akses penuh sistem.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <tbody class="text-sm text-gray-600 divide-y divide-gray-100">
                    <?php foreach ($admins as $admin) : ?>
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="py-4 px-6 font-bold text-gray-800 flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs"><?= substr($admin['fullname'], 0, 1) ?></div>
                            <?= esc($admin['fullname']) ?>
                        </td>
                        <td class="py-4 px-6"><?= esc($admin['email']) ?></td>
                        <td class="py-4 px-6 text-center"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Full Access</span></td>
                        <td class="py-4 px-6 text-center text-gray-400 text-xs italic">Akun Utama</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex items-center gap-3">
            <div class="bg-purple-100 p-2 rounded-lg text-purple-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Daftar Kasir (Front Office)</h3>
                <p class="text-xs text-gray-500">Bertugas melayani transaksi dan laporan harian.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-xs uppercase text-gray-500 font-semibold tracking-wider border-b border-gray-100">
                        <th class="py-4 px-6">Nama Lengkap</th>
                        <th class="py-4 px-6">Email Login</th>
                        <th class="py-4 px-6 text-center">Shift Kerja</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-100">
                    <?php if(empty($cashiers)): ?>
                        <tr><td colspan="4" class="text-center py-8 text-gray-400 italic">Belum ada data kasir.</td></tr>
                    <?php else: ?>
                        <?php foreach ($cashiers as $kasir) : ?>
                        <tr class="hover:bg-purple-50/30 transition group">
                            <td class="py-4 px-6 font-medium text-gray-800 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-xs"><?= substr($kasir['fullname'], 0, 1) ?></div>
                                <?= esc($kasir['fullname']) ?>
                            </td>
                            <td class="py-4 px-6"><?= esc($kasir['email']) ?></td>
                            
                            <td class="py-4 px-6 text-center">
                                <?php if($kasir['shift_start']): ?>
                                    <?php 
                                        // 1. Cari Nama Shift yang Cocok dari Data Master
                                        $shiftName = 'Shift Custom'; // Default jika tidak ketemu
                                        $badgeColor = 'bg-gray-100 text-gray-700 border-gray-200'; // Default warna
                                        $icon = 'M12 8v4l3 3';

                                        // Loop data shifts (yang dikirim dari controller)
                                        if(isset($shifts)) {
                                            foreach($shifts as $s) {
                                                // Jika jamnya cocok dengan salah satu shift master
                                                if($s['start_time'] == $kasir['shift_start'] && $s['end_time'] == $kasir['shift_end']) {
                                                    $shiftName = $s['name'];
                                                    
                                                    // Logika Warna berdasarkan kata kunci nama
                                                    $lowerName = strtolower($shiftName);
                                                    if(strpos($lowerName, 'pagi') !== false) {
                                                        $badgeColor = 'bg-amber-100 text-amber-700 border-amber-200';
                                                        $icon = 'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z';
                                                    } elseif(strpos($lowerName, 'sore') !== false) {
                                                        $badgeColor = 'bg-indigo-100 text-indigo-700 border-indigo-200';
                                                        $icon = 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z';
                                                    } elseif(strpos($lowerName, 'malam') !== false) {
                                                        $badgeColor = 'bg-slate-800 text-slate-200 border-slate-600';
                                                        $icon = 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z';
                                                    } else {
                                                        $badgeColor = 'bg-blue-100 text-blue-700 border-blue-200';
                                                    }
                                                    break; // Ketemu, berhenti loop
                                                }
                                            }
                                        }
                                    ?>
                                    
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border <?= $badgeColor ?>">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $icon ?>"></path></svg>
                                        <?= esc($shiftName) ?> 
                                        <span class="font-normal opacity-80 ml-1">
                                            (<?= substr($kasir['shift_start'], 0, 5) ?> - <?= substr($kasir['shift_end'], 0, 5) ?>)
                                        </span>
                                    </span>

                                <?php else: ?>
                                    <span class="text-gray-400 text-xs italic bg-gray-100 px-2 py-1 rounded">- Belum Diatur -</span>
                                <?php endif; ?>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <div class="flex item-center justify-center gap-2 opacity-80 group-hover:opacity-100 transition">
                                    <button onclick="openShiftModal(<?= $kasir['id'] ?>, '<?= esc($kasir['fullname']) ?>')" class="p-2 rounded-lg bg-purple-50 text-purple-600 hover:bg-purple-500 hover:text-white transition shadow-sm border border-purple-100" title="Atur Shift"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></button>
                                    <a href="<?= base_url('employee/edit/'.$kasir['id']) ?>" class="p-2 rounded-lg bg-yellow-50 text-yellow-600 hover:bg-yellow-500 hover:text-white transition shadow-sm border border-yellow-100" title="Edit Data"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg></a>
                                    <a href="javascript:;" data-href="<?= base_url('employee/delete/'.$kasir['id']) ?>" class="btn-delete p-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-500 hover:text-white transition shadow-sm border border-red-100" title="Hapus Akun"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    

</div>

<div id="shiftModal" class="fixed inset-0 bg-gray-900 bg-opacity-60 hidden z-50 flex items-center justify-center p-4 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm transform transition-all scale-95 opacity-0" id="shiftModalContent">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Jadwal Shift</h3>
                <button onclick="closeShiftModal()" class="text-gray-400 hover:text-red-500 transition"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <p class="text-sm text-gray-500 mb-6">Atur jam kerja untuk: <br><span id="shiftEmpName" class="font-bold text-blue-600 text-lg">Nama Pegawai</span></p>
            <form action="<?= base_url('employee/assign-shift') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="user_id" id="shiftEmpId">
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Shift</label>
                    <div class="relative">
                        <select name="shift_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 bg-gray-50 appearance-none transition" required>
                            <option value="">-- Pilih Jadwal --</option>
                            <?php if(isset($shifts)) { foreach($shifts as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= $s['name'] ?> (<?= substr($s['start_time'], 0, 5) ?> - <?= substr($s['end_time'], 0, 5) ?>)</option>
                            <?php endforeach; } ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500"><svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg></div>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="closeShiftModal()" class="flex-1 bg-gray-100 text-gray-700 font-bold py-3 rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="flex-1 bg-purple-600 text-white font-bold py-3 rounded-xl hover:bg-purple-700 shadow-lg shadow-purple-200 transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openShiftModal(id, name) {
        document.getElementById('shiftEmpId').value = id;
        document.getElementById('shiftEmpName').innerText = name;
        const modal = document.getElementById('shiftModal');
        const content = document.getElementById('shiftModalContent');
        modal.classList.remove('hidden');
        setTimeout(() => { content.classList.remove('scale-95', 'opacity-0'); content.classList.add('scale-100', 'opacity-100'); }, 10);
    }
    function closeShiftModal() {
        const modal = document.getElementById('shiftModal');
        const content = document.getElementById('shiftModalContent');
        content.classList.remove('scale-100', 'opacity-100'); content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); }, 200);
    }
    
    // FUNGSI APPROVE RESET (Dari diskusi sebelumnya)
    function approveReset(reqId, userId, name) {
        Swal.fire({
            title: 'Reset Password: ' + name,
            text: 'Masukkan password baru:',
            input: 'text',
            inputPlaceholder: 'Contoh: kasir123',
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            confirmButtonColor: '#F97316',
            preConfirm: (newPass) => { if (!newPass) Swal.showValidationMessage('Password kosong!'); return newPass; }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?= base_url('employee/approve-reset') ?>';
                const i1 = document.createElement('input'); i1.type='hidden'; i1.name='req_id'; i1.value=reqId;
                const i2 = document.createElement('input'); i2.type='hidden'; i2.name='user_id'; i2.value=userId;
                const i3 = document.createElement('input'); i3.type='hidden'; i3.name='new_password'; i3.value=result.value;
                form.appendChild(i1); form.appendChild(i2); form.appendChild(i3);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
<?= $this->endSection() ?>