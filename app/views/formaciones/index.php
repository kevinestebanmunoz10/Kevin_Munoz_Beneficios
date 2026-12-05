<?php
// Tabla de formaciones registradas con enlaces para crear, editar o eliminar.
$titulo = 'Formaciones';
require __DIR__ . '/../layouts/header.php';
?>
<!-- Título del módulo y acceso a la creación de una formación. -->
<div class="cabecera-seccion">
    <h1>Formaciones</h1>
    <a class="boton" href="index.php?ruta=formaciones/crear">Nueva formación</a>
</div>

<!-- Muestra el aviso vacío o la tabla de formaciones registradas. -->
<?php if (empty($formaciones)): ?>
    <p class="vacio">No hay formaciones registradas.</p>
<?php else: ?>
    <table class="tabla">
        <thead>
            <tr>
                <th>Ficha</th>
                <th>Formación</th>
                <th>Nivel</th>
                <th>Jornada</th>
                <th>Ambiente</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <!-- Construye una fila por cada ficha de formación. -->
            <?php foreach ($formaciones as $formacion): ?>
                <tr>
                    <td><?= e($formacion['ficha_forma']) ?></td>
                    <td><?= e($formacion['nom_forma']) ?></td>
                    <td><?= e($formacion['nivel_forma']) ?></td>
                    <td><?= e($formacion['nombre_jornada']) ?></td>
                    <td><?= e($formacion['nombre_ambiente']) ?></td>
                    <td class="acciones">
                        <a class="boton boton-pequeno" href="index.php?ruta=formaciones/editar&ficha=<?= urlencode($formacion['ficha_forma']) ?>">Editar</a>
                        <form method="post" action="index.php?ruta=formaciones/eliminar">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="ficha_forma" value="<?= e($formacion['ficha_forma']) ?>">
                            <button class="boton boton-pequeno boton-peligro" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
