<?php
// Tabla de aprendices registrados y resumen de la última importación.
$titulo = 'Usuarios';
require __DIR__ . '/../layouts/header.php';

if (!empty($_SESSION['import_resumen'])) {
    // Recupera y elimina de sesión el último resumen de importación.
    $resumen = $_SESSION['import_resumen'];
    unset($_SESSION['import_resumen']);
}
?>
<!-- Título del módulo y acciones de alta e importación. -->
<div class="cabecera-seccion">
    <h1>Usuarios</h1>
    <div class="acciones">
        <a class="boton" href="index.php?ruta=usuarios/crear">Nuevo usuario</a>
        <a class="boton boton-secundario" href="index.php?ruta=usuarios/importar">Importar CSV</a>
    </div>
</div>

<!-- Resume los registros creados y los errores de la carga masiva. -->
<?php if (!empty($resumen)): ?>
    <div class="aviso aviso-info">
        <p>Registros creados: <?= (int) $resumen['creados'] ?></p>
        <?php if (!empty($resumen['errores'])): ?>
            <ul>
                <?php foreach ($resumen['errores'] as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Muestra el aviso vacío o la tabla de aprendices disponibles. -->
<?php if (empty($usuarios)): ?>
    <p class="vacio">No hay usuarios registrados.</p>
<?php else: ?>
    <table class="tabla">
        <thead>
            <tr>
                <th>Documento</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Ficha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <!-- Construye una fila con los datos y acciones de cada aprendiz. -->
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= e($usuario['documento']) ?></td>
                    <td><?= e($usuario['nombres_aprendiz']) ?></td>
                    <td><?= e($usuario['correo_apre']) ?></td>
                    <td><?= e($usuario['tel_apre']) ?></td>
                    <td><?= e($usuario['nombre_rol']) ?></td>
                    <td><?= e($usuario['estado_apre']) ?></td>
                    <td><?= e($usuario['ficha_forma']) ?> - <?= e($usuario['nom_forma']) ?></td>
                    <td class="acciones">
                        <a class="boton boton-pequeno" href="index.php?ruta=usuarios/editar&documento=<?= urlencode($usuario['documento']) ?>">Editar</a>
                        <form method="post" action="index.php?ruta=usuarios/eliminar">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="documento" value="<?= e($usuario['documento']) ?>">
                            <button class="boton boton-pequeno boton-peligro" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
