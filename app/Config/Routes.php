<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rute Home
$routes->get('/', 'Home::index');

// Rute Blog
$routes->group('blog', static function ($routes) {
    // Menampilkan daftar semua artikel
    $routes->get('/', 'Blog::index');
    
    // Menampilkan detail artikel berdasarkan ID
    $routes->get('detail/(:num)', 'Blog::detail/$1');
    
    // Menampilkan halaman tentang
    $routes->get('about', 'Blog::about');
    
    // Menampilkan form buat artikel
    $routes->get('create', 'Blog::create');
    
    // Proses pembuatan artikel (POST)
    $routes->post('store', 'Blog::store');
});

// Alternatif: Rute tanpa group (tidak perlu /blog sebagai prefix)
// $routes->get('articles', 'Blog::index');
// $routes->get('articles/detail/(:num)', 'Blog::detail/$1');
// $routes->get('about', 'Blog::about');
// $routes->get('create', 'Blog::create');
