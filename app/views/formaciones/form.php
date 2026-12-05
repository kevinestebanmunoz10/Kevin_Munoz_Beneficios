<?php
// Formulario compartido para crear o modificar una formación.
$esEdicion = $formacion !== null;
$titulo = $esEdicion ? 'Editar formación' : 'Nueva formación';
require __DIR__ . '/../layouts/header.php';
?>
<h1><?= e($titulo) ?></h1>

<!-- Muestra los errores detectados al validar el formulario. -->
<?php if (!empty($errores)): ?>
    <div class="aviso aviso-error">
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Usa la acción de actualización o creación según el modo del formulario. -->
<form class="formulario" method="post" action="index.php?ruta=formaciones/<?= $esEdicion ? 'actualizar' : 'guardar' ?>">
    <?= csrf_campo() ?>
    <!-- Identifica la ficha de formación; no se cambia al editarla. -->
    <label>
        Número de ficha
        <input type="text" name="ficha_forma" value="<?= e($valores['ficha_forma']) ?>" <?= $esEdicion ? 'readonly' : 'required' ?>>
    </label>
    <!-- Recibe el nombre visible del programa de formación. -->
    <label>
        Nombre de la formación
        <input type="text" name="nom_forma" value="<?= e($valores['nom_forma']) ?>" required>
    </label>
    <!-- Guarda el nivel académico asociado al programa. -->
    <label>
        Nivel de formación
        <input type="text" name="nivel_forma" value="<?= e($valores['nivel_forma']) ?>" required>
    </label>
    <!-- Permite seleccionar o escribir la jornada del programa. -->
    <label>
        Jornada
        <input type="text" name="jornada" list="jornadas" value="<?= e($valores['jornada']) ?>" required>
        <datalist id="jornadas">
            <?php foreach ($jornadas as $jornada): ?>
                <option value="<?= e($jornada) ?>">
            <?php endforeach; ?>
        </datalist>
    </label>
    <!-- Permite seleccionar o escribir el ambiente de formación. -->
    <label>
        Ambiente
        <input type="text" name="ambiente" list="ambientes" value="<?= e($valores['ambiente']) ?>" required>
        <datalist id="ambientes">
            <?php foreach ($ambientes as $ambiente): ?>
                <option value="<?= e($ambiente) ?>">
            <?php endforeach; ?>
        </datalist>
    </label>
    <div class="acciones-formulario">
        <button class="boton" type="submit">Guardar</button>
        <a class="boton boton-secundario" href="index.php?ruta=formaciones">Cancelar</a>
    </div>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
