<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'Auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth routes
$route['login']    = 'Auth/login';
$route['register'] = 'Auth/register';
$route['logout']   = 'Auth/logout';

// Dashboard
$route['dashboard'] = 'Dashboard/index';

// Laporan CRUD
$route['laporan']              = 'Laporan/index';
$route['laporan/create']       = 'Laporan/create';
$route['laporan/store']        = 'Laporan/store';
$route['laporan/edit/(:num)']  = 'Laporan/edit/$1';
$route['laporan/update/(:num)']= 'Laporan/update/$1';
$route['laporan/delete/(:num)']= 'Laporan/delete/$1';
