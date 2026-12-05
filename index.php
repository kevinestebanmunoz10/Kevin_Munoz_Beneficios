<?php
// Punto de entrada y enrutador del sistema

session_start();

// Carga la configuración, la protección CSRF y las funciones de usuarios.
require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/config/security.php';
require_once __DIR__ . '/app/models/Usuario.php';

// Obtiene la ruta solicitada y usa el inicio como ruta predeterminada.
$ruta = trim($_GET['ruta'] ?? '');

if ($ruta === '') {
    $ruta = 'home';
}

// Separa la ruta en el nombre del módulo y la acción que se ejecutará.
$partes = explode('/', $ruta);
$modulo = $partes[0] !== '' ? $partes[0] : 'home';
$accion = $partes[1] ?? 'index';

// Rechaza formularios POST sin un token CSRF válido.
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

// Relaciona cada módulo con su controlador, prefijo de funciones y acciones válidas.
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
        'acciones' => ['index', 'crear', 'guardar', 'editar', 'actualizar', 'eliminar', 'importar', 'procesar_importacion'],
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

// Permite ciertas rutas públicas y exige sesión para acceder a las demás.
if (empty($_SESSION['usuario']) && $modulo !== 'home') {
    // El registro de postulaciones permanece abierto desde el formulario público.
    $esPublica = ($modulo === 'postulaciones' && $accion === 'guardar');

    if (!$esPublica) {
        // Durante la instalación se permite crear la primera formación y el primer usuario.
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

// Mantiene la ruta alternativa del panel y termina su despacho aquí.
if ($modulo === 'inicio') {
    require_once __DIR__ . '/app/controllers/HomeController.php';
    home_panel();
    exit;
}

// Muestra una página 404 cuando el módulo no está registrado.
if (!isset($modulos[$modulo])) {
    http_response_code(404);
    $titulo = 'Página no encontrada';
    require __DIR__ . '/app/views/layouts/header.php';
    echo '<h1>404</h1><p>La ruta solicitada no existe.</p>';
    require __DIR__ . '/app/views/layouts/footer.php';
    exit;
}

// Carga el controlador correspondiente y construye el nombre de la función destino.
$config = $modulos[$modulo];
require_once __DIR__ . '/app/controllers/' . $config['archivo'];

$funcion = $config['prefijo'] . '_' . $accion;

// Comprueba que la acción esté autorizada y exista antes de ejecutarla.
if (!in_array($accion, $config['acciones'], true) || !function_exists($funcion)) {
    http_response_code(404);
    $titulo = 'Página no encontrada';
    require __DIR__ . '/app/views/layouts/header.php';
    echo '<h1>404</h1><p>La acción solicitada no existe.</p>';
    require __DIR__ . '/app/views/layouts/footer.php';
    exit;
}

$funcion();

