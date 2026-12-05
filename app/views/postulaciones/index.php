<?php
// Listado de postulaciones con acciones de revisión y seguimiento.
$titulo = 'Postulaciones';
require __DIR__ . '/../layouts/header.php';
?>
<div class="cabecera-seccion">
    <h1>Postulaciones</h1>
</div>

<!-- Indica cuántas postulaciones requieren revisión. -->
<p class="subtitulo">Pendientes por revisar: <?= count($pendientes) ?></p>

<!-- Muestra un aviso vacío o la tabla de postulaciones registradas. -->
<?php if (empty($postulaciones)): ?>
    <p class="vacio">No hay postulaciones registradas.</p>
<?php else: ?>
    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Aprendiz</th>
                <th>Beneficio</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Soporte</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <!-- Genera una fila por cada postulación consultada. -->
            <?php foreach ($postulaciones as $postulacion): ?>
                <tr>
                    <td><?= e($postulacion['id_postulacion']) ?></td>
                    <td><?= e($postulacion['nombres_aprendiz']) ?><br><small><?= e($postulacion['documento']) ?></small></td>
                    <td><?= e($postulacion['nombre_tipo']) ?></td>
                    <td><?= e($postulacion['fecha_postulacion']) ?></td>
                    <td><span class="etiqueta"><?= e($postulacion['estado_solicitud']) ?></span></td>
                    <td><?= $postulacion['nombre_archivo'] ? e($postulacion['nombre_archivo']) : '—' ?></td>
                    <td class="acciones">
                        <a class="boton boton-pequeno" href="index.php?ruta=postulaciones/ver&id=<?= urlencode($postulacion['id_postulacion']) ?>">Ver</a>
                        <?php if ($postulacion['estado_solicitud'] === 'Pendiente'): ?>
                            <form method="post" action="index.php?ruta=postulaciones/aprobar">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id_postulacion" value="<?= e($postulacion['id_postulacion']) ?>">
                                <button class="boton boton-pequeno boton-exito" type="submit">Aprobar</button>
                            </form>
                            <form method="post" action="index.php?ruta=postulaciones/rechazar">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id_postulacion" value="<?= e($postulacion['id_postulacion']) ?>">
                                <button class="boton boton-pequeno boton-peligro" type="submit">Rechazar</button>
                            </form>
                        <?php endif; ?>
                        <?php if (empty($postulacion['id_asignacion'])): ?>
                            <form method="post" action="index.php?ruta=postulaciones/eliminar">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id_postulacion" value="<?= e($postulacion['id_postulacion']) ?>">
                                <button class="boton boton-pequeno boton-peligro" type="submit">Eliminar</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
