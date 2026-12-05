<?php
// Evita declarar dos veces la función auxiliar de escape.
if (!function_exists('e')) {
    // Define una función segura para insertar valores en HTML.
    function e($valor): string
    {
        // Convierte el valor a texto y escapa caracteres especiales.
        return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

// Usa un título predeterminado cuando la vista no proporciona uno.
$titulo = $titulo ?? 'Gestión de Beneficios';
?>
<!-- Indica al navegador que el documento usa HTML5. -->
<!DOCTYPE html>
<!-- Establece el idioma principal del contenido. -->
<html lang="es">
<!-- Inicia la sección de metadatos y recursos. -->
<head>
    <!-- Define la codificación de caracteres para admitir texto español. -->
    <meta charset="UTF-8">
    <!-- Adapta el ancho y la escala de la página a dispositivos móviles. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Muestra el título de la vista y el nombre del sistema en la pestaña. -->
    <title><?= e($titulo) ?> | Bienestar al Aprendiz</title>
    <!-- Carga la hoja de estilos común del sistema. -->
    <link rel="stylesheet" href="css/estilos.css?v=<?= filemtime(__DIR__ . '/../../../css/estilos.css') ?>">
<!-- Cierra la sección de metadatos. -->
</head>
<!-- Inicia el contenido visible de la página. -->
<body>
    <!-- Barra superior compartida por las vistas autenticadas y públicas. -->
    <header class="barra">
        <!-- Centra y distribuye el contenido de navegación. -->
        <div class="contenedor barra-contenido">
            <!-- Enlace de marca que vuelve a la página principal. -->
            <a class="marca" href="index.php">Bienestar al Aprendiz</a>
            <!-- Muestra el menú completo cuando hay un usuario autenticado. -->
            <?php if (!empty($_SESSION['usuario'])): ?>
                <!-- Agrupa los enlaces a los módulos del sistema. -->
                <nav class="menu">
                    <!-- Abre el panel principal. -->
                    <a href="index.php?ruta=inicio">Panel</a>
                    <!-- Abre la gestión de formaciones. -->
                    <a href="index.php?ruta=formaciones">Formaciones</a>
                    <!-- Abre la gestión de usuarios. -->
                    <a href="index.php?ruta=usuarios">Usuarios</a>
                    <!-- Abre la gestión de beneficios. -->
                    <a href="index.php?ruta=beneficios">Beneficios</a>
                    <!-- Abre la revisión de postulaciones. -->
                    <a href="index.php?ruta=postulaciones">Postulaciones</a>
                    <!-- Abre la consulta de asignaciones. -->
                    <a href="index.php?ruta=asignaciones">Asignaciones</a>
                    <!-- Abre los reportes del sistema. -->
                    <a href="index.php?ruta=reportes">Reportes</a>
                <!-- Cierra el menú de navegación. -->
                </nav>
                <!-- Muestra el nombre de la sesión y el enlace para salir. -->
                <div class="usuario">
                    <!-- Escapa el nombre del usuario antes de mostrarlo. -->
                    <span><?= e($_SESSION['usuario']['nombres_aprendiz']) ?></span>
                    <!-- Dirige a la acción que cierra la sesión. -->
                    <a href="index.php?ruta=home/logout">Salir</a>
                <!-- Cierra el bloque de información del usuario. -->
                </div>
            <!-- Presenta el acceso al inicio de sesión si no hay sesión activa. -->
            <?php else: ?>
                <!-- Agrupa el enlace de acceso para usuarios no autenticados. -->
                <div class="usuario">
                    <!-- Abre el formulario de inicio de sesión. -->
                    <a class="boton boton-claro" href="index.php?ruta=home/login">Iniciar sesión</a>
                <!-- Cierra el bloque de acceso público. -->
                </div>
            <!-- Termina la condición de sesión iniciada. -->
            <?php endif; ?>
        <!-- Cierra el contenedor de la barra superior. -->
        </div>
    <!-- Cierra la barra de navegación. -->
    </header>
    <!-- Abre el contenedor principal donde las vistas muestran su contenido. -->
    <main class="contenedor contenido">
        <!-- Muestra el mensaje de éxito temporal, si existe. -->
        <?php if (!empty($_SESSION['flash_ok'])): ?>
            <!-- Escapa y presenta el mensaje de éxito. -->
            <div class="aviso aviso-ok"><?= e($_SESSION['flash_ok']) ?></div>
            <!-- Elimina el mensaje para que solo aparezca una vez. -->
            <?php unset($_SESSION['flash_ok']); ?>
        <!-- Termina la condición del mensaje de éxito. -->
        <?php endif; ?>

        <!-- Muestra el mensaje de error temporal, si existe. -->
        <?php if (!empty($_SESSION['flash_error'])): ?>
            <!-- Escapa y presenta el mensaje de error. -->
            <div class="aviso aviso-error"><?= e($_SESSION['flash_error']) ?></div>
            <!-- Elimina el mensaje para que solo aparezca una vez. -->
            <?php unset($_SESSION['flash_error']); ?>
        <!-- Termina la condición del mensaje de error. -->
        <?php endif; ?>
