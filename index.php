<?php
// Punto de entrada y enrutador del sistema

session_start();

require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/config/security.php';
require_once __DIR__ . '/app/models/Usuario.php';

$ruta = trim($_GET['ruta'] ?? '');

if ($ruta === '') {
    $ruta = 'home';
}

$partes = explode('/', $ruta);
$modulo = $partes[0] !== '' ? $partes[0] : 'home';
$accion = $partes[1] ?? 'index';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_validar($_POST['csrf_token'] ?? null)) {
    if ($modulo === 'home' && $accion === 'login') {
        $_SESSION['login_error'] = 'La sesión expiró. Intenta iniciar sesión nuevamente.';
        header('Location: index.php?ruta=home/login');
    } else {
        $_SESSION['flash_error'] = 'Token de seguridad inválido. Intenta nuevamente.';
        header('Location: index.php?ruta=home');
    }
    exit;
}

// Módulos disponibles con sus acciones permitidas
$modulos = [
    'home' => [
        'archivo'  => 'HomeController.php',
        'prefijo'  => 'home',
        'acciones' => ['index', 'login', 'logout'],
    ],
    'formaciones' => [
        'archivo'  => 'FormacionController.php',
        'prefijo'  => 'formaciones',
        'acciones' => ['index', 'crear', 'guardar', 'editar', 'actualizar', 'eliminar'],
    ],
    'usuarios' => [
        'archivo'  => 'UsuarioController.php',
        'prefijo'  => 'usuarios',
        'acciones' => ['index', 'crear', 'guardar', 'editar', 'actualizar', 'eliminar', 'importar', 'procesar_importacion'],
    ],
    'beneficios' => [
        'archivo'  => 'BeneficioController.php',
        'prefijo'  => 'beneficios',
        'acciones' => ['index', 'editar', 'actualizar', 'eliminar', 'importar', 'procesar_importacion'],
    ],
    'postulaciones' => [
        'archivo'  => 'PostulacionController.php',
        'prefijo'  => 'postulaciones',
        'acciones' => ['index', 'guardar', 'ver', 'aprobar', 'rechazar', 'eliminar'],
    ],
    'asignaciones' => [
        'archivo'  => 'AsignacionController.php',
        'prefijo'  => 'asignaciones',
        'acciones' => ['index', 'finalizar'],
    ],
    'reportes' => [
        'archivo'  => 'ReporteController.php',
        'prefijo'  => 'reportes',
        'acciones' => ['index', 'sin_beneficio', 'por_programa', 'historial'],
    ],
];

// Rutas públicas sin sesión: login, alta inicial y registro de postulaciones
if (empty($_SESSION['usuario']) && $modulo !== 'home') {
    $esPublica = ($modulo === 'postulaciones' && $accion === 'guardar');

    if (!$esPublica) {
        $sinUsuarios = usuario_all() === [];

        $esBootstrap = $sinUsuarios && (
            ($modulo === 'formaciones' && in_array($accion, ['crear', 'guardar'], true))
            || ($modulo === 'usuarios' && in_array($accion, ['crear', 'guardar', 'importar', 'procesar_importacion'], true))
        );

        if (!$esBootstrap) {
            header('Location: index.php?ruta=home/login');
            exit;
        }
    }
}

if ($modulo === 'inicio') {
    require_once __DIR__ . '/app/controllers/HomeController.php';
    home_panel();
    exit;
}

if (!isset($modulos[$modulo])) {
    http_response_code(404);
    $titulo = 'Página no encontrada';
    require __DIR__ . '/app/views/layouts/header.php';
    echo '<h1>404</h1><p>La ruta solicitada no existe.</p>';
    require __DIR__ . '/app/views/layouts/footer.php';
    exit;
}

$config = $modulos[$modulo];
require_once __DIR__ . '/app/controllers/' . $config['archivo'];

$funcion = $config['prefijo'] . '_' . $accion;

if (!in_array($accion, $config['acciones'], true) || !function_exists($funcion)) {
    http_response_code(404);
    $titulo = 'Página no encontrada';
    require __DIR__ . '/app/views/layouts/header.php';
    echo '<h1>404</h1><p>La acción solicitada no existe.</p>';
    require __DIR__ . '/app/views/layouts/footer.php';
    exit;
}


