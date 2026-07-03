<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KasirKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-white">

    <div class="flex min-h-screen">
        
        <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24 bg-white z-10 relative shadow-2xl">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                
                <div class="text-left">
                    <h1 class="text-4xl font-extrabold text-blue-600 tracking-tighter">
                        KASIR<span class="text-gray-900">KU</span>
                    </h1>
                    <h2 class="mt-8 text-2xl font-bold tracking-tight text-gray-900">
                        Selamat Datang Kembali
                    </h2>
                    <p class="mt-2 text-sm text-gray-500">
                        Masuk ke akun Anda untuk mengakses sistem Point of Sales.
                    </p>
                </div>

                <div class="mt-8">
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="flex items-center gap-2 p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
                            <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                            </svg>
                            <div><span class="font-bold">Gagal Login!</span> <?= session()->getFlashdata('error') ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="flex items-center gap-2 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200" role="alert">
                            <span class="font-bold">Berhasil!</span> <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <div class="mt-6">
                        <form action="<?= base_url('login/auth') ?>" method="POST" class="space-y-6">
                            <?= csrf_field() ?>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                                    </div>
                                    <input id="email" name="email" type="email" required 
                                        class="block w-full rounded-lg border-gray-300 pl-10 py-3 focus:border-blue-500 focus:ring-blue-500 sm:text-sm border transition" 
                                        placeholder="nama@supermarket.com">
                                </div>
                            </div>

                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    </div>
                                    <input id="password" name="password" type="password" required 
                                        class="block w-full rounded-lg border-gray-300 pl-10 py-3 focus:border-blue-500 focus:ring-blue-500 sm:text-sm border transition" 
                                        placeholder="••••••••">
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                
                                <div class="text-sm">
                                    <a href="<?= base_url('forgot-password') ?>" class="font-medium text-blue-600 hover:text-blue-500">Lupa sandi?</a>
                                </div>
                            </div>

                            <div>
                                <button type="submit" class="group relative flex w-full justify-center rounded-lg border border-transparent bg-blue-600 py-3 px-4 text-sm font-bold text-white shadow-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-0.5">
                                    MASUK SEKARANG
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="h-5 w-5 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                        <p class="text-sm text-gray-500">
                            Pegawai baru? 
                            <a href="<?= base_url('register') ?>" class="font-semibold text-blue-600 hover:text-blue-500 transition">Buat Akun Pegawai</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <div class="relative hidden w-0 flex-1 lg:block">
            <img class="absolute inset-0 h-full w-full object-cover" 
                 src="https://images.unsplash.com/photo-1578916171728-46686eac8d58?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80" 
                 alt="Suasana Supermarket">
            
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900 to-transparent mix-blend-multiply opacity-60"></div>
            
            <div class="absolute bottom-20 left-12 text-white z-20">
                <h3 class="text-4xl font-bold mb-2">Kelola Toko Lebih Mudah</h3>
                <p class="text-lg text-blue-100 opacity-90 max-w-md">Sistem Point of Sales terintegrasi untuk efisiensi bisnis Anda.</p>
            </div>
        </div>

    </div>

</body>
</html>