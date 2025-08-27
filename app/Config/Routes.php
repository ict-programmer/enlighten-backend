<?php

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route to the Home controller's index method
$routes->get('/', 'Home::index');

// Set the default controller
$routes->setDefaultController('Home');

// Override for 404 errors
$routes->set404Override();

// Disable automatic translation of dashes in controller/method names
$routes->setTranslateURIDashes(FALSE);

$routes->setAutoRoute(true);
// Frontend routes
$routes->get('registration', 'Home::user_registration');
$routes->get('login', 'Home::login');
$routes->post('user_login', 'Home::login_process'); // Use POST for login
$routes->get('forgotpassword', 'Home::forgotpassword');
$routes->post('set_password', 'Home::set_password'); // Use POST for setting new password
$routes->get('about-us', 'Home::about_us');
$routes->get('contact-us', 'Home::contact_us');
