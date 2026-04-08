<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =========================================================================
// PUBLIC ROUTES
// =========================================================================

// Home / Landing Page
$routes->get('/', 'HomeController::index');

// Newsroom listing
$routes->get('newsroom', 'NewsroomController::index');
$routes->get('newsroom/kategori/(:segment)', 'NewsroomController::category/$1');

// Single article
$routes->get('newsroom/(:segment)', 'NewsroomController::show/$1');

// =========================================================================
// ADMIN AUTH ROUTES
// =========================================================================
$routes->get('admin/login',  'Admin\AuthController::login');
$routes->post('admin/login', 'Admin\AuthController::loginPost');
$routes->get('admin/logout', 'Admin\AuthController::logout');

// =========================================================================
// ADMIN CMS ROUTES  (protected by AuthFilter)
// =========================================================================
$routes->group('admin', ['filter' => 'auth'], function ($routes) {

    // Dashboard
    $routes->get('/', 'Admin\DashboardController::index');
    $routes->get('dashboard', 'Admin\DashboardController::index');

    // Articles CRUD
    $routes->get('artikel',                'Admin\ArticleController::index');
    $routes->get('artikel/buat',           'Admin\ArticleController::create');
    $routes->post('artikel/simpan',        'Admin\ArticleController::store');
    $routes->get('artikel/edit/(:num)',    'Admin\ArticleController::edit/$1');
    $routes->post('artikel/update/(:num)', 'Admin\ArticleController::update/$1');
    $routes->post('artikel/hapus/(:num)',  'Admin\ArticleController::destroy/$1');

    // Image upload (AJAX)
    $routes->post('artikel/upload-gambar', 'Admin\ArticleController::uploadImage');
});
