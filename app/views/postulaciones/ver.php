<?php
// Detalle de una postulación, su soporte y la asignación relacionada.
$titulo = 'Detalle de postulación';
require __DIR__ . '/../layouts/header.php';
?>
<div class="cabecera-seccion">
    <h1>Postulación #<?= e($postulacion['id_postulacion']) ?></h1>
    <a class="boton boton-secundario" href="index.php?ruta=postulaciones">Volver</a>
</div>

<!-- Presenta los datos principales y el estado de la solicitud. -->
<dl class="detalle">
    <dt>Aprendiz</dt>
    <dd><?= e($postulacion['nombres_aprendiz']) ?> (<?= e($postulacion['documento']) ?>)</dd>

    <dt>Beneficio</dt>
    <dd><?= e($postulacion['nombre_tipo']) ?></dd>

    <dt>Estado</dt>
    <dd><span class="etiqueta"><?= e($postulacion['estado_solicitud']) ?></span></dd>

    <dt>Fecha de postulación</dt>
    <dd><?= e($postulacion['fecha_postulacion']) ?></dd>

    <dt>Fecha de revisión</dt>
    <dd><?= $postulacion['fecha_revision'] ? e($postulacion['fecha_revision']) : '—' ?></dd>

    <dt>Revisor</dt>
    <dd><?= $postulacion['nombre_revisor'] ? e($postulacion['nombre_revisor']) : '—' ?></dd>

    <dt>Soporte</dt>
    <dd>
        <?php if (!empty($postulacion['ruta_archivo'])): ?>
            <a href="<?= e($postulacion['ruta_archivo']) ?>" target="_blank" rel="noopener"><?= e($postulacion['nombre_archivo']) ?></a>
        <?php else: ?>
            —
        <?php endif; ?>
    </dd>

    <dt>Asignación</dt>
    <dd>
        <?php if (!empty($postulacion['id_asignacion'])): ?>
            #<?= e($postulacion['id_asignacion']) ?> · <?= e($postulacion['estado_asignacion']) ?>
            (<?= e($postulacion['fecha_inicio']) ?><?= $postulacion['fecha_fin'] ? ' a ' . e($postulacion['fecha_fin']) : '' ?>)
        <?php else: ?>
            Sin asignación
        <?php endif; ?>
    </dd>
</dl>

<!-- Solo ofrece acciones de revisión mientras la solicitud está pendiente. -->
<?php if ($postulacion['estado_solicitud'] === 'Pendiente'): ?>
    <div class="acciones-formulario">
        <form method="post" action="index.php?ruta=postulaciones/aprobar">
            <?= csrf_campo() ?>
            <input type="hidden" name="id_postulacion" value="<?= e($postulacion['id_postulacion']) ?>">
            <button class="boton boton-exito" type="submit">Aprobar</button>
        </form>
        <form method="post" action="index.php?ruta=postulaciones/rechazar">
            <?= csrf_campo() ?>
            <input type="hidden" name="id_postulacion" value="<?= e($postulacion['id_postulacion']) ?>">
            <button class="boton boton-peligro" type="submit">Rechazar</button>
        </form>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
