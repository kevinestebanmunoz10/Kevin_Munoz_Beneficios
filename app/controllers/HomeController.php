<?php
// Controlador de inicio de sesión

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';

function home_index()
{
    if (!empty($_SESSION['usuario'])) {
        header('Location: index.php');
        exit;
    }

    $error = $_SESSION['login_error'] ?? null;
    unset($_SESSION['login_error']);

    $usuarios = usuario_all();

    require __DIR__ . '/../views/home.php';
}

function home_login()
{
    $documento = trim($_POST['documento'] ?? '');
    $contrasena = (string) ($_POST['contrasena'] ?? '');

    $usuario = usuario_find($documento);

    if ($usuario === null || !password_verify($contrasena, $usuario['contrasena_hash'])) {
        $_SESSION['login_error'] = 'Documento o contraseña incorrectos.';
        header('Location: index.php?ruta=home');
        exit;
    }

    if ($usuario['nombre_rol'] !== 'Aprendiz') {
        $_SESSION['login_error'] = 'Solo el rol Aprendiz puede ingresar.';
        header('Location: index.php?ruta=home');
        exit;
    }

    $_SESSION['usuario'] = [
        'documento'        => $usuario['documento'],
        'nombres_aprendiz' => $usuario['nombres_aprendiz'],
        'nombre_rol'       => $usuario['nombre_rol'],
    ];

    header('Location: index.php');
    exit;
}

function home_logout()
{
    $_SESSION = [];
    session_destroy();

    header('Location: index.php?ruta=home');
    exit;
}
