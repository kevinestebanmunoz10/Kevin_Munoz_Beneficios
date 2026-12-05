<?php
// Formulario compartido para registrar o editar los datos de un aprendiz.
$esEdicion = $modo === 'editar';
$titulo = $esEdicion ? 'Editar usuario' : 'Nuevo usuario';
require __DIR__ . '/../layouts/header.php';
?>
<h1><?= e($titulo) ?></h1>

<!-- Muestra los errores de validación recibidos desde el controlador. -->
<?php if (!empty($errores)): ?>
    <div class="aviso aviso-error">
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Envía los datos a la acción correspondiente al modo del formulario. -->
<form class="formulario" method="post" action="index.php?ruta=usuarios/<?= $esEdicion ? 'actualizar' : 'guardar' ?>">
    <?= csrf_campo() ?>
    <!-- Identificador personal usado como clave del aprendiz. -->
    <label>
        Documento
        <input type="text" name="documento" value="<?= e($valores['documento']) ?>" <?= $esEdicion ? 'readonly' : 'required' ?>>
    </label>
    <!-- Nombre completo que se mostrará en las pantallas del sistema. -->
    <label>
        Nombres y apellidos
        <input type="text" name="nombres_aprendiz" value="<?= e($valores['nombres_aprendiz']) ?>" required>
    </label>
    <!-- Correo de contacto del aprendiz. -->
    <label>
        Correo
        <input type="email" name="correo_apre" value="<?= e($valores['correo_apre']) ?>" required>
    </label>
    <!-- Teléfono de contacto opcional. -->
    <label>
        Teléfono
        <input type="text" name="tel_apre" value="<?= e($valores['tel_apre']) ?>">
    </label>
    <!-- El sistema asigna el único rol disponible: Aprendiz. -->
    <label>
        Rol
        <input type="text" value="Aprendiz" readonly>
    </label>
    <!-- Estado académico actual del aprendiz. -->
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
    <!-- Relaciona el aprendiz con una ficha de formación existente. -->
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
    <!-- En edición, una contraseña vacía conserva la contraseña actual. -->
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
