<?php
// index.php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', '1');                              // guardar los errores en un archivo
ini_set('error_log', __DIR__ . '/logs/php-error.log');

// Sin session_start() $_SESSION no se guarda entre peticiones (lo necesita el token CSRF)
session_start();

require_once __DIR__ . '/controllers/Utilidades.php';
require_once __DIR__ . '/controllers/appController.php';

// Las clases están en el namespace "controllers": hay que importarlas para usarlas por su nombre corto
use controllers\Utilidades;
use controllers\appController;

// Todos los POST deben tener el token correcto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals(Utilidades::tokenCsrf(), $token)) {
        http_response_code(403);
        exit('Petición no válida. Recarga la página e inténtalo de nuevo.');
    }
}

// Lista de acciones que se permiten llamar desde la URL
$accionesPermitidas = ['index'];

$action = $_GET['action'] ?? 'index';
if (!in_array($action, $accionesPermitidas, true)) {
    $action = 'index';
}

$controller = new appController();

try{
    $controller->$action();
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo 'Ha ocurrido un error. Inténtalo de nuevo más tarde.';
}