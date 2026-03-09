<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->get('/', 'Booking::index');
$routes->get('booking', 'Booking::index');
$routes->post('booking/store', 'Booking::store');
$routes->get('booking/success', 'Booking::success');
$routes->post('booking/get_price', 'Booking::getPrice'); // New AJAX route

// Auth Routes
$routes->get('auth', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->get('auth/logout', 'Auth::logout');

// Admin Routes
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Admin::index');
    $routes->get('bookings', 'Admin::bookings');
    $routes->get('bookings/create', 'Admin::createBooking');
    $routes->post('bookings/store', 'Admin::storeBooking');
    $routes->get('bookings/status/(:num)/(:segment)', 'Admin::updateStatus/$1/$2');
    
    // Checklist & Edit
    $routes->get('bookings/edit/(:num)', 'Admin::edit/$1');
    $routes->post('bookings/update/(:num)', 'Admin::update/$1');
    $routes->get('bookings/remove_artist/(:num)', 'Admin::removeArtist/$1');
    $routes->get('bookings/export/(:num)', 'Admin::export/$1'); // Export route

    // Calendar
    $routes->get('calendar', 'Admin::calendar');
    $routes->get('getEvents', 'Admin::getEvents');
    $routes->post('calendar/block', 'Admin::blockDate');
    $routes->post('calendar/unblock', 'Admin::unblockDate');

    // Master Management (Artists, Regions, Packages)
    $routes->get('artists', 'Admin::viewArtists');
    $routes->get('assistants', 'Admin::viewAssistants');
    $routes->post('artists/save', 'Admin::saveArtist');
    $routes->get('artists/delete/(:num)', 'Admin::deleteArtist/$1');

    $routes->get('regions', 'Admin::viewRegions');
    $routes->post('regions/save', 'Admin::saveRegion');
    $routes->get('regions/delete/(:num)', 'Admin::deleteRegion/$1');

    $routes->get('packages', 'Admin::viewPackages');
    $routes->post('packages/save', 'Admin::savePackage');
    $routes->get('packages/edit/(:num)', 'Admin::editPackage/$1');
    
    // Reports
    $routes->get('reports/artist_work', 'Admin::artistWorkload');
});
