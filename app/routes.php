<?php
declare(strict_types=1);
use App\Controllers\AuthController;
use App\Controllers\PanelController;
use App\Controllers\UsuariosController;
use App\Controllers\PropiedadesController;
use App\Core\Router;

$router = new Router();
$router->get('/login', [AuthController::class, 'mostrarLogin'], ['publica'=>true]);
$router->post('/login', [AuthController::class, 'iniciarSesion'], ['publica'=>true]);
$router->get('/', [PanelController::class, 'inicio']);
$router->post('/logout', [AuthController::class, 'cerrarSesion']);
$router->get('/usuarios', [UsuariosController::class, 'index'], ['roles'=>['administrador']]);
$router->post('/usuarios/crear', [UsuariosController::class, 'crear'], ['roles'=>['administrador']]);
$router->post('/usuarios/estado', [UsuariosController::class, 'cambiarEstado'], ['roles'=>['administrador']]);
$roles = ['roles'=>['administrador','analista','encargado']];
$router->get('/propiedades', [PropiedadesController::class, 'index'], $roles);
$router->get('/propiedades/descartadas', [PropiedadesController::class, 'descartadas'], $roles);
$router->get('/propiedades/nueva', [PropiedadesController::class, 'nueva'], $roles);
$router->get('/propiedades/verificar-direccion', [PropiedadesController::class, 'verificarDireccion'], $roles);
$router->get('/propiedades/detalle', [PropiedadesController::class, 'detalle'], $roles);
$router->post('/propiedades/crear', [PropiedadesController::class, 'crear'], $roles);
$router->post('/propiedades/comparables', [PropiedadesController::class, 'actualizarComparables'], $roles);
$router->post('/propiedades/renta', [PropiedadesController::class, 'actualizarRenta'], $roles);
$router->post('/propiedades/descartar', [PropiedadesController::class, 'descartar'], $roles);
$router->post('/propiedades/restaurar', [PropiedadesController::class, 'restaurar'], $roles);
return $router;
