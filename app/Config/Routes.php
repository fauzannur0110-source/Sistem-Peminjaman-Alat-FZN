<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

  // Login
  $routes->get('/', 'Login::index'); // Redirect ke login
  $routes->get('/login', 'Login::index');
  $routes->post('/login/process', 'Login::process');
  $routes->get('/logout', 'Login::logout');

   // Forgot Password Routes
   $routes->get('forgot-password', 'ForgotPassword::index');
   $routes->post('forgot-password/process', 'ForgotPassword::processRequest');
   $routes->get('reset-password/(:any)', 'ForgotPassword::resetForm/$1');
   $routes->post('reset-password/(:any)/process', 'ForgotPassword::processReset/$1');

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes) { 
    // Dashboard/Home
    $routes->get('home', 'Home::index');
    $routes->get('home/refresh_stats', 'Home::refreshStats');
    
    // User Management Routes
    $routes->get('users', 'Users::index');
    $routes->get('users/create', 'Users::create');
    $routes->post('users/store', 'Users::store');
    $routes->get('users/edit/(:num)', 'Users::edit/$1');
    $routes->post('users/update/(:num)', 'Users::update/$1');
    $routes->get('users/delete/(:num)', 'Users::delete/$1');
    $routes->get('users/toggleStatus/(:num)', 'Users::toggleStatus/$1');
    $routes->post('users/bulkDelete', 'Users::bulkDelete');

    // Data Peminjam Routes (tambahkan di dalam group admin)  
    $routes->get('peminjam', 'Peminjam::index');
    $routes->get('peminjam/detail/(:num)', 'Peminjam::detail/$1');
    $routes->get('peminjam/edit/(:num)', 'Peminjam::edit/$1');
    $routes->post('peminjam/update/(:num)', 'Peminjam::update/$1');
    $routes->get('peminjam/exportExcel', 'Peminjam::exportExcel');
    $routes->post('peminjam/uploadPhoto/(:num)', 'Peminjam::uploadPhoto/$1');
    $routes->get('peminjam/deletePhoto/(:num)', 'Peminjam::deletePhoto/$1');
    $routes->get('peminjam/exportPDF', 'Peminjam::exportPDF'); // TAMBAHKAN INI

    // Category Management Routes
    $routes->get('categories', 'Categories::index');
    $routes->get('categories/create', 'Categories::create');
    $routes->post('categories/store', 'Categories::store');
    $routes->get('categories/edit/(:num)', 'Categories::edit/$1');
    $routes->put('categories/update/(:num)', 'Categories::update/$1');
    $routes->get('categories/delete/(:num)', 'Categories::delete/$1');


    $routes->get('tools', 'Tools::index');
    $routes->get('tools/create', 'Tools::create');
    $routes->post('tools/store', 'Tools::store');
    $routes->get('tools/edit/(:num)', 'Tools::edit/$1');
    $routes->post('tools/update/(:num)', 'Tools::update/$1');
    $routes->get('tools/delete/(:num)', 'Tools::delete/$1');
    $routes->get('tools/repair', 'Tools::repairIndex');
    $routes->post('tools/repair/(:num)', 'Tools::processRepair/$1');
    $routes->get('tools/repair/history', 'Tools::repairHistory');
    $routes->post('tools/updateStock/(:num)', 'Tools::updateStock/$1');

    // Loan Management Routes
    $routes->get('loans', 'Loans::index');
    $routes->get('loans/create', 'Loans::create');
    $routes->post('loans/store', 'Loans::store');
    $routes->get('loans/detail/(:num)', 'Loans::detail/$1');
    $routes->get('loans/edit/(:num)', 'Loans::edit/$1');
    $routes->post('loans/update/(:num)', 'Loans::update/$1');
    $routes->get('loans/delete/(:num)', 'Loans::delete/$1');
    $routes->get('loans/approve/(:num)', 'Loans::approve/$1');
    $routes->get('loans/reject/(:num)', 'Loans::reject/$1');
    $routes->get('loans/process/(:num)', 'Loans::process/$1');
    $routes->get('loans/return/(:num)', 'Loans::return/$1');
    $routes->post('loans/processReturn/(:num)', 'Loans::processReturn/$1');
    $routes->get('loans/confirm/(:num)', 'Loans::confirm/$1');
    $routes->post('loans/processApproval/(:num)', 'Loans::processApproval/$1');


    $routes->get('pickup', 'Pickup::index');
    $routes->post('pickup/scan', 'Pickup::scanQr');
    $routes->post('pickup/confirm', 'Pickup::confirmPickup');
    $routes->get('pickup/receipt/(:num)', 'Pickup::receipt/$1');
    $routes->get('pickup/search', 'Pickup::searchLoan');

    // Return Management Routes
    $routes->get('returns', 'Returns::index');
    $routes->get('returns/create', 'Returns::create');
    $routes->post('returns/store', 'Returns::store');
    $routes->get('returns/getLoanDetails/(:num)', 'Returns::getLoanDetails/$1');
    $routes->get('returns/detail/(:num)', 'Returns::detail/$1');
    $routes->get('returns/edit/(:num)', 'Returns::edit/$1');
    $routes->post('returns/update/(:num)', 'Returns::update/$1');
    $routes->put('returns/update/(:num)', 'Returns::update/$1'); // Jika form Anda menggunakan _method PUT

    // atau jika ingin mendukung PUT:
    $routes->put('returns/update/(:num)', 'Returns::update/$1');
    $routes->post('returns/update/(:num)', 'Returns::update/$1'); // Untuk fallback
    $routes->get('returns/delete/(:num)', 'Returns::delete/$1');
    $routes->get('returns/printReceipt/(:num)', 'Returns::printReceipt/$1');
    $routes->get('returns/monthlyReport', 'Returns::monthlyReport');
    $routes->get('returns/monthlyReport/(:any)', 'Returns::monthlyReport/$1');
    $routes->get('returns/getLoanInfo/(:num)', 'Returns::getLoanInfo/$1');
    $routes->post('returns/calculatePenaltyAjax', 'Returns::calculatePenaltyAjax');
    $routes->get('returns/exportExcel', 'Returns::exportExcel');
    $routes->get('returns/exportPDF', 'Returns::exportPDF');
    // Di dalam group admin, tambahkan:
    $routes->get('returns/pay/(:num)', 'Returns::pay/$1');
    $routes->post('returns/processPayment/(:num)', 'Returns::processPayment/$1');
    $routes->get('returns/printPaymentReceipt/(:num)', 'Returns::printPaymentReceipt/$1');
    $routes->get('returns/paymentHistory/(:num)', 'Returns::paymentHistory/$1');
    
    // Activity Log Routes
    $routes->get('activities', 'Activities::index');
    $routes->get('activities/export', 'Activities::export');
    $routes->post('activities/clear', 'Activities::clearOldLogs');
    $routes->get('activities/detail/(:num)', 'Activities::detail/$1');
    
  // Laporan Routes
$routes->get('laporan', 'Laporan::index');
$routes->get('laporan/getLaporanPeminjaman', 'Laporan::getLaporanPeminjaman');
$routes->get('laporan/getLaporanAlat', 'Laporan::getLaporanAlat');
$routes->get('laporan/getLaporanUser', 'Laporan::getLaporanUser');
$routes->post('laporan/generateLaporanCepat', 'Laporan::generateLaporanCepat');
$routes->get('laporan/exportPDFPeminjaman', 'Laporan::exportPDFPeminjaman');  
$routes->get('laporan/exportPDFAlat', 'Laporan::exportPDFAlat');
$routes->get('laporan/exportPDFUser', 'Laporan::exportPDFUser');  
$routes->get('laporan/getLaporanDenda', 'Laporan::getLaporanDenda');
$routes->get('laporan/getDendaStatistics', 'Laporan::getDendaStatistics');
$routes->get('laporan/getDendaChartData', 'Laporan::getDendaChartData');
$routes->get('laporan/exportPDFDenda', 'Laporan::exportPDFDenda');
$routes->get('laporan/exportExcelDenda', 'Laporan::exportExcelDenda');
$routes->get('laporan/getDetailDenda/(:num)', 'Admin\Laporan::getDetailDenda/$1');
$routes->post('laporan/prosesPembayaranDenda', 'Admin\Laporan::prosesPembayaranDenda');
$routes->get('laporan/exportPDFPeminjamanCustom', 'Laporan::exportPDFPeminjamanCustom');
});

