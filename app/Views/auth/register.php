<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - KasirKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-white">

    <div class="flex min-h-screen">
        
        <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24 bg-white z-10 relative w-full lg:w-1/2">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                
                <div class="text-left mb-8">
                    <h2 class="text-3xl font-extrabold tracking-tight text-gray-900">
                        Daftar Pegawai Baru
                    </h2>
                    <p class="mt-2 text-sm text-gray-500">
                        Lengkapi data diri untuk membuat akun kasir.
                    </p>
                </div>

                <?php if(session()->getFlashdata('errors')): ?>
                    <div class="rounded-xl bg-red-50 border border-red-100 p-4 mb-6 animate-pulse">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Ada kesalahan input:</h3>
                                <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('register/process') ?>" method="POST" class="space-y-5">
                    <?= csrf_field() ?>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input type="text" name="fullname" value="<?= old('fullname') ?>" required 
                                class="block w-full rounded-xl border-gray-300 pl-10 py-3 focus:border-blue-500 focus:ring-blue-500 sm:text-sm border transition bg-gray-50 focus:bg-white" 
                                placeholder="Nama Anda">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                            </div>
                            <input type="email" name="email" value="<?= old('email') ?>" required 
                                class="block w-full rounded-xl border-gray-300 pl-10 py-3 focus:border-blue-500 focus:ring-blue-500 sm:text-sm border transition bg-gray-50 focus:bg-white" 
                                placeholder="nama@toko.com">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                <input type="password" name="password" required 
                                    class="block w-full rounded-xl border-gray-300 pl-10 py-3 focus:border-blue-500 focus:ring-blue-500 sm:text-sm border transition bg-gray-50 focus:bg-white" 
                                    placeholder="******">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Ulangi Sandi</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <input type="password" name="confpassword" required 
                                    class="block w-full rounded-xl border-gray-300 pl-10 py-3 focus:border-blue-500 focus:ring-blue-500 sm:text-sm border transition bg-gray-50 focus:bg-white" 
                                    placeholder="******">
                            </div>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="group relative flex w-full justify-center rounded-xl border border-transparent bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 py-3 px-4 text-sm font-bold text-white shadow-lg hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-0.5">
                            DAFTAR SEKARANG
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                <svg class="h-5 w-5 text-blue-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </span>
                        </button>
                    </div>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                    <p class="text-sm text-gray-500">
                        Sudah punya akun? 
                        <a href="<?= base_url('login') ?>" class="font-bold text-blue-600 hover:text-blue-500 transition hover:underline">Login disini</a>
                    </p>
                </div>

            </div>
        </div>

        <div class="relative hidden w-0 flex-1 lg:block">
            <img class="absolute inset-0 h-full w-full object-cover" 
                 src="https://images.unsplash.com/photo-1556740758-90de374c12ad?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80" 
                 alt="Teamwork Supermarket">
            
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-900/90 to-purple-900/40 mix-blend-multiply"></div>
            
            <div class="absolute bottom-0 left-0 right-0 p-20 text-white z-20">
                <h3 class="text-4xl font-extrabold mb-4 tracking-tight">Bergabung Bersama Kami</h3>
                <p class="text-lg text-indigo-100 opacity-90 max-w-lg leading-relaxed">Jadilah bagian dari tim yang hebat dalam melayani pelanggan dengan teknologi terkini.</p>
            </div>
        </div>

    </div>

</body>
</html>