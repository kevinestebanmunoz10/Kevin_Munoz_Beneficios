<?php
// Historial de postulaciones y asignaciones, con filtro opcional por documento.
$titulo = 'Historial de beneficios';
require __DIR__ . '/../layouts/header.php';
?>
<div class="cabecera-seccion">
    <h1>Historial de beneficios de aprendices</h1>
    <a class="boton boton-secundario" href="index.php?ruta=reportes">Volver</a>
</div>

<!-- Permite filtrar el historial por documento de aprendiz. -->
<form class="formulario" method="get" action="index.php">
    <input type="hidden" name="ruta" value="reportes/historial">
    <label>
        Filtrar por documento del aprendiz
        <input type="text" name="documento" value="<?= e($documento) ?>" placeholder="Todos los aprendices">
    </label>
    <div class="acciones-formulario">
        <button class="boton" type="submit">Filtrar</button>
        <a class="boton boton-secundario" href="index.php?ruta=reportes/historial">Limpiar</a>
    </div>
</form>

<!-- Muestra el resultado vacío o la tabla con los registros encontrados. -->
<?php if (empty($historial)): ?>
    <p class="vacio">No hay postulaciones registradas para el filtro seleccionado.</p>
<?php else: ?>
    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Aprendiz</th>
                <th>Beneficio</th>
                <th>Postulación</th>
                <th>Estado postulación</th>
                <th>Asignación</th>
                <th>Estado asignación</th>
            </tr>
        </thead>
        <tbody>
            <!-- Recorre cada registro del historial para construir la tabla. -->
            <?php foreach ($historial as $registro): ?>
                <tr>
                    <td><?= e($registro['id_postulacion']) ?></td>
                    <td><?= e($registro['nombres_aprendiz']) ?><br><small><?= e($registro['documento']) ?></small></td>
                    <td><?= e($registro['nombre_tipo']) ?></td>
                    <td><?= e($registro['fecha_postulacion']) ?></td>
                    <td><?= e($registro['estado_solicitud']) ?></td>
                    <td>
                        <?php if (!empty($registro['id_asignacion'])): ?>
                            #<?= e($registro['id_asignacion']) ?>
                            (<?= e($registro['fecha_inicio']) ?><?= $registro['fecha_fin'] ? ' a ' . e($registro['fecha_fin']) : '' ?>)
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td><?= e($registro['estado_asignacion'] ?? '—') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
