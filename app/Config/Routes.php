<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index' );
$routes->get('service', 'Home::service');
$routes->get('services', 'Home::services');
$routes->get('contact', 'Home::contact');
$routes->get('gallery', 'Home::gallery');
$routes->group('admin', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('login', 'Admin::login');
    $routes->post('login/auth', 'Admin::auth');
    $routes->get('logout', 'Admin::logout');
    $routes->group('', ['filter' => 'auth'], function($routes) {
        // Profile & Settings routes
        $routes->post('settings/change-password', 'Admin::changePassword');
        $routes->post('settings/update-profile', 'Admin::updateProfile');
        $routes->get('profile', 'Admin::profile');
        $routes->get('dashboard', 'Admin::dashboard');
        $routes->get('settings', 'Admin::settings');
        $routes->post('settings/update', 'Admin::updateSettings');
        $routes->get('services', 'Admin::manageServices');
        $routes->post('services/add', 'Admin::addService');
        $routes->post('services/update/(:num)', 'Admin::updateService/$1');
        $routes->post('services/delete/(:num)', 'Admin::deleteService/$1');
        $routes->get('gallery', 'Admin::manageGallery');
        $routes->post('gallery/upload', 'Admin::uploadImage');
        $routes->post('gallery/update/(:num)', 'Admin::updateImage/$1');
        $routes->post('gallery/delete/(:num)', 'Admin::deleteImage/$1');
    });
});