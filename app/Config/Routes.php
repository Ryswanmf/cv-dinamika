<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/about', 'Home::about');
$routes->get('/service', 'Home::service');
$routes->get('/project', 'Home::project');
$routes->get('/contact', 'Home::contact');
$routes->post('/contact/submit', 'Home::contactSubmit');
$routes->get('/team', 'Home::team');
$routes->get('/feature', 'Home::feature');
$routes->get('/testimonial', 'Home::testimonial');

// Admin Routes
$routes->group('admin', function($routes) {
    $routes->get('login', 'Admin\Auth::login');
    $routes->post('login/attempt', 'Admin\Auth::attemptLogin');
    $routes->get('logout', 'Admin\Auth::logout');
    $routes->get('dashboard', 'Admin\Dashboard::index');
    
    // Services CRUD
    $routes->get('services', 'Admin\Services::index');
    $routes->get('services/create', 'Admin\Services::create');
    $routes->post('services/store', 'Admin\Services::store');
    $routes->get('services/edit/(:num)', 'Admin\Services::edit/$1');
    $routes->post('services/update/(:num)', 'Admin\Services::update/$1');
    $routes->get('services/delete/(:num)', 'Admin\Services::delete/$1');
    
    // Projects CRUD
    $routes->get('projects', 'Admin\Projects::index');
    $routes->get('projects/create', 'Admin\Projects::create');
    $routes->post('projects/store', 'Admin\Projects::store');
    $routes->get('projects/edit/(:num)', 'Admin\Projects::edit/$1');
    $routes->post('projects/update/(:num)', 'Admin\Projects::update/$1');
    $routes->get('projects/delete/(:num)', 'Admin\Projects::delete/$1');
    
    // Team CRUD
    $routes->get('team', 'Admin\Team::index');
    $routes->get('team/create', 'Admin\Team::create');
    $routes->post('team/store', 'Admin\Team::store');
    $routes->get('team/edit/(:num)', 'Admin\Team::edit/$1');
    $routes->post('team/update/(:num)', 'Admin\Team::update/$1');
    $routes->get('team/delete/(:num)', 'Admin\Team::delete/$1');
    
    // Testimonials CRUD
    $routes->get('testimonials', 'Admin\Testimonials::index');
    $routes->get('testimonials/create', 'Admin\Testimonials::create');
    $routes->post('testimonials/store', 'Admin\Testimonials::store');
    $routes->get('testimonials/edit/(:num)', 'Admin\Testimonials::edit/$1');
    $routes->post('testimonials/update/(:num)', 'Admin\Testimonials::update/$1');
    $routes->get('testimonials/delete/(:num)', 'Admin\Testimonials::delete/$1');
    
    // Contact Messages
    $routes->get('contacts', 'Admin\Contacts::index');
    $routes->get('contacts/view/(:num)', 'Admin\Contacts::view/$1');
    $routes->get('contacts/delete/(:num)', 'Admin\Contacts::delete/$1');
    
    // Settings
    $routes->get('settings', 'Admin\Settings::index');
    $routes->post('settings/update', 'Admin\Settings::update');
});

