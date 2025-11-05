<?php

use CodeIgniter\Router\RouteCollection;
$routes->setAutoRoute(false);
/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get("lista", "Tributos::index");
$routes->get("crear", "Tributos::crear");
$routes->post("guardar","Tributos::guardar");
$routes->get("borrar/(:num)","Tributos::borrar/$1");
$routes->get("editar/(:num)","Tributos::editar/$1");
$routes->post("actualizar","Tributos::actualizar");