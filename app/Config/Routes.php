<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('services', 'Home::services');
$routes->get('staff', 'Home::staff');
$routes->get('contact', 'Home::contact');
$routes->post('payment-mandate', 'Home::paymentMandate');
