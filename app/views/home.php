<?php
// Página principal pública
$titulo = 'Inicio';
require __DIR__ . '/layouts/header.php';
?>
<section class="hero">
    <p class="hero-etiqueta">SENA · Bienestar al Aprendiz</p>
    <h1>Gestiona tus beneficios de bienestar en un solo lugar</h1>
    <p>Consulta los beneficios disponibles, postúlate, adjunta tus documentos y haz seguimiento a tus asignaciones como aprendiz.</p>
    <div class="hero-acciones">
        <!-- Ofrece el panel a usuarios autenticados y el acceso al resto. -->
        <?php if (!empty($_SESSION['usuario'])): ?>
            <a class="boton" href="index.php?ruta=inicio">Ir al panel</a>
        <?php else: ?>
            <a class="boton" href="index.php?ruta=home/login">Iniciar sesión</a>
        <?php endif; ?>
        <a class="boton boton-secundario" href="#beneficios">Conocer beneficios</a>
    </div>
</section>

<!-- Área del formulario para enviar una nueva postulación. -->
<section class="seccion" id="postulacion">
    <h2>Nueva postulación</h2>
    <!-- Muestra los errores de validación devueltos por el controlador. -->
    <?php if (!empty($errores)): ?>
        <div class="aviso aviso-error">
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <!-- Inserta el formulario reutilizable de postulaciones. -->
    <?php require __DIR__ . '/postulaciones/_formulario.php'; ?>
</section>

<!-- Resume las acciones disponibles para el aprendiz. -->
<section class="seccion" id="beneficios">
    <h2>¿Qué puedes hacer?</h2>
    <div class="tarjetas">
        <article class="tarjeta">
            <h2>Consultar beneficios</h2>
            <p>Revisa la oferta disponible, los cupos y las condiciones de cada beneficio.</p>
        </article>
        <article class="tarjeta">
            <h2>Postularte</h2>
            <p>Registra tu postulación y adjunta el documento PDF requerido.</p>
        </article>
        <article class="tarjeta">
            <h2>Seguir tus asignaciones</h2>
            <p>Consulta tus beneficios activos, finalizados y tu historial.</p>
        </article>
    </div>
</section>
<?php require __DIR__ . '/layouts/footer.php'; ?>
