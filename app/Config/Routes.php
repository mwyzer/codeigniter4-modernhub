<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Auth');
$routes->setDefaultMethod('login');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

//--------------------------------------------------------------------
// Auth Routes (No Auth Required)
//--------------------------------------------------------------------
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attemptLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::attemptRegister');
$routes->get('/logout', 'Auth::logout');

//--------------------------------------------------------------------
// Protected Routes (Auth Required)
//--------------------------------------------------------------------
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    
    // Dashboard
    $routes->get('/dashboard', 'Dashboard::index');
    
    // Projects
    $routes->get('/projects', 'Projects::index');
    $routes->get('/projects/create', 'Projects::create');
    $routes->post('/projects/store', 'Projects::store');
    $routes->get('/projects/(:num)/edit', 'Projects::edit/$1');
    $routes->post('/projects/(:num)/update', 'Projects::update/$1');
    $routes->delete('/projects/(:num)/delete', 'Projects::delete/$1');
    $routes->get('/projects/(:num)', 'Projects::show/$1');
    
    // Project Members
    $routes->get('/projects/(:num)/members', 'Members::index/$1');
    $routes->post('/projects/(:num)/members/add', 'Members::add/$1');
    $routes->delete('/projects/(:num)/members/remove/(:num)', 'Members::remove/$1/$2');
    
    // Tasks
    $routes->get('/projects/(:num)/tasks', 'Tasks::index/$1');
    $routes->get('/projects/(:num)/tasks/create', 'Tasks::create/$1');
    $routes->post('/projects/(:num)/tasks/store', 'Tasks::store/$1');
    $routes->get('/tasks/(:num)/edit', 'Tasks::edit/$1');
    $routes->post('/tasks/(:num)/update', 'Tasks::update/$1');
    $routes->delete('/tasks/(:num)/delete', 'Tasks::delete/$1');
    $routes->get('/tasks/(:num)', 'Tasks::show/$1');
    $routes->post('/tasks/(:num)/status', 'Tasks::updateStatus/$1');
    
    // Task Comments
    $routes->post('/tasks/(:num)/comments', 'Tasks::addComment/$1');
    
    // Users (Admin only)
    $routes->get('/users', 'Users::index');
    $routes->get('/users/create', 'Users::create');
    $routes->post('/users/store', 'Users::store');
    $routes->get('/users/(:num)/edit', 'Users::edit/$1');
    $routes->post('/users/(:num)/update', 'Users::update/$1');
    $routes->delete('/users/(:num)/delete', 'Users::delete/$1');
    
    // Activity Logs (Admin only)
    $routes->get('/activity-logs', 'ActivityLogs::index');
});

//--------------------------------------------------------------------
// API Routes
//--------------------------------------------------------------------
$routes->group('api', ['filter' => 'auth'], static function ($routes) {
    $routes->get('projects', 'Api\Projects::index');
    $routes->get('projects/(:num)', 'Api\Projects::show/$1');
    $routes->post('projects', 'Api\Projects::store');
    $routes->put('projects/(:num)', 'Api\Projects::update/$1');
    $routes->delete('projects/(:num)', 'Api\Projects::delete/$1');
    
    $routes->get('projects/(:num)/tasks', 'Api\Tasks::index/$1');
    $routes->get('tasks/(:num)', 'Api\Tasks::show/$1');
    $routes->post('tasks', 'Api\Tasks::store');
    $routes->put('tasks/(:num)', 'Api\Tasks::update/$1');
    $routes->delete('tasks/(:num)', 'Api\Tasks::delete/$1');
    
    $routes->get('dashboard/stats', 'Api\Dashboard::stats');
});
