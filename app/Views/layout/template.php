<?php 
$uri = service('uri');
$segment1 = ($uri->getTotalSegments() > 0) ? $uri->getSegment(1) : '';
$segment2 = ($uri->getTotalSegments() > 1) ? $uri->getSegment(2) : '';

$db = \Config\Database::connect();

// 1. HITUNG STOK MENIPIS (Digunakan untuk Admin & Kasir)
if ($db->tableExists('products')) {
    $lowStockCount = $db->table('products')->where('stock <=', 10)->countAllResults();
} else { $lowStockCount = 0; }

// 2. HITUNG BARANG EXPIRED (Digunakan untuk Admin)
if ($db->tableExists('products')) {
    if ($db->fieldExists('expired_date', 'products')) {
        $expiredCount = $db->table('products')
            ->where('expired_date <', date('Y-m-d'))
            ->where('expired_date !=', null)
            ->where('stock >', 0)
            ->countAllResults();
    } else {
        $expiredCount = 0;
    }
} else { $expiredCount = 0; }

// 3. HITUNG REQUEST RESET PASSWORD (Digunakan untuk Admin)
if ($db->tableExists('reset_requests')) {
    $pendingResetCount = $db->table('reset_requests')->where('status', 'pending')->countAllResults();
} else { $pendingResetCount = 0; }

// 4. HITUNG PERMINTAAN RESTOCK (Digunakan untuk Admin - Approval)
if ($db->tableExists('restock_requests')) {
    $restockReqCount = $db->table('restock_requests')->where('status', 'pending')->countAllResults();
} else { $restockReqCount = 0; }


