<?php
$esEdicion = $formacion !== null;
$titulo = $esEdicion ? 'Editar formación' : 'Nueva formación';
require __DIR__ . '/../layouts/header.php';
?>
<h1><?= e($titulo) ?></h1>

<?php if (!empty($errores)): ?>
    <div class="aviso aviso-error">
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="formulario" method="post" action="index.php?ruta=formaciones/<?= $esEdicion ? 'actualizar' : 'guardar' ?>">
    <?= csrf_campo() ?>
    <label>
        Número de ficha
        <input type="text" name="ficha_forma" value="<?= e($valores['ficha_forma']) ?>" <?= $esEdicion ? 'readonly' : 'required' ?>>
    </label>
    <label>
        Nombre de la formación
        <input type="text" name="nom_forma" value="<?= e($valores['nom_forma']) ?>" required>
    </label>
    <label>
        Nivel de formación
        <input type="text" name="nivel_forma" value="<?= e($valores['nivel_forma']) ?>" required>
    </label>
    <label>
        Jornada
        <input type="text" name="jornada" list="jornadas" value="<?= e($valores['jornada']) ?>" required>
        <datalist id="jornadas">
            <?php foreach ($jornadas as $jornada): ?>
                <option value="<?= e($jornada) ?>">
            <?php endforeach; ?>
        </datalist>
    </label>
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
