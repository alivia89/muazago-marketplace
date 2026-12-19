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

$routes->post('cart/update', 'CartController::update');
$routes->post('cart/remove', 'CartController::remove');
$routes->post('cart/checkout', 'CartController::checkout');
$routes->post('cart/buy-now', 'CartController::buyNow');

// Login magic link
$routes->get('login', 'LoginController::index');
$routes->post('login', 'LoginController::send');
$routes->get('login/verify', 'LoginController::verify');
$routes->get('logout', 'LoginController::logout');

// Logout
$routes->post('logout', 'LoginController::logout');

// Wajib login
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('wishlist/toggle', 'WishlistController::toggle');
    $routes->post('cart/add', 'CartController::add');
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout/place', 'CheckoutController::place');
    $routes->get('orders/(:num)/confirmation', 'OrderController::confirmation/$1');

    $routes->get('addresses', 'AddressController::index');
    $routes->post('addresses', 'AddressController::store');
    $routes->post('addresses/(:num)/default', 'AddressController::setDefault/$1');
    $routes->post('addresses/(:num)/delete', 'AddressController::delete/$1');

    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->post('orders/(:num)/cancel', 'OrderController::cancel/$1');

    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile', 'ProfileController::update');

    // Payment Cards
    $routes->post('profile/cards', 'ProfileController::storeCard');
    $routes->post('profile/cards/(:num)/delete', 'ProfileController::deleteCard/$1');

    // Linked Payments
    $routes->post('profile/payments/(:num)/toggle', 'ProfileController::togglePayment/$1');

    $routes->get('ready-stock', 'Home::readyStock');

    // Seller Application
    $routes->get(
        'seller/application/status',
        'SellerApplicationController::status'
    );

    $routes->post(
        'seller/application',
        'SellerApplicationController::apply'
    );
});