$routes->group('petugas', ['namespace' => 'App\Controllers\Petugas'], function($routes) {
  $routes->get('home', 'Home::index');
  $routes->get('home/approve/(:num)', 'Home::approveLoan/$1');
  $routes->get('home/return/(:num)', 'Home::returnItem/$1');
  $routes->post('home/process-return/(:num)', 'Home::processReturn/$1');
  
  $routes->get('tools', 'Tools::index');
  $routes->get('tools/search', 'Tools::search');
  
  $routes->get('loans', 'Loans::index');
  $routes->get('loans/create', 'Loans::create');
  $routes->post('loans/store', 'Loans::store');
  $routes->get('loans/detail/(:num)', 'Loans::detail/$1');
  $routes->get('loans/approve/(:num)', 'Loans::approve/$1');
  $routes->get('loans/confirm/(:num)', 'Loans::confirm/$1');
  $routes->post('loans/processApproval/(:num)', 'Loans::processApproval/$1');
  $routes->get('loans/edit/(:num)', 'Loans::edit/$1');
  $routes->post('loans/update/(:num)', 'Loans::update/$1');
  $routes->get('loans/process/(:num)', 'Loans::process/$1');
  $routes->get('loans/cancel/(:num)', 'Loans::cancel/$1');
  $routes->get('loans/reject/(:num)', 'Loans::reject/$1');
  $routes->get('loans/print/(:num)', 'Loans::print/$1');


  $routes->get('pickup', 'Pickup::index');
    $routes->post('pickup/scan', 'Pickup::scanQr');
    $routes->post('pickup/confirm', 'Pickup::confirmPickup');
    $routes->get('pickup/receipt/(:num)', 'Pickup::receipt/$1');
    $routes->get('pickup/search', 'Pickup::searchLoan');
  
  
  $routes->get('returns', 'Returns::index');
  $routes->get('returns/confirm/(:num)', 'Returns::confirmForm/$1'); // Form konfirmasi
  $routes->post('returns/confirm/(:num)', 'Returns::confirm/$1'); // Proses konfirmasi
  $routes->post('returns/store', 'Returns::store'); // Route untuk menyimpan
  $routes->get('returns/detail/(:num)', 'Returns::detail/$1');
  $routes->get('returns/print/(:num)', 'Returns::print/$1');
  $routes->get('returns/pay/(:num)', 'Returns::pay/$1');
  $routes->post('returns/processPayment/(:num)', 'Returns::processPayment/$1');
  $routes->get('returns/printPaymentReceipt/(:num)', 'Returns::printPaymentReceipt/$1');
  $routes->get('returns/monthly', 'Returns::monthlyReport');

  $routes->get('reports', 'Reports::index');
  $routes->post('reports/getLoansReport', 'Reports::getLoansReport');
  $routes->post('reports/getToolsReport', 'Reports::getToolsReport');
  $routes->post('reports/getFinesReport', 'Reports::getFinesReport');  // Tambahkan
  $routes->get('reports/getDashboardStats', 'Reports::getDashboardStats');
  $routes->get('reports/getMonthlyStats', 'Reports::getMonthlyStats');
  $routes->get('reports/getTopBorrowers', 'Reports::getTopBorrowers');
  $routes->get('reports/getMostBorrowedTools', 'Reports::getMostBorrowedTools');
  $routes->get('reports/getCategoryStats', 'Reports::getCategoryStats');
  $routes->get('reports/getFinesStats', 'Reports::getFinesStats');  // Tambahkan
  $routes->get('reports/exportPDFPeminjaman', 'Reports::exportPDFPeminjaman');
  $routes->get('reports/exportPDFAlat', 'Reports::exportPDFAlat');
  $routes->get('reports/exportPDFDenda', 'Reports::exportPDFDenda');  // Tambahkan
  $routes->get('reports/exportExcelDenda', 'Reports::exportExcelDenda');  // Tambahkan
});

