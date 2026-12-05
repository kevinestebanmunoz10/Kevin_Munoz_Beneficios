<?php
// Controlador de inicio de sesión

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Beneficio.php';

function home_index()
{
    // Prepara los beneficios y los mensajes devueltos tras registrar una postulación.
    $beneficios = beneficio_para_postular();
    // Recupera los datos anteriores para conservar el formulario si hubo errores.
    $valores = $_SESSION['postulacion_valores'] ?? ['documento' => '', 'id_benef' => ''];
    $errores = $_SESSION['postulacion_errores'] ?? [];
    // Consume los datos temporales para que no reaparezcan en otras solicitudes.
    unset($_SESSION['postulacion_valores'], $_SESSION['postulacion_errores']);

    require __DIR__ . '/../views/home.php';
}

function home_panel()
{
    // Muestra el panel principal de navegación del sistema.
    require __DIR__ . '/../views/inicio/index.php';
}

function home_login()
{
    // Comprueba las credenciales y crea la sesión autenticada del aprendiz.
    // Si ya hay sesión, evita mostrar nuevamente el formulario de ingreso.
    if (!empty($_SESSION['usuario'])) {
        header('Location: index.php?ruta=home');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Normaliza los campos recibidos antes de consultar al usuario.
        $documento = trim($_POST['documento'] ?? '');
        $contrasena = (string) ($_POST['contrasena'] ?? '');

        $usuario = usuario_find($documento);

        // Verifica primero que el usuario exista y luego compara la contraseña.
        if ($usuario === null || !password_verify($contrasena, $usuario['contrasena_hash'])) {
            $_SESSION['login_error'] = 'Documento o contraseña incorrectos.';
            header('Location: index.php?ruta=home/login');
            exit;
        }

        // Aplica la regla del sistema que permite ingresar solo al rol Aprendiz.
        if ($usuario['nombre_rol'] !== 'Aprendiz') {
            $_SESSION['login_error'] = 'Solo el rol Aprendiz puede ingresar.';
            header('Location: index.php?ruta=home/login');
            exit;
        }

        // Guarda en sesión la identidad y el rol del usuario autenticado.
        $_SESSION['usuario'] = [
            'documento'        => $usuario['documento'],
            'nombres_aprendiz' => $usuario['nombres_aprendiz'],
            'nombre_rol'       => $usuario['nombre_rol'],
        ];

        header('Location: index.php?ruta=home');
        exit;
    }

    // Obtiene y elimina el mensaje de error del último intento de acceso.
    $error = $_SESSION['login_error'] ?? null;
    unset($_SESSION['login_error']);

    $usuarios = usuario_all();

    require __DIR__ . '/../views/auth/login.php';
}

function home_logout()
{
    // Limpia la sesión actual y devuelve al usuario a la página de inicio.
    $_SESSION = [];
    session_destroy();

    header('Location: index.php?ruta=home');
    exit;
}
