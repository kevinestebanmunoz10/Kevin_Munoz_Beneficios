<?php
// Tabla de asignaciones con opción de finalizar las que siguen activas.
$titulo = 'Asignaciones';
require __DIR__ . '/../layouts/header.php';
?>
<!-- Identifica el módulo de asignaciones. -->
<div class="cabecera-seccion">
    <h1>Asignaciones</h1>
</div>

<!-- Muestra un aviso o la tabla con asignaciones encontradas. -->
<?php if (empty($asignaciones)): ?>
    <p class="vacio">No hay asignaciones registradas.</p>
<?php else: ?>
    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Aprendiz</th>
                <th>Beneficio</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <!-- Presenta cada asignación y sus acciones permitidas. -->
            <?php foreach ($asignaciones as $asignacion): ?>
                <tr>
                    <td><?= e($asignacion['id_asignacion']) ?></td>
                    <td><?= e($asignacion['nombres_aprendiz']) ?><br><small><?= e($asignacion['documento']) ?></small></td>
                    <td><?= e($asignacion['nombre_tipo']) ?></td>
                    <td><?= e($asignacion['fecha_inicio']) ?></td>
                    <td><?= $asignacion['fecha_fin'] ? e($asignacion['fecha_fin']) : '—' ?></td>
                    <td><span class="etiqueta"><?= e($asignacion['estado_asignacion']) ?></span></td>
                    <td class="acciones">
                        <?php if ($asignacion['estado_asignacion'] === 'Activa'): ?>
                            <form method="post" action="index.php?ruta=asignaciones/finalizar">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id_asignacion" value="<?= e($asignacion['id_asignacion']) ?>">
                                <button class="boton boton-pequeno boton-peligro" type="submit">Finalizar</button>
                            </form>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
