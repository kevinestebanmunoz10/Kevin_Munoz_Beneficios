<?php
$titulo = 'Aprendices por programa';
require __DIR__ . '/../layouts/header.php';
?>
<div class="cabecera-seccion">
    <h1>Aprendices por programa de formación</h1>
    <a class="boton boton-secundario" href="index.php?ruta=reportes">Volver</a>
</div>

<?php if (empty($programas)): ?>
    <p class="vacio">No hay programas de formación registrados.</p>
<?php else: ?>
    <table class="tabla">
        <thead>
            <tr>
                <th>Ficha</th>
                <th>Programa de formación</th>
                <th>Aprendices</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($programas as $programa): ?>
                <tr>
                    <td><?= e($programa['ficha_forma']) ?></td>
                    <td><?= e($programa['nom_forma']) ?></td>
                    <td><?= e($programa['total_aprendices']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