// Perbaikan: Ubah namespace untuk group peminjam
$routes->group('peminjam', ['namespace' => 'App\Controllers\Peminjam'], function($routes) {
  $routes->get('dashboard', 'Home::index');

  // Di dalam group peminjam, tambahkan:
$routes->get('notifications', 'Notifications::index');
$routes->post('notifications/mark-read/(:num)', 'Notifications::markRead/$1');
$routes->post('notifications/mark-read', 'Notifications::markRead');
$routes->post('notifications/delete/(:num)', 'Notifications::delete/$1');
$routes->post('notifications/delete-all', 'Notifications::deleteAll');
$routes->post('notifications/detail/(:num)', 'Notifications::detail/$1');
  
  $routes->get('tools', 'Tools::index');
  $routes->get('tools/search', 'Tools::search');
  $routes->post('tools/search', 'Tools::search');
  $routes->get('tools/detail/(:num)', 'Tools::getToolDetail/$1');
  // Routes Keranjang Peminjaman
  $routes->get('cart', 'Cart::index');
  $routes->post('cart/add', 'Cart::add');
  $routes->post('cart/update', 'Cart::update');
  $routes->post('cart/remove', 'Cart::remove');
  $routes->get('cart/remove/(:num)', 'Cart::remove/$1');    
  $routes->post('cart/clear', 'Cart::clear');
  $routes->get('cart/count', 'Cart::getCartCount');

$routes->get('returns/print/(:num)', 'Tools::print/$1');
$routes->get('loans/denda', 'Loans::denda');  // Tambahkan route ini
$routes->post('loans/payment', 'Loans::payment');  // Tambahkan route ini
  // Routes Peminjaman
  $routes->post('loans/create', 'Loans::create');


  /// Riwayat Peminjaman Routes
  $routes->get('riwayat', 'History::index');
  $routes->get('riwayat/detail/(:num)', 'History::detail/$1');
  $routes->get('riwayat/cetak/(:num)', 'History::cetak/$1');
  $routes->post('riwayat/cancel/(:num)', 'History::cancel/$1');
  $routes->post('riwayat/ajukanPengembalian/(:num)', 'History::ajukanPengembalian/$1');
  $routes->get('riwayat/qrcode/(:num)', 'History::qrcode/$1');
  

  // Profile Routes
  $routes->get('profile', 'Profile::index');
  $routes->post('profile/update', 'Profile::update');
  $routes->post('profile/update-password', 'Profile::updatePassword');
  $routes->post('profile/upload-photo', 'Profile::uploadPhoto');
  $routes->get('profile/delete-photo', 'Profile::deletePhoto');
});