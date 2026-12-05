<?php
// Listado de aprendices que no tienen una asignación activa.
$titulo = 'Aprendices sin beneficio activo';
require __DIR__ . '/../layouts/header.php';
?>
<div class="cabecera-seccion">
    <h1>Aprendices sin beneficio activo</h1>
    <a class="boton boton-secundario" href="index.php?ruta=reportes">Volver</a>
</div>

<!-- Informa si todos tienen beneficio o lista quienes no tienen uno activo. -->
<?php if (empty($aprendices)): ?>
    <p class="vacio">Todos los aprendices tienen un beneficio activo.</p>
<?php else: ?>
    <table class="tabla">
        <thead>
            <tr>
                <th>Documento</th>
                <th>Aprendiz</th>
                <th>Correo</th>
                <th>Estado académico</th>
                <th>Ficha</th>
                <th>Programa de formación</th>
            </tr>
        </thead>
        <tbody>
            <!-- Agrega una fila por aprendiz incluido en el reporte. -->
            <?php foreach ($aprendices as $aprendiz): ?>
                <tr>
                    <td><?= e($aprendiz['documento']) ?></td>
                    <td><?= e($aprendiz['nombres_aprendiz']) ?></td>
                    <td><?= e($aprendiz['correo_apre']) ?></td>
                    <td><?= e($aprendiz['estado_apre']) ?></td>
                    <td><?= e($aprendiz['ficha_forma']) ?></td>
                    <td><?= e($aprendiz['nom_forma']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
