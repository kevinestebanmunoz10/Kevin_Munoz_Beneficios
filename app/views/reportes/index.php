<?php
// Resumen general y enlaces a los reportes detallados.
$titulo = 'Reportes';
require __DIR__ . '/../layouts/header.php';
?>
<div class="cabecera-seccion">
    <h1>Reportes del sistema</h1>
</div>

<!-- Enlaces a los reportes detallados disponibles. -->
<div class="tarjetas">
    <a class="tarjeta" href="index.php?ruta=reportes/sin_beneficio">
        <h2>Aprendices sin beneficio activo</h2>
        <p>Consulta los aprendices que no tienen una asignación activa en este momento.</p>
    </a>
    <a class="tarjeta" href="index.php?ruta=reportes/por_programa">
        <h2>Aprendices por programa</h2>
        <p>Revisa la cantidad de aprendices registrados en cada programa de formación.</p>
    </a>
    <a class="tarjeta" href="index.php?ruta=reportes/historial">
        <h2>Historial de beneficios</h2>
        <p>Consulta las postulaciones y asignaciones de los aprendices.</p>
    </a>
</div>

<!-- Indicadores agregados que resumen los datos del sistema. -->
<h2>Resumen general</h2>
<table class="tabla">
    <tbody>
        <tr>
            <th>Aprendices registrados</th>
            <td><?= e($resumen['aprendices']) ?></td>
        </tr>
        <tr>
            <th>Formaciones registradas</th>
            <td><?= e($resumen['formaciones']) ?></td>
        </tr>
        <tr>
            <th>Beneficios registrados</th>
            <td><?= e($resumen['beneficios']) ?></td>
        </tr>
        <tr>
            <th>Postulaciones registradas</th>
            <td><?= e($resumen['postulaciones']) ?></td>
        </tr>
        <tr>
            <th>Asignaciones activas</th>
            <td><?= e($resumen['asignaciones_activas']) ?></td>
        </tr>
        <tr>
            <th>Asignaciones finalizadas</th>
            <td><?= e($resumen['asignaciones_finalizadas']) ?></td>
        </tr>
    </tbody>
</table>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
