<?php
// Formulario para editar los datos de un beneficio existente.
$titulo = 'Editar beneficio';
require __DIR__ . '/../layouts/header.php';
?>
<h1>Editar beneficio</h1>

<!-- Lista los errores de validación para que puedan corregirse. -->
<?php if (!empty($errores)): ?>
    <div class="aviso aviso-error">
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Envía al controlador los campos editables del beneficio. -->
<form class="formulario" method="post" action="index.php?ruta=beneficios/actualizar">
    <?= csrf_campo() ?>
    <input type="hidden" name="id_benef" value="<?= e($id) ?>">
    <!-- Permite elegir un tipo existente para el beneficio. -->
    <label>
        Tipo de beneficio
        <select name="tipo_beneficio" required>
            <option value="">Seleccione un tipo</option>
            <?php foreach ($tipos as $tipo): ?>
                <option value="<?= e($tipo['nombre_tipo']) ?>" <?= $valores['tipo_beneficio'] === $tipo['nombre_tipo'] ? 'selected' : '' ?>>
                    <?= e($tipo['nombre_tipo']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <!-- Permite seleccionar el estado actual del beneficio. -->
    <label>
        Estado
        <select name="estado_beneficio" required>
            <?php foreach ($estados as $estado): ?>
                <option value="<?= e($estado['nombre_estado']) ?>" <?= $valores['estado_beneficio'] === $estado['nombre_estado'] ? 'selected' : '' ?>>
                    <?= e($estado['nombre_estado']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <!-- Define los cupos totales publicados para este beneficio. -->
    <label>
        Cupos
        <input type="number" name="cupos_benef" min="0" value="<?= e($valores['cupos_benef']) ?>" required>
    </label>
    <!-- Registra el valor monetario opcional del beneficio. -->
    <label>
        Valor
        <input type="number" name="valor_bene" step="0.01" min="0" value="<?= e($valores['valor_bene']) ?>">
    </label>
    <!-- Describe condiciones adicionales para acceder al beneficio. -->
    <label>
        Condiciones
        <textarea name="condiciones" rows="4"><?= e($valores['condiciones']) ?></textarea>
    </label>
    <!-- Determina la fecha de finalización del beneficio. -->
    <label>
        Fecha de fin
        <input type="date" name="fecha_fin" value="<?= e($valores['fecha_fin'] ?? '') ?>" required>
    </label>
    <div class="acciones-formulario">
        <button class="boton" type="submit">Guardar</button>
        <a class="boton boton-secundario" href="index.php?ruta=beneficios">Cancelar</a>
    </div>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
