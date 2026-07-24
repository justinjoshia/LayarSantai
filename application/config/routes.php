<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Default controller
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth routes 
$route['auth/login'] = 'auth/login';
$route['auth/register'] = 'auth/register';
$route['auth/logout'] = 'auth/logout';

// Home routes
$route['home'] = 'home';
$route['home/film/(:num)'] = 'home/film/$1';
$route['home/search'] = 'home/search';
$route['watch/(:num)'] = 'home/watch/$1';

// Admin routes
$route['admin/dashboard'] = 'admin/dashboard';
$route['admin/films'] = 'admin/films';
$route['admin/films/add'] = 'admin/add_film';
$route['admin/films/edit/(:num)'] = 'admin/edit_film/$1';
$route['admin/films/delete/(:num)'] = 'admin/delete_film/$1';

// Short routes
$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';