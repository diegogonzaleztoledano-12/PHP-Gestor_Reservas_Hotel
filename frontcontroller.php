<?php
require_once 'controllers/UsuariosController.php';
require_once 'controllers/HotelesController.php';
require_once 'controllers/HabitacionesController.php';
require_once 'controllers/ReservasController.php';

define('CONTROLADOR_DEFECTO', 'Usuarios');
define('ACCION_DEFECTO', 'mostrarLogin');

function lanzarAccion($controllerObj)
{
    if (isset($_GET["action"]) && method_exists($controllerObj, $_GET["action"])) {
        $controllerObj->{$_GET["action"]}();
    } else {
        $accion = ACCION_DEFECTO;
        $controllerObj->$accion();
    }
}

function cargarControlador($nombreControlador)
{
    $controlador = $nombreControlador . 'Controller';
    if (class_exists($controlador)) {
        return new $controlador();
    } else {
        die("Error: El controlador no existe.");
    }
}

$controllerName = $_GET["controller"] ?? CONTROLADOR_DEFECTO;

if (!isset($_SESSION['usuario']) && $controllerName !== 'Usuarios') {
    $controllerName = 'Usuarios';
}

$controllerObj = cargarControlador($controllerName);
lanzarAccion($controllerObj);
