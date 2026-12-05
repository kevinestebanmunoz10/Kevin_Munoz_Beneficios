<?php
// Encabezado y menú principal
if (!function_exists('e')) {
    function e($valor): string
    {
        return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$titulo = $titulo ?? 'Gestión de Beneficios';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> | Bienestar al Aprendiz</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="barra">
        <div class="contenedor barra-contenido">
            <a class="marca" href="index.php">Bienestar al Aprendiz</a>
            <?php if (!empty($_SESSION['usuario'])): ?>
                <nav class="menu">
                    <a href="index.php?ruta=inicio">Panel</a>
                    <a href="index.php?ruta=formaciones">Formaciones</a>
                    <a href="index.php?ruta=usuarios">Usuarios</a>
                    <a href="index.php?ruta=beneficios">Beneficios</a>
                    <a href="index.php?ruta=postulaciones">Postulaciones</a>
                    <a href="index.php?ruta=asignaciones">Asignaciones</a>
                    <a href="index.php?ruta=reportes">Reportes</a>
                </nav>
                <div class="usuario">
                    <span><?= e($_SESSION['usuario']['nombres_aprendiz']) ?></span>
                    <a href="index.php?ruta=home/logout">Salir</a>
                </div>
            <?php else: ?>
                <div class="usuario">
                    <a class="boton boton-claro" href="index.php?ruta=home/login">Iniciar sesión</a>
                </div>
            <?php endif; ?>
        </div>
    </header>
    <main class="contenedor contenido">
        <?php if (!empty($_SESSION['flash_ok'])): ?>
            <div class="aviso aviso-ok"><?= e($_SESSION['flash_ok']) ?></div>
            <?php unset($_SESSION['flash_ok']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="aviso aviso-error"><?= e($_SESSION['flash_error']) ?></div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>
