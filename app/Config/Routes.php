<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Login::index');          
$routes->get('login', 'Login::index');      
$routes->post('login/auth', 'Login::auth'); 
$routes->get('logout', 'Login::logout');    

$routes->get('register', 'Register::index');
$routes->post('register/process', 'Register::process');
$routes->get('forgot-password', 'Forgot::index');
$routes->post('forgot-password/request', 'Forgot::request');

$routes->get('dashboard', 'Home::index'); 

$routes->get('transaction', 'Transaction::index');
$routes->get('transaction/add/(:num)', 'Transaction::add/$1');
$routes->get('transaction/load', 'Transaction::load_cart');
$routes->get('transaction/clear', 'Transaction::clear');
$routes->post('transaction/checkout', 'Transaction::checkout');
$routes->get('transaction/print/(:segment)', 'Transaction::print/$1');
$routes->post('transaction/verify-barcode', 'Transaction::verify_barcode');
$routes->post('transaction/update-cart', 'Transaction::update_cart');
$routes->get('transaction/remove/(:any)', 'Transaction::remove/$1');

$routes->get('cashier/low-stock', 'CashierProduct::lowStock');
$routes->get('cashier/request-restock/(:num)', 'CashierProduct::requestRestock/$1');
$routes->get('cashier/product', 'CashierProduct::index'); 
$routes->get('history', 'History::index');                
$routes->get('report-shift', 'ReportShift::index');       

$routes->group('', ['filter' => 'admin'], function($routes) {
    
    $routes->get('product', 'Product::index');
    $routes->get('product/expired', 'Product::expired'); 
    $routes->get('product/create', 'Product::create');
    $routes->post('product/save', 'Product::save');
    $routes->get('product/edit/(:num)', 'Product::edit/$1');
    $routes->post('product/update/(:num)', 'Product::update/$1');
    $routes->get('product/delete/(:num)', 'Product::delete/$1');
    $routes->get('product/low-stock', 'Product::lowStock'); 
    $routes->post('product/add-stock', 'Product::addStock');

    $routes->get('category', 'Category::index');
    $routes->get('category/create', 'Category::create');
    $routes->post('category/save', 'Category::save');
    $routes->get('category/edit/(:num)', 'Category::edit/$1');
    $routes->post('category/update/(:num)', 'Category::update/$1');
    $routes->get('category/delete/(:num)', 'Category::delete/$1');
    $routes->get('category/products/(:num)', 'Category::getProducts/$1');

    $routes->get('supplier', 'Supplier::index');
    $routes->get('supplier/create', 'Supplier::create');
    $routes->post('supplier/save', 'Supplier::save');
    $routes->get('supplier/edit/(:num)', 'Supplier::edit/$1');
    $routes->post('supplier/update/(:num)', 'Supplier::update/$1');
    $routes->get('supplier/delete/(:num)', 'Supplier::delete/$1');

    $routes->get('restock', 'Restock::index');
    $routes->get('restock/requests', 'Restock::requests');
    $routes->post('restock/approve', 'Restock::approve');
    $routes->get('restock/create', 'Restock::create');
    $routes->get('restock/create/(:num)', 'Restock::create/$1');
    $routes->post('restock/save', 'Restock::save');

    $routes->get('report', 'Report::index');
    $routes->get('report/chart-daily', 'Report::chart_daily');
    $routes->get('report/chart-cashier', 'Report::chart_cashier');
    $routes->get('report/history', 'Report::history');

    $routes->get('employee', 'Employee::index');
    $routes->get('employee/create', 'Employee::create');
    $routes->post('employee/save', 'Employee::save');
    $routes->get('employee/edit/(:num)', 'Employee::edit/$1');
    $routes->post('employee/update/(:num)', 'Employee::update/$1');
    $routes->get('employee/delete/(:num)', 'Employee::delete/$1');
    $routes->post('employee/assign-shift', 'Employee::assignShift'); 
    $routes->post('employee/approve-reset', 'Employee::approve_reset');

    $routes->get('shift', 'Shift::index');
    $routes->post('shift/save', 'Shift::save');
    $routes->get('shift/delete/(:num)', 'Shift::delete/$1');

    $routes->get('setting', 'Setting::index');
    $routes->post('setting/update', 'Setting::update');
    $routes->post('setting/verify', 'Setting::verify_password');
});

$routes->group('api', function($routes) {
    $routes->get('product', '\App\Controllers\Api\Product::index');
    $routes->post('transaction/save', '\App\Controllers\Api\Transaction::save');
   $routes->post('login', '\App\Controllers\Api\Login::auth');
});


$routes->set404Override(function() {
    return view('errors/html/error_404');
});