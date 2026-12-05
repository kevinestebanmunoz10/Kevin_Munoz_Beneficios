<?php
$esEdicion = $modo === 'editar';
$titulo = $esEdicion ? 'Editar usuario' : 'Nuevo usuario';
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

<form class="formulario" method="post" action="index.php?ruta=usuarios/<?= $esEdicion ? 'actualizar' : 'guardar' ?>">
    <?= csrf_campo() ?>
    <label>
        Documento
        <input type="text" name="documento" value="<?= e($valores['documento']) ?>" <?= $esEdicion ? 'readonly' : 'required' ?>>
    </label>
    <label>
        Nombres y apellidos
        <input type="text" name="nombres_aprendiz" value="<?= e($valores['nombres_aprendiz']) ?>" required>
    </label>
    <label>
        Correo
        <input type="email" name="correo_apre" value="<?= e($valores['correo_apre']) ?>" required>
    </label>
    <label>
        Teléfono
        <input type="text" name="tel_apre" value="<?= e($valores['tel_apre']) ?>">
    </label>
    <label>
        Rol
        <input type="text" value="Aprendiz" readonly>
    </label>
    <label>
        Estado académico
        <select name="estado_apre" required>
            <?php foreach ($estados as $estado): ?>
                <option value="<?= e($estado) ?>" <?= $valores['estado_apre'] === $estado ? 'selected' : '' ?>>
                    <?= e($estado) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Ficha de formación
        <select name="ficha" required>
            <option value="">Seleccione una ficha</option>
            <?php foreach ($formaciones as $formacion): ?>
                <option value="<?= e($formacion['ficha_forma']) ?>" <?= (string) $valores['ficha'] === (string) $formacion['ficha_forma'] ? 'selected' : '' ?>>
                    <?= e($formacion['ficha_forma']) ?> - <?= e($formacion['nom_forma']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Contraseña <?= $esEdicion ? '(dejar vacío para conservar)' : '' ?>
        <input type="password" name="contrasena" <?= $esEdicion ? '' : 'required' ?>>
    </label>
    <div class="acciones-formulario">
        <button class="boton" type="submit">Guardar</button>
        <a class="boton boton-secundario" href="index.php?ruta=usuarios">Cancelar</a>
    </div>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