// LOGIKA MENU AKTIF (Active State)
$isMaster    = (in_array($segment1, ['product']) && !in_array($segment2, ['low-stock', 'expired'])) || in_array($segment1, ['category', 'supplier']);
$isInventory = in_array($segment1, ['restock']) || ($segment1 == 'product' && in_array($segment2, ['low-stock', 'expired']));
$isPegawai   = in_array($segment1, ['employee', 'shift']);
$isSettings  = in_array($segment1, ['setting']);
$isMyReport  = in_array($segment1, ['history', 'report-shift']); 
$isReportAdmin = ($segment1 == 'report' || $segment1 == 'history');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> - Program Kasir</title>
    <link rel="icon" type="image/png" href="<?= base_url('favicon.png?v=3') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar:hover::-webkit-scrollbar-thumb { background-color: #94a3b8; }
        .animate-page-load { animation: fadeInUp 0.4s ease-out forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Transisi Lebar Sidebar */
        #sidebar { transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1); }

        /* --- CSS LOGIKA COLLAPSED --- */
        .collapsed .sidebar-text, 
        .collapsed .sidebar-arrow, 
        .collapsed .sidebar-badge,
        .collapsed .sidebar-header-text { display: none !important; }
        .collapsed .submenu-list { display: none !important; }
        .collapsed .menu-link { justify-content: center; padding-left: 0; padding-right: 0; }
        .collapsed .menu-link svg { margin-right: 0; }
        .collapsed .logo-container { display: none !important; } 
        .collapsed .toggle-container { width: 100%; display: flex; justify-content: center; }
        .collapsed .user-profile-container { justify-content: center; }
        .header-sidebar { justify-content: space-between; }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <div id="mobile-backdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden transition-opacity opacity-0 md:hidden"></div>

    <div class="flex h-screen overflow-hidden">
        
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex flex-col h-screen bg-white border-r border-gray-200 shadow-xl 
            w-64 -translate-x-full 
            md:relative md:translate-x-0 transition-all duration-300">
            
            <div class="h-16 flex items-center px-4 border-b border-gray-100 shrink-0 bg-white header-sidebar">
                <div class="logo-container flex items-center gap-2 overflow-hidden whitespace-nowrap">
                    <svg class="w-8 h-8 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <h1 class="text-xl font-extrabold text-blue-600 tracking-tighter sidebar-header-text">
                        KASIR<span class="text-gray-800">KU</span>
                    </h1>
                </div>

                <div class="toggle-container">
                    <button onclick="toggleSidebarManual()" class="text-gray-500 hover:text-blue-600 p-2 rounded-lg hover:bg-blue-50 transition focus:outline-none">
                        <svg class="w-6 h-6 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <svg class="w-6 h-6 md:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto py-6 px-3 custom-scrollbar space-y-1 overflow-x-hidden">
                
                <a href="<?= base_url('dashboard') ?>" class="menu-link flex items-center px-3 py-3 rounded-xl transition-all font-medium <?= $segment1 == 'dashboard' ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' ?>" title="Dashboard">
                    <svg class="w-6 h-6 min-w-[24px] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="sidebar-text">Dashboard</span>
                </a>

                <?php if (session()->get('role') == 'kasir') : ?>
                    <div class="mt-6 mb-2 px-1 overflow-hidden sidebar-text">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">MENU KASIR</p>
                    </div>

                    <a href="<?= base_url('transaction') ?>" class="menu-link flex items-center px-3 py-3 rounded-xl transition-all font-medium <?= $segment1 == 'transaction' ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' ?>" title="Transaksi">
                        <svg class="w-6 h-6 min-w-[24px] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span class="sidebar-text">Transaksi</span>
                    </a>

                    <a href="<?= base_url('cashier/product') ?>" class="menu-link flex items-center px-3 py-3 rounded-xl transition-all font-medium <?= ($segment1 == 'cashier' && $segment2 == 'product') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' ?>" title="Cek Harga">
                        <svg class="w-6 h-6 min-w-[24px] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <span class="sidebar-text">Cek Harga</span>
                    </a>

                    <a href="<?= base_url('cashier/low-stock') ?>" class="menu-link flex items-center justify-between px-3 py-3 rounded-xl transition-all font-medium <?= ($segment1 == 'cashier' && $segment2 == 'low-stock') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' ?>" title="Request Restock">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 min-w-[24px] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            <span class="sidebar-text">Request Restock</span>
                        </div>
                        <?php if(isset($lowStockCount) && $lowStockCount > 0): ?>
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white animate-pulse sidebar-badge"><?= $lowStockCount ?></span>
                        <?php endif; ?>
                    </a>

                    <div>
                        <button onclick="toggleSubmenu('menu-kasir-laporan')" class="menu-link w-full flex items-center justify-between px-3 py-3 rounded-xl transition-all font-medium <?= $isMyReport ? 'text-blue-600 bg-blue-50' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' ?>" title="Laporan Saya">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 min-w-[24px] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                <span class="sidebar-text">Laporan Saya</span>
                            </div>
                            <svg class="w-4 h-4 transition-transform transform sidebar-arrow <?= $isMyReport ? 'rotate-180' : '' ?>" id="arrow-menu-kasir-laporan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <ul id="menu-kasir-laporan" class="submenu-list <?= $isMyReport ? '' : 'hidden' ?> pl-10 mt-1 space-y-1">
                            <li><a href="<?= base_url('history') ?>" class="flex items-center py-2 text-sm <?= $segment1 == 'history' ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?>"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>Riwayat</a></li>
                            <li><a href="<?= base_url('report-shift') ?>" class="flex items-center py-2 text-sm <?= $segment1 == 'report-shift' ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?>"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>Laporan Shift</a></li>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (session()->get('role') == 'admin') : ?>
                    <div class="mt-6 mb-2 px-1 overflow-hidden sidebar-text">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">ADMINISTRATOR</p>
                    </div>

                    <div>
                        <button onclick="toggleSubmenu('menu-master')" class="menu-link w-full flex items-center justify-between px-3 py-3 rounded-xl transition-all font-medium <?= $isMaster ? 'text-blue-600 bg-blue-50' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' ?>" title="Master Data">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 min-w-[24px] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                                <span class="sidebar-text">Master Data</span>
                            </div>
                            <svg class="w-4 h-4 transition-transform transform sidebar-arrow <?= $isMaster ? 'rotate-180' : '' ?>" id="arrow-menu-master" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <ul id="menu-master" class="submenu-list <?= $isMaster ? '' : 'hidden' ?> pl-10 mt-1 space-y-1">
                            <li><a href="<?= base_url('product') ?>" class="flex items-center py-2 text-sm <?= ($segment1 == 'product' && !in_array($segment2, ['low-stock', 'expired'])) ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?>"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>Produk</a></li>
                            <li><a href="<?= base_url('category') ?>" class="flex items-center py-2 text-sm <?= $segment1 == 'category' ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?>"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>Kategori</a></li>
                            <li><a href="<?= base_url('supplier') ?>" class="flex items-center py-2 text-sm <?= $segment1 == 'supplier' ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?>"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>Supplier</a></li>
                        </ul>
                    </div>

                    <div>
                        <button onclick="toggleSubmenu('menu-inventory')" class="menu-link w-full flex items-center justify-between px-3 py-3 rounded-xl transition-all font-medium <?= $isInventory ? 'text-blue-600 bg-blue-50' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' ?>" title="Inventory">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 min-w-[24px] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <span class="sidebar-text">Inventory</span>
                            </div>
                            <div class="flex items-center">
                                <?php if($lowStockCount > 0 || $expiredCount > 0 || $restockReqCount > 0): ?>
                                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white animate-pulse mr-2 sidebar-badge">!</span>
                                <?php endif; ?>
                                <svg class="w-4 h-4 transition-transform transform sidebar-arrow <?= $isInventory ? 'rotate-180' : '' ?>" id="arrow-menu-inventory" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </button>
                        <ul id="menu-inventory" class="submenu-list <?= $isInventory ? '' : 'hidden' ?> pl-10 mt-1 space-y-1">
                            <li><a href="<?= base_url('restock') ?>" class="flex items-center py-2 text-sm <?= $segment1 == 'restock' && $segment2 != 'requests' ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?>"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>History Restock</a></li>
                            

                            <li>
                                <a href="<?= base_url('product/low-stock') ?>" class="flex items-center justify-between py-2 text-sm <?= ($segment1 == 'product' && $segment2 == 'low-stock') ? 'text-red-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?> pr-4">
                                    <div class="flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>Stok Menipis</div>
                                    <?php if($lowStockCount > 0): ?><span class="flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[9px] font-bold text-white animate-pulse sidebar-badge"><?= $lowStockCount ?></span><?php endif; ?>
                                </a>
                            </li>

                            <li>
                                <a href="<?= base_url('product/expired') ?>" class="flex items-center justify-between py-2 text-sm <?= ($segment1 == 'product' && $segment2 == 'expired') ? 'text-red-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?> pr-4">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Barang Kadaluarsa
                                    </div>
                                    <?php if($expiredCount > 0): ?><span class="flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[9px] font-bold text-white animate-pulse sidebar-badge"><?= $expiredCount ?></span><?php endif; ?>
                                </a>
                            </li>

                        </ul>
                    </div>

                    <div>
                        <button onclick="toggleSubmenu('menu-admin-laporan')" class="menu-link w-full flex items-center justify-between px-3 py-3 rounded-xl transition-all font-medium <?= $isReportAdmin ? 'text-blue-600 bg-blue-50' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' ?>" title="Laporan">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 min-w-[24px] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <span class="sidebar-text">Pusat Laporan</span>
                            </div>
                            <svg class="w-4 h-4 transition-transform transform sidebar-arrow <?= $isReportAdmin ? 'rotate-180' : '' ?>" id="arrow-menu-admin-laporan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <ul id="menu-admin-laporan" class="submenu-list <?= $isReportAdmin ? '' : 'hidden' ?> pl-10 mt-1 space-y-1">
                            <li><a href="<?= base_url('report') ?>" class="flex items-center py-2 text-sm <?= $segment1 == 'report' ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?>"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>Grafik</a></li>
                            <li><a href="<?= base_url('history') ?>" class="flex items-center py-2 text-sm <?= $segment1 == 'history' ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?>"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>Riwayat</a></li>
                        </ul>
                    </div>

                    <div>
                        <button onclick="toggleSubmenu('menu-pegawai')" class="menu-link w-full flex items-center justify-between px-3 py-3 rounded-xl transition-all font-medium <?= $isPegawai ? 'text-blue-600 bg-blue-50' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' ?>" title="SDM">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 min-w-[24px] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                <span class="sidebar-text">Pegawai</span>
                            </div>
                            <div class="flex items-center">
                                <?php if($pendingResetCount > 0): ?>
                                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white animate-pulse mr-2 sidebar-badge"><?= $pendingResetCount ?></span>
                                <?php endif; ?>
                                <svg class="w-4 h-4 transition-transform transform sidebar-arrow <?= $isPegawai ? 'rotate-180' : '' ?>" id="arrow-menu-pegawai" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </button>
                        <ul id="menu-pegawai" class="submenu-list <?= $isPegawai ? '' : 'hidden' ?> pl-10 mt-1 space-y-1">
                            <li>
                                <a href="<?= base_url('employee') ?>" class="flex items-center justify-between py-2 text-sm <?= $segment1 == 'employee' ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?> pr-4">
                                    <div class="flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>Daftar</div>
                                    <?php if($pendingResetCount > 0): ?><span class="flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[9px] font-bold text-white sidebar-badge"><?= $pendingResetCount ?></span><?php endif; ?>
                                </a>
                            </li>
                            <li><a href="<?= base_url('shift') ?>" class="flex items-center py-2 text-sm <?= $segment1 == 'shift' ? 'text-blue-600 font-bold' : 'text-gray-500 hover:text-blue-600' ?>"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>Shift</a></li>
                        </ul>
                    </div>

                    <a href="<?= base_url('setting') ?>" class="menu-link flex items-center px-3 py-3 rounded-xl transition-all font-medium <?= $segment1 == 'setting' ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' ?>" title="Pengaturan Toko">
                        <svg class="w-6 h-6 min-w-[24px] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span class="sidebar-text">Identitas Toko</span>
                    </a>

                <?php endif; ?>

            </nav>

            <div class="p-3 border-t border-gray-100 shrink-0">
                <div class="flex items-center gap-3 relative user-profile-container">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-tr from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-sm shadow-sm shrink-0 mx-auto">
                        <?= substr(session()->get('fullname'), 0, 2) ?>
                    </div>

                    <div class="flex-1 min-w-0 sidebar-text overflow-hidden">
                        <p class="text-sm font-bold text-gray-700 truncate"><?= session()->get('fullname') ?></p>
                        <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider"><?= session()->get('role') ?></p>
                    </div>
                    
                    <button onclick="confirmLogout()" class="sidebar-text ml-auto text-gray-400 hover:text-red-500 transition p-1.5 hover:bg-red-50 rounded-lg" title="Keluar">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </div>
            </div>
        </aside>

        <main class="flex-1 flex flex-col overflow-hidden bg-gray-50 relative w-0">
            
            <header class="h-16 bg-white/80 backdrop-blur-md border-b border-gray-200 flex justify-between items-center px-6 sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button onclick="toggleMobileSidebar()" class="md:hidden text-gray-500 hover:text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h1 class="text-xl font-bold text-gray-800 tracking-tight"><?= $this->renderSection('title') ?></h1>
                </div>
                <div class="text-sm text-gray-500 hidden sm:block">
                    <?php
                    $fmt = new IntlDateFormatter('id_ID', IntlDateFormatter::FULL, IntlDateFormatter::NONE);
                    echo ucfirst($fmt->format(new DateTime()));
                    ?>
                </div>
            </header>

            <div class="flex-1 overflow-x-hidden overflow-y-auto p-6 md:p-8 scroll-smooth">
                <div class="max-w-7xl mx-auto animate-page-load">
                    <?= $this->renderSection('content') ?>
                </div>
            </div>

            <footer class="bg-white border-t border-gray-100 p-4 text-center text-xs text-gray-400 font-medium">
                &copy; <?= date('Y') ?> KasirKu. All rights reserved.
            </footer>
        </main>

    </div>

    <script>
        // TOGGLE DESKTOP (Manual Width)
        function toggleSidebarManual() {
            const sidebar = document.getElementById('sidebar');
            
            if (sidebar.classList.contains('w-64')) {
                // Close
                sidebar.classList.replace('w-64', 'w-20');
                sidebar.classList.add('collapsed');
                localStorage.setItem('sidebarState', 'closed');
            } else {
                // Open
                sidebar.classList.replace('w-20', 'w-64');
                sidebar.classList.remove('collapsed');
                localStorage.setItem('sidebarState', 'open');
            }
        }

        // TOGGLE MOBILE (Off-canvas)
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                setTimeout(() => backdrop.classList.remove('opacity-0'), 10);
            } else {
                closeMobileSidebar();
            }
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('opacity-0');
            setTimeout(() => backdrop.classList.add('hidden'), 300);
        }

        // LOAD STATE SAAT REFRESH
        document.addEventListener('DOMContentLoaded', function() {
            // Jika di mobile, abaikan state desktop
            if (window.innerWidth < 768) return;

            const sidebar = document.getElementById('sidebar');
            const state = localStorage.getItem('sidebarState');
            
            // Default State (Buka jika belum ada settingan, atau jika user admin)
            if (state === 'closed') {
                sidebar.classList.replace('w-64', 'w-20');
                sidebar.classList.add('collapsed');
            } else {
                sidebar.classList.replace('w-20', 'w-64');
                sidebar.classList.remove('collapsed');
            }
        });

        function toggleSubmenu(id) {
            const menu = document.getElementById(id);
            const arrow = document.getElementById('arrow-' + id);
            
            // Jika sidebar sedang tertutup, buka dulu agar dropdown terlihat
            const sidebar = document.getElementById('sidebar');
            if (sidebar.classList.contains('w-20')) {
                toggleSidebarManual();
                setTimeout(() => {
                    menu.classList.toggle('hidden');
                    arrow.classList.toggle('rotate-180');
                }, 200);
            } else {
                menu.classList.toggle('hidden');
                arrow.classList.toggle('rotate-180');
            }
        }

        // Global SweetAlert Delete
        document.addEventListener('DOMContentLoaded', function () {
            // Pilih semua elemen dengan class .btn-delete
            const deleteButtons = document.querySelectorAll('.btn-delete');
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    // Ambil link dari atribut data-href
                    const url = this.getAttribute('data-href');
                    
                    Swal.fire({ 
                        title: 'Hapus Data?', 
                        text: "Data tidak bisa dikembalikan!", 
                        icon: 'warning', 
                        showCancelButton: true, 
                        confirmButtonColor: '#d33', 
                        cancelButtonColor: '#3085d6', 
                        confirmButtonText: 'Ya, Hapus!', 
                        cancelButtonText: 'Batal' 
                    }).then((result) => { 
                        if (result.isConfirmed) { 
                            // Redirect ke link hapus
                            window.location.href = url; 
                        } 
                    });
                });
            });
        });

        function confirmLogout() {
            Swal.fire({
                title: 'Logout?', text: "Akhiri sesi anda?", icon: 'warning', showCancelButton: true, confirmButtonColor: '#3085d6', cancelButtonColor: '#d33', confirmButtonText: 'Ya', cancelButtonText: 'Batal'
            }).then((result) => { if (result.isConfirmed) window.location.href = "<?= base_url('logout') ?>"; });
        }
    </script>

</body>
</html>