<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - KasirKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-white">

    <div class="flex min-h-screen">
        
        <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24 bg-white z-10 relative w-full lg:w-1/2 xl:w-5/12">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                
                <div class="text-left mb-8">
                    <a href="<?= base_url('login') ?>" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-blue-600 transition mb-6">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Login
                    </a>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        Lupa Kata Sandi? 🔑
                    </h2>
                    <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                        Jangan khawatir. Pilih nama akun Anda di bawah ini untuk mengajukan permohonan reset password kepada Admin.
                    </p>
                </div>

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="flex items-center gap-3 p-4 mb-6 text-sm text-red-800 rounded-xl bg-red-50 border border-red-100 shadow-sm animate-pulse" role="alert">
                        <svg class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/></svg>
                        <div><span class="font-bold block">Permintaan Gagal!</span> <?= session()->getFlashdata('error') ?></div>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('forgot-password/request') ?>" method="POST" class="space-y-6">
                    <?= csrf_field() ?>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Nama Pegawai</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            
                            <select name="user_id" class="block w-full rounded-xl border-gray-300 pl-10 pr-10 py-3 focus:border-blue-500 focus:ring-blue-500 sm:text-sm border transition bg-gray-50 focus:bg-white appearance-none cursor-pointer" required>
                                <option value="">-- Cari Nama Anda --</option>
                                <?php foreach($cashiers as $k): ?>
                                    <option value="<?= $k['id'] ?>"><?= $k['fullname'] ?> (<?= $k['email'] ?>)</option>
                                <?php endforeach; ?>
                            </select>

                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-500">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="group relative flex w-full justify-center rounded-xl border border-transparent bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 py-3 px-4 text-sm font-bold text-white shadow-lg hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-0.5">
                        KIRIM PERMINTAAN
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <svg class="h-5 w-5 text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </span>
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-100">
                    <div class="rounded-lg bg-blue-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-blue-800">Informasi</h3>
                                <div class="mt-2 text-sm text-blue-700">
                                    <p>Setelah mengirim permintaan, mohon <b>konfirmasi langsung kepada Admin</b> atau Manajer Toko untuk menyetujui reset password Anda.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="relative hidden w-0 flex-1 lg:block">
            <img class="absolute inset-0 h-full w-full object-cover" 
                 src="https://images.unsplash.com/photo-1578916171728-46686eac8d58?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80" 
                 alt="Background Supermarket">
            
            <div class="absolute inset-0 bg-gray-900/60 mix-blend-multiply"></div>
            
            <div class="absolute bottom-0 left-0 right-0 p-20 text-white z-20">
                <h3 class="text-4xl font-extrabold mb-4 tracking-tight">Lupa Password?</h3>
                <p class="text-lg text-gray-200 opacity-90 max-w-md leading-relaxed">Keamanan akun adalah prioritas kami. Prosedur reset password dilakukan secara manual oleh Admin untuk memastikan keamanan data toko.</p>
            </div>
        </div>

    </div>

</body>
</html>