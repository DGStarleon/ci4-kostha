<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ===========================
// FRONTEND ROUTES (Public - Tanpa Login)
// ===========================
$routes->get('/', 'Home::index');
$routes->get('/about', 'Home::about');
$routes->get('/services', 'Home::services');
$routes->get('/gallery', 'Home::gallery');
$routes->get('/contact', 'Home::contact');
$routes->post('/contact/submit', 'Home::submitContact');

// ===========================
// AUTH ROUTES (Public - Login/Logout)
// ===========================
$routes->get('/login', 'Auth::login');
$routes->post('/login/process', 'Auth::processLogin');
$routes->get('/logout', 'Auth::logout');

// ===========================
// ADMIN ROUTES (Protected - Cek Session Manual di Controller)
// Format: underscore (_), dengan alias prefix admin/
// ===========================

// --- Dashboard ---
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/admin/dashboard', 'Dashboard::index'); // Alias

// --- Profil Perusahaan (UNDERSCORE) ---
$routes->get('/profil_perusahaan', 'ProfilPerusahaan::index');
$routes->get('/admin/profil_perusahaan', 'ProfilPerusahaan::index'); // Alias

$routes->get('/profil_perusahaan/edit/(:num)', 'ProfilPerusahaan::edit/$1');
$routes->get('/admin/profil_perusahaan/edit/(:num)', 'ProfilPerusahaan::edit/$1'); // Alias/ Alias

$routes->post('/profil_perusahaan/update/(:num)', 'ProfilPerusahaan::update/$1');
$routes->post('/admin/profil_perusahaan/update/(:num)', 'ProfilPerusahaan::update/$1'); // Alias

// --- Layanan / Kamar (UNDERSCORE di URL, tapi controller tetap Layanan) ---
$routes->get('/layanan', 'Layanan::index');
$routes->get('/admin/layanan', 'Layanan::index'); // Alias

$routes->get('/layanan/create', 'Layanan::create');
$routes->get('/admin/layanan/create', 'Layanan::create'); // Alias

$routes->post('/layanan/store', 'Layanan::store');
$routes->post('/admin/layanan/store', 'Layanan::store'); // Alias

$routes->get('/layanan/edit/(:num)', 'Layanan::edit/$1');
$routes->get('/admin/layanan/edit/(:num)', 'Layanan::edit/$1'); // Alias

$routes->post('/layanan/update/(:num)', 'Layanan::update/$1');
$routes->post('/admin/layanan/update/(:num)', 'Layanan::update/$1'); // Alias

$routes->get('/layanan/delete/(:num)', 'Layanan::delete/$1');
$routes->get('/admin/layanan/delete/(:num)', 'Layanan::delete/$1'); // Alias

// --- Galeri ---
$routes->get('/galeri', 'Galeri::index');
$routes->get('/admin/galeri', 'Galeri::index'); // Alias

$routes->get('/galeri/create', 'Galeri::create');
$routes->get('/admin/galeri/create', 'Galeri::create'); // Alias

$routes->post('/galeri/store', 'Galeri::store');
$routes->post('/admin/galeri/store', 'Galeri::store'); // Alias

$routes->get('/galeri/edit/(:num)', 'Galeri::edit/$1');
$routes->get('/admin/galeri/edit/(:num)', 'Galeri::edit/$1'); // Alias

$routes->post('/galeri/update/(:num)', 'Galeri::update/$1');
$routes->post('/admin/galeri/update/(:num)', 'Galeri::update/$1'); // Alias

$routes->get('/galeri/delete/(:num)', 'Galeri::delete/$1');
$routes->get('/admin/galeri/delete/(:num)', 'Galeri::delete/$1'); // Alias

// --- Kontak Pesan (UNDERSCORE) ---
$routes->get('/kontak_pesan', 'KontakPesan::index');
$routes->get('/admin/kontak_pesan', 'KontakPesan::index'); // Alias

$routes->get('/kontak_pesan/delete/(:num)', 'KontakPesan::delete/$1');
$routes->get('/admin/kontak_pesan/delete/(:num)', 'KontakPesan::delete/$1'); // Alias

// --- User Admin (UNDERSCORE) ---
$routes->get('/user_admin', 'User::index');
$routes->get('/admin/user_admin', 'User::index'); // Alias

$routes->get('/user_admin/create', 'User::create');
$routes->get('/admin/user_admin/create', 'User::create'); // Alias

$routes->post('/user_admin/store', 'User::store');
$routes->post('/admin/user_admin/store', 'User::store'); // Alias

$routes->get('/user_admin/edit/(:num)', 'User::edit/$1');
$routes->get('/admin/user_admin/edit/(:num)', 'User::edit/$1'); // Alias

$routes->post('/user_admin/update/(:num)', 'User::update/$1');
$routes->post('/admin/user_admin/update/(:num)', 'User::update/$1'); // Alias

$routes->get('/user_admin/delete/(:num)', 'User::delete/$1');
$routes->get('/admin/user_admin/delete/(:num)', 'User::delete/$1'); // Alias