<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --------------------------------------------------------------------------
// Public Website Routes
// --------------------------------------------------------------------------
$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('quality', 'HomeController::quality');
$routes->get('sustainability', 'HomeController::sustainability');
$routes->get('contact', 'HomeController::contact');
$routes->post('contact/submit', 'HomeController::submitEnquiry');

$routes->get('products', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::detail/$1');

$routes->get('gallery/images', 'GalleryController::images');
$routes->get('gallery/videos', 'GalleryController::videos');

// --------------------------------------------------------------------------
// Admin Authentication (public)
// --------------------------------------------------------------------------
$routes->get('admin/login', 'Admin\AuthController::login');
$routes->post('admin/login', 'Admin\AuthController::attemptLogin');
$routes->post('admin/logout', 'Admin\AuthController::logout');

// --------------------------------------------------------------------------
// Admin Panel (Protected by AdminAuthFilter)
// --------------------------------------------------------------------------
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'adminAuth'], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');

    // Account password
    $routes->get('password', 'AuthController::passwordForm');
    $routes->post('password', 'AuthController::updatePassword');

    // 1. Website Basic Details + WhatsApp
    $routes->get('settings', 'SettingController::index');
    $routes->post('settings', 'SettingController::update');

    // 1B. Multiple Branches CRUD
    $routes->get('branches/create', 'BranchController::create');
    $routes->post('branches/store', 'BranchController::store');
    $routes->get('branches/edit/(:num)', 'BranchController::edit/$1');
    $routes->post('branches/update/(:num)', 'BranchController::update/$1');
    $routes->post('branches/delete/(:num)', 'BranchController::delete/$1');

    // 2A. Image Gallery CRUD
    $routes->get('gallery/images', 'ImageGalleryController::index');
    $routes->get('gallery/images/create', 'ImageGalleryController::create');
    $routes->post('gallery/images/store', 'ImageGalleryController::store');
    $routes->get('gallery/images/edit/(:num)', 'ImageGalleryController::edit/$1');
    $routes->post('gallery/images/update/(:num)', 'ImageGalleryController::update/$1');
    $routes->post('gallery/images/delete/(:num)', 'ImageGalleryController::delete/$1');

    // 2B. Video Gallery CRUD (YouTube embeds)
    $routes->get('gallery/videos', 'VideoGalleryController::index');
    $routes->get('gallery/videos/create', 'VideoGalleryController::create');
    $routes->post('gallery/videos/store', 'VideoGalleryController::store');
    $routes->get('gallery/videos/edit/(:num)', 'VideoGalleryController::edit/$1');
    $routes->post('gallery/videos/update/(:num)', 'VideoGalleryController::update/$1');
    $routes->post('gallery/videos/delete/(:num)', 'VideoGalleryController::delete/$1');

    // 3. About Us Page
    $routes->get('about', 'AboutController::edit');
    $routes->post('about', 'AboutController::update');

    // 4. Home Page Slider CRUD
    $routes->get('sliders', 'SliderController::index');
    $routes->get('sliders/create', 'SliderController::create');
    $routes->post('sliders/store', 'SliderController::store');
    $routes->get('sliders/edit/(:num)', 'SliderController::edit/$1');
    $routes->post('sliders/update/(:num)', 'SliderController::update/$1');
    $routes->post('sliders/delete/(:num)', 'SliderController::delete/$1');

    // 5. Products CRUD + Image Gallery + Video Gallery + PDF Attachment
    $routes->get('products', 'ProductController::index');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1');
    $routes->post('products/delete-image/(:num)', 'ProductController::deleteImage/$1');
    $routes->post('products/delete-video/(:num)', 'ProductController::deleteVideo/$1');
    $routes->post('products/delete-pdf/(:num)', 'ProductController::deletePdf/$1');

    // Recommended: Enquiries Inbox
    $routes->get('enquiries', 'EnquiryController::index');
    $routes->post('enquiries/toggle-read/(:num)', 'EnquiryController::toggleRead/$1');
    $routes->post('enquiries/delete/(:num)', 'EnquiryController::delete/$1');
});
