<form class="formulario" method="post" action="index.php?ruta=postulaciones/guardar" enctype="multipart/form-data">
    <?= csrf_campo() ?>
    <label>
        Documento del aprendiz
        <input type="text" name="documento" value="<?= e($valores['documento'] ?? '') ?>" placeholder="Ingresa tu número de documento" required>
    </label>
    <label>
        Beneficio
        <select name="id_benef" required>
            <option value="">Seleccione un beneficio</option>
            <?php foreach ($beneficios as $beneficio): ?>
                <?php $finalizado = $beneficio['nombre_estado'] === 'Finalizado'; ?>
                <option value="<?= e($beneficio['id_benef']) ?>" <?= (string) ($valores['id_benef'] ?? '') === (string) $beneficio['id_benef'] ? 'selected' : '' ?>>
                    <?php if ($finalizado): ?>
                        <?= e($beneficio['nombre_tipo']) ?> · finalizado <?= e($beneficio['fecha_fin'] ?? 'sin fecha') ?>
                    <?php else: ?>
                        <?= e($beneficio['nombre_tipo']) ?> (<?= e($beneficio['cupos_disponibles']) ?> cupos) · vence <?= e($beneficio['fecha_fin'] ?? 'sin fecha') ?>
                    <?php endif; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Soporte PDF
        <input type="file" name="soporte" accept="application/pdf,.pdf" required>
    </label>
    <div class="acciones-formulario">
        <button class="boton" type="submit">Registrar postulación</button>
        <a class="boton boton-secundario" href="index.php?ruta=home">Cancelar</a>
    </div>
</form>
