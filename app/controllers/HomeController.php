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
    $beneficios = beneficio_para_postular();
    $valores = $_SESSION['postulacion_valores'] ?? ['documento' => '', 'id_benef' => ''];
    $errores = $_SESSION['postulacion_errores'] ?? [];
    unset($_SESSION['postulacion_valores'], $_SESSION['postulacion_errores']);

    require __DIR__ . '/../views/home.php';
}

function home_panel()
{
    require __DIR__ . '/../views/inicio/index.php';
}

function home_login()
{
    if (!empty($_SESSION['usuario'])) {
        header('Location: index.php?ruta=home');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $documento = trim($_POST['documento'] ?? '');
        $contrasena = (string) ($_POST['contrasena'] ?? '');

        $usuario = usuario_find($documento);

        if ($usuario === null || !password_verify($contrasena, $usuario['contrasena_hash'])) {
            $_SESSION['login_error'] = 'Documento o contraseña incorrectos.';
            header('Location: index.php?ruta=home/login');
            exit;
        }

        if ($usuario['nombre_rol'] !== 'Aprendiz') {
            $_SESSION['login_error'] = 'Solo el rol Aprendiz puede ingresar.';
            header('Location: index.php?ruta=home/login');
            exit;
        }

        $_SESSION['usuario'] = [
            'documento'        => $usuario['documento'],
            'nombres_aprendiz' => $usuario['nombres_aprendiz'],
            'nombre_rol'       => $usuario['nombre_rol'],
        ];

        header('Location: index.php?ruta=home');
        exit;
    }

    $error = $_SESSION['login_error'] ?? null;
    unset($_SESSION['login_error']);

    $usuarios = usuario_all();

    require __DIR__ . '/../views/auth/login.php';
}

function home_logout()
{
    $_SESSION = [];
    session_destroy();

    header('Location: index.php?ruta=home');
    exit;
}
