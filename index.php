<?php

session_start();

require 'config/env.php';
require 'Router.php';

require_once "./controllers/AuthController.php";

/*
|--------------------------------------------------------------------------
| ROUTER
|--------------------------------------------------------------------------
*/

$router = new Router();

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

$router->add('login', ['AuthController', 'index']);

$router->add('auth_login', ['AuthController', 'login']);

$router->add('logout', ['AuthController', 'logout']);

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

$router->add('dashboard', ['DashboardController', 'index']);

/*
|--------------------------------------------------------------------------
| USUARIOS
|--------------------------------------------------------------------------
*/

$router->add('usuarios',        ['UsuariosController', 'index']);
$router->add('usuarios_new',    ['UsuariosController', 'new']);
$router->add('usuarios_create', ['UsuariosController', 'create']);

/*
|--------------------------------------------------------------------------
| CLIENTES
|--------------------------------------------------------------------------
*/

$router->add('clientes',        ['ClientesController', 'index']);
$router->add('clientes_new',    ['ClientesController', 'new']);
$router->add('clientes_create', ['ClientesController', 'create']);
$router->add('clientes_edit',   ['ClientesController', 'edit']);
$router->add('clientes_update', ['ClientesController', 'update']);
$router->add('clientes_delete', ['ClientesController', 'delete']);

/*
|--------------------------------------------------------------------------
| PELICULAS
|--------------------------------------------------------------------------
*/

$router->add('peliculas',        ['PeliculasController', 'index']);
$router->add('peliculas_new',    ['PeliculasController', 'new']);
$router->add('peliculas_create', ['PeliculasController', 'create']);
$router->add('peliculas_edit',   ['PeliculasController', 'edit']);
$router->add('peliculas_update', ['PeliculasController', 'update']);
$router->add('peliculas_delete', ['PeliculasController', 'delete']);

/*
|--------------------------------------------------------------------------
| SALAS
|--------------------------------------------------------------------------
*/

$router->add('salas',        ['SalasController', 'index']);
$router->add('salas_new',    ['SalasController', 'new']);
$router->add('salas_create', ['SalasController', 'create']);
$router->add('salas_edit',   ['SalasController', 'edit']);
$router->add('salas_update', ['SalasController', 'update']);
$router->add('salas_delete', ['SalasController', 'delete']);

/*
|--------------------------------------------------------------------------
| FUNCIONES
|--------------------------------------------------------------------------
*/

$router->add('funciones',        ['FuncionesController', 'index']);
$router->add('funciones_new',    ['FuncionesController', 'new']);
$router->add('funciones_create', ['FuncionesController', 'create']);
$router->add('funciones_edit',   ['FuncionesController', 'edit']);
$router->add('funciones_update', ['FuncionesController', 'update']);
$router->add('funciones_delete', ['FuncionesController', 'delete']);

/*
|--------------------------------------------------------------------------
| ASIENTOS
|--------------------------------------------------------------------------
*/

$router->add('asientos',        ['AsientosController', 'index']);
$router->add('asientos_new',    ['AsientosController', 'new']);
$router->add('asientos_create', ['AsientosController', 'create']);
$router->add('asientos_edit',   ['AsientosController', 'edit']);
$router->add('asientos_update', ['AsientosController', 'update']);
$router->add('asientos_delete', ['AsientosController', 'delete']);

/*
|--------------------------------------------------------------------------
| FACTURAS
|--------------------------------------------------------------------------
*/

$router->add('facturas',     ['FacturasController', 'index']);
$router->add('facturas_ver', ['FacturasController', 'ver']);

/*
|--------------------------------------------------------------------------
| PAGOS
|--------------------------------------------------------------------------
*/

$router->add('pagos', ['PagosController', 'index']);

/*
|--------------------------------------------------------------------------
| METODOS PAGO
|--------------------------------------------------------------------------
*/

$router->add('metodos_pago',   ['MetodosPagoController', 'index']);
$router->add('metodos_new',    ['MetodosPagoController', 'new']);
$router->add('metodos_create', ['MetodosPagoController', 'create']);
$router->add('metodos_edit',   ['MetodosPagoController', 'edit']);
$router->add('metodos_update', ['MetodosPagoController', 'update']);
$router->add('metodos_delete', ['MetodosPagoController', 'delete']);

/*
|--------------------------------------------------------------------------
| ROLES
|--------------------------------------------------------------------------
*/

$router->add('roles',        ['RolesController', 'index']);
$router->add('roles_new',    ['RolesController', 'new']);
$router->add('roles_create', ['RolesController', 'create']);
$router->add('roles_edit',   ['RolesController', 'edit']);
$router->add('roles_update', ['RolesController', 'update']);
$router->add('roles_delete', ['RolesController', 'delete']);

/*
|--------------------------------------------------------------------------
| VENTAS
|--------------------------------------------------------------------------
*/

$router->add('ventas',       ['VentasController', 'index']);
$router->add('ventas_new',   ['VentasController', 'new']);
$router->add('ventas_create',['VentasController', 'create']);


$router->add('productos',         ['ProductosController', 'index']);
$router->add('productos_new',     ['ProductosController', 'new']);
$router->add('productos_create',  ['ProductosController', 'create']);
$router->add('productos_edit',    ['ProductosController', 'edit']);
$router->add('productos_update',  ['ProductosController', 'update']);
$router->add('productos_delete',  ['ProductosController', 'delete']);

// RUTAS index.php

$router->add( 'combos', ['CombosController', 'index']);
$router->add( 'combos_new', ['CombosController', 'new']);
$router->add('combos_create',['CombosController', 'create']);
$router->add(   'combos_edit', ['CombosController', 'edit']);
$router->add(   'combos_update', ['CombosController', 'update']);
$router->add( 'combos_delete', ['CombosController', 'delete']);
$router->add('combos_detalle',['CombosController', 'detalle']);

$router->add( 'boletos',['BoletosController', 'index']);
$router->add( 'boletos_ticket',['BoletosController', 'ticket']);
$router->add('estados_funcion',['EstadosFuncionController', 'index']);
$router->add('estados_funcion_new',  ['EstadosFuncionController', 'new']);
$router->add(  'estados_funcion_create',['EstadosFuncionController', 'create']);
$router->add( 'estados_funcion_edit',  ['EstadosFuncionController', 'edit']);
$router->add('estados_funcion_update',['EstadosFuncionController', 'update']);
$router->add( 'estados_funcion_delete', ['EstadosFuncionController', 'delete']);
/*
|--------------------------------------------------------------------------
| DEFAULT
|--------------------------------------------------------------------------
*/

$routeDefault = 'login';

$router->dispatch($routeDefault);