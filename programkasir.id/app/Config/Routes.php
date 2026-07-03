<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =======================================================
// 1. RUTE PUBLIK (Tanpa Login)
// =======================================================
$routes->get('/', 'Login::index');          
$routes->get('login', 'Login::index');      
$routes->post('login/auth', 'Login::auth'); 
$routes->get('logout', 'Login::logout');    

// Registrasi & Lupa Password
$routes->get('register', 'Register::index');
$routes->post('register/process', 'Register::process');
$routes->get('forgot-password', 'Forgot::index');
$routes->post('forgot-password/request', 'Forgot::request');


// =======================================================
// 2. RUTE UMUM (Login Wajib -> Admin & Kasir Bisa Akses)
// =======================================================

// Rute Dashboard ini terbuka untuk login apapun, 
// TAPI Controller 'Home' yang akan menyeleksi siapa yang boleh lihat isinya.
$routes->get('dashboard', 'Home::index'); 

// --- FITUR KASIR (TRANSAKSI) ---
$routes->get('transaction', 'Transaction::index');
$routes->get('transaction/add/(:num)', 'Transaction::add/$1');
$routes->get('transaction/load', 'Transaction::load_cart');
$routes->get('transaction/clear', 'Transaction::clear');
$routes->post('transaction/checkout', 'Transaction::checkout');
$routes->get('transaction/print/(:segment)', 'Transaction::print/$1');
$routes->post('transaction/verify-barcode', 'Transaction::verify_barcode');
$routes->post('transaction/update-cart', 'Transaction::update_cart');
$routes->get('transaction/remove/(:any)', 'Transaction::remove/$1');

// Fitur Kasir Lainnya
$routes->get('cashier/low-stock', 'CashierProduct::lowStock');
$routes->get('cashier/request-restock/(:num)', 'CashierProduct::requestRestock/$1');
$routes->get('cashier/product', 'CashierProduct::index'); 
$routes->get('history', 'History::index');                
$routes->get('report-shift', 'ReportShift::index');       


// =======================================================
// 3. RUTE KHUSUS ADMIN (DIPROTEKSI FILTER 'admin')
// =======================================================
// Grup ini HANYA untuk Admin. Kasir dilarang keras masuk sini.
$routes->group('', ['filter' => 'admin'], function($routes) {
    
    // A. Master Data: Produk
    $routes->get('product', 'Product::index');
    $routes->get('product/expired', 'Product::expired'); // Cek Expired
    $routes->get('product/create', 'Product::create');
    $routes->post('product/save', 'Product::save');
    $routes->get('product/edit/(:num)', 'Product::edit/$1');
    $routes->post('product/update/(:num)', 'Product::update/$1');
    $routes->get('product/delete/(:num)', 'Product::delete/$1');
    $routes->get('product/low-stock', 'Product::lowStock'); 
    $routes->post('product/add-stock', 'Product::addStock');

    // B. Master Data: Kategori
    $routes->get('category', 'Category::index');
    $routes->get('category/create', 'Category::create');
    $routes->post('category/save', 'Category::save');
    $routes->get('category/edit/(:num)', 'Category::edit/$1');
    $routes->post('category/update/(:num)', 'Category::update/$1');
    $routes->get('category/delete/(:num)', 'Category::delete/$1');
    $routes->get('category/products/(:num)', 'Category::getProducts/$1');

    // C. Master Data: Supplier
    $routes->get('supplier', 'Supplier::index');
    $routes->get('supplier/create', 'Supplier::create');
    $routes->post('supplier/save', 'Supplier::save');
    $routes->get('supplier/edit/(:num)', 'Supplier::edit/$1');
    $routes->post('supplier/update/(:num)', 'Supplier::update/$1');
    $routes->get('supplier/delete/(:num)', 'Supplier::delete/$1');

    // D. Inventory: Restock
    $routes->get('restock', 'Restock::index');
    $routes->get('restock/requests', 'Restock::requests');
    $routes->post('restock/approve', 'Restock::approve');
    $routes->get('restock/create', 'Restock::create');
    $routes->get('restock/create/(:num)', 'Restock::create/$1');
    $routes->post('restock/save', 'Restock::save');

    // E. Laporan & Analisis
    $routes->get('report', 'Report::index');
    $routes->get('report/chart-daily', 'Report::chart_daily');
    $routes->get('report/chart-cashier', 'Report::chart_cashier');
    $routes->get('report/history', 'Report::history');

    // F. Manajemen SDM (Pegawai)
    $routes->get('employee', 'Employee::index');
    $routes->get('employee/create', 'Employee::create');
    $routes->post('employee/save', 'Employee::save');
    $routes->get('employee/edit/(:num)', 'Employee::edit/$1');
    $routes->post('employee/update/(:num)', 'Employee::update/$1');
    $routes->get('employee/delete/(:num)', 'Employee::delete/$1');
    $routes->post('employee/assign-shift', 'Employee::assignShift'); 
    $routes->post('employee/approve-reset', 'Employee::approve_reset');

    // G. Manajemen Shift
    $routes->get('shift', 'Shift::index');
    $routes->post('shift/save', 'Shift::save');
    $routes->get('shift/delete/(:num)', 'Shift::delete/$1');

    // H. Pengaturan
    $routes->get('setting', 'Setting::index');
    $routes->post('setting/update', 'Setting::update');
    $routes->post('setting/verify', 'Setting::verify_password');
});

// Override 404
$routes->set404Override(function() {
    return view('errors/html/error_404');
});