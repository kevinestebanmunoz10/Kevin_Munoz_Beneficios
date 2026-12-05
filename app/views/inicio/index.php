<?php
// Panel principal con accesos a los módulos disponibles.
$titulo = 'Panel';
require __DIR__ . '/../layouts/header.php';
?>
<h1>Panel del aprendiz</h1>
<p class="subtitulo">Bienestar al Aprendiz · Administración de formaciones, usuarios, beneficios y asignaciones.</p>

<!-- Accesos directos a los módulos de gestión y consulta. -->
<div class="tarjetas">
    <a class="tarjeta" href="index.php?ruta=formaciones">
        <h2>Formaciones</h2>
        <p>Registra fichas, niveles, jornadas y ambientes.</p>
    </a>
    <a class="tarjeta" href="index.php?ruta=usuarios">
        <h2>Usuarios</h2>
        <p>Administra aprendices y carga masiva por CSV.</p>
    </a>
    <a class="tarjeta" href="index.php?ruta=beneficios">
        <h2>Beneficios</h2>
        <p>Consulta cupos y carga beneficios por CSV.</p>
    </a>
    <a class="tarjeta" href="index.php?ruta=postulaciones">
        <h2>Postulaciones</h2>
        <p>Revisa solicitudes, aprueba o rechaza con soporte PDF.</p>
    </a>
    <a class="tarjeta" href="index.php?ruta=asignaciones">
        <h2>Asignaciones</h2>
        <p>Controla los beneficios activos y su finalización.</p>
    </a>
    <a class="tarjeta" href="index.php?ruta=reportes">
        <h2>Reportes</h2>
        <p>Consulta aprendices sin beneficio activo, por programa e historial de beneficios.</p>
    </a>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
