<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('catalog', 'Home::catalog');
$routes->get('store/(:segment)', 'StoreController::show/$1');
$routes->get('promotions', 'Home::promotions');
$routes->get('mens-fashion', 'Home::mensFashion');
$routes->get('womens-fashion', 'Home::womensFashion');
$routes->get('streetwear-drops', 'Home::streetwearDrops');
$routes->get('vintage-archive', 'Home::vintageArchive');

// Detail product, wishlist (halaman), cart (halaman)
$routes->get('product/(:num)', 'ProductController::show/$1');
$routes->get('product/(:num)/variants', 'CartController::variants/$1');
$routes->get('wishlist', 'WishlistController::index');
$routes->get('cart', 'CartController::index');

$routes->post('cart/update', 'CartController::update', ['filter' => 'csrf']);
$routes->post('cart/remove', 'CartController::remove', ['filter' => 'csrf']);
$routes->post('cart/checkout', 'CartController::checkout', ['filter' => 'csrf']);
$routes->post('cart/buy-now', 'CartController::buyNow', ['filter' => 'csrf']);

// Login magic link
$routes->get('login', 'LoginController::index');
$routes->post('login', 'LoginController::send');
$routes->get('login/verify', 'LoginController::verify');
$routes->get('logout', 'LoginController::logout');

// Login admin (email dan password)
$routes->get('admin/login', 'Admin\AdminLoginController::index');
$routes->post('admin/login', 'Admin\AdminLoginController::login', ['filter' => 'csrf']);

// Logout
$routes->post('logout', 'LoginController::logout');

// Wajib login
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('wishlist/toggle', 'WishlistController::toggle', ['filter' => 'csrf']);
    $routes->post('cart/add', 'CartController::add', ['filter' => 'csrf']);
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout/place', 'CheckoutController::place', ['filter' => 'csrf']);
    $routes->get('orders/(:num)/confirmation', 'OrderController::confirmation/$1');

    $routes->get('addresses', 'AddressController::index');
    $routes->post('addresses', 'AddressController::store', ['filter' => 'csrf']);
    $routes->post('addresses/(:num)/default', 'AddressController::setDefault/$1', ['filter' => 'csrf']);
    $routes->post('addresses/(:num)/delete', 'AddressController::delete/$1', ['filter' => 'csrf']);

    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->post('orders/(:num)/cancel', 'OrderController::cancel/$1', ['filter' => 'csrf']);

    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile', 'ProfileController::update', ['filter' => 'csrf']);

    // Payment Cards
    $routes->post('profile/cards', 'ProfileController::storeCard', ['filter' => 'csrf']);
    $routes->post('profile/cards/(:num)/default', 'ProfileController::setDefaultCard/$1', ['filter' => 'csrf']);
    $routes->post('profile/cards/(:num)/delete', 'ProfileController::deleteCard/$1', ['filter' => 'csrf']);

    // Linked Payments
    $routes->post('profile/payments/(:num)/toggle', 'ProfileController::togglePayment/$1', ['filter' => 'csrf']);

    $routes->get('ready-stock', 'Home::readyStock');

    // Seller Application
    $routes->get('seller/apply', 'SellerApplicationController::form');
    $routes->get(
        'seller/application/status',
        'SellerApplicationController::status'
    );

    $routes->post(
        'seller/application',
        'SellerApplicationController::apply',
        ['filter' => 'csrf']
    );

    // Seller - Halaman (penolakan tampil sebagai halaman, bukan JSON)
    $routes->group('seller', ['filter' => 'seller:page'], static function ($routes) {
        $routes->get('listings', 'Seller\SellerListingController::index');
        $routes->get('listings/new', 'Seller\SellerListingController::create');
        $routes->get('listings/(:num)/edit', 'Seller\SellerListingController::edit/$1');
    });

    // Seller - Product Management
    $routes->group('seller', ['filter' => 'seller'], static function ($routes) {

        // Get all seller products
        $routes->get(
            'products',
            'Seller\SellerProductController::index'
        );

        // Get product creation options
        $routes->get(
            'products/create-options',
            'Seller\SellerProductController::optionsForCreate'
        );

        // Get product detail
        $routes->get(
            'products/(:num)',
            'Seller\SellerProductController::show/$1'
        );

        // Create product
        $routes->post(
            'products',
            'Seller\SellerProductController::create',
            ['filter' => 'csrf']
        );

        // Update product
        $routes->post('products/(:num)', 'Seller\SellerProductController::update/$1', ['filter' => 'csrf']);

        // Activate/deactivate and soft delete product
        $routes->post('products/(:num)/toggle-active', 'Seller\SellerProductController::toggleActive/$1', ['filter' => 'csrf']);
        $routes->post('products/(:num)/delete', 'Seller\SellerProductController::delete/$1', ['filter' => 'csrf']);

        // Manage product images
        $routes->post('products/(:num)/images', 'Seller\SellerProductController::addImages/$1', ['filter' => 'csrf']);
        $routes->post('products/(:num)/images/(:num)/delete', 'Seller\SellerProductController::deleteImage/$1/$2', ['filter' => 'csrf']);

    });

    // Halaman admin (penolakan tampil sebagai halaman)
    $routes->group('admin', ['filter' => 'admin:page'], static function ($routes) {
        $routes->get('/', 'Admin\DashboardController::index');
        $routes->get('applications', 'Admin\SellerApplicationsController::index');
        $routes->get('applications/(:num)', 'Admin\SellerApplicationsController::show/$1');
        $routes->get('shops', 'Admin\SellerManagementController::index');
        $routes->get('shops/(:num)', 'Admin\SellerManagementController::show/$1');
        $routes->get('categories', 'Admin\CategoryController::index');
        $routes->get('profile', 'Admin\AdminProfileController::index');
        $routes->post('profile', 'Admin\AdminProfileController::update', ['filter' => 'csrf']);
    });

    // Admin - Seller Approval
    $routes->group('admin', ['filter' => 'admin'], static function ($routes) {
        $routes->get(
            'sellers/pending',
            'Admin\SellerApprovalController::index'
        );

        $routes->get(
            'sellers/(:num)',
            'Admin\SellerApprovalController::show/$1'
        );

        $routes->post(
            'sellers/(:num)/approve',
            'Admin\SellerApprovalController::approve/$1',
            ['filter' => 'csrf']
        );

        $routes->post(
            'sellers/(:num)/reject',
            'Admin\SellerApprovalController::reject/$1',
            ['filter' => 'csrf']
        );

        $routes->post(
            'sellers/(:num)/toggle-active',
            'Admin\SellerManagementController::toggleActive/$1',
            ['filter' => 'csrf']
        );

        $routes->post('categories', 'Admin\CategoryController::create', ['filter' => 'csrf']);
        $routes->post('categories/(:num)', 'Admin\CategoryController::update/$1', ['filter' => 'csrf']);
        $routes->post('categories/(:num)/delete', 'Admin\CategoryController::delete/$1', ['filter' => 'csrf']);

    });

});