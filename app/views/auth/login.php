<?php
// Página de inicio de sesión
$titulo = 'Ingresar';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?> | Bienestar al Aprendiz</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="login-fondo">
    <main class="login-caja">
        <a class="volver" href="index.php?ruta=home">← Volver al inicio</a>
        <h1>Bienestar al Aprendiz</h1>
        <p class="subtitulo">Ingreso de aprendices</p>

        <!-- Presenta el mensaje del intento de acceso anterior, si existe. -->
        <?php if (!empty($error)): ?>
            <div class="aviso aviso-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <!-- Envía las credenciales al controlador de inicio de sesión. -->
        <form class="formulario login-form" method="post" action="index.php?ruta=home/login">
            <?= csrf_campo() ?>
            <label>
                Documento
                <input type="text" name="documento" autofocus required>
            </label>
            <label>
                Contraseña
                <input type="password" name="contrasena" required>
            </label>
            <button class="boton" type="submit">Ingresar</button>
        </form>

        <!-- Explica cómo crear el primer registro cuando la base está vacía. -->
        <?php if (empty($usuarios)): ?>
            <div class="aviso aviso-info">
                <p>No hay usuarios registrados. Para ingresar, crea primero una formación y luego el usuario aprendiz.</p>
                <a class="boton boton-secundario" href="index.php?ruta=formaciones/crear">Crear primera formación</a>
                <a class="boton boton-secundario" href="index.php?ruta=usuarios/crear">Crear primer usuario</a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
