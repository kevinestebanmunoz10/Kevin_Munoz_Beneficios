<?php
$titulo = 'Beneficios';
require __DIR__ . '/../layouts/header.php';

if (!empty($_SESSION['import_resumen'])) {
    $resumen = $_SESSION['import_resumen'];
    unset($_SESSION['import_resumen']);
}
?>
<div class="cabecera-seccion">
    <h1>Beneficios</h1>
    <a class="boton" href="index.php?ruta=beneficios/importar">Importar CSV</a>
</div>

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

<?php if (empty($beneficios)): ?>
    <p class="vacio">No hay beneficios registrados.</p>
<?php else: ?>
    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Cupos</th>
                <th>Disponibles</th>
                <th>Valor</th>
                <th>Condiciones</th>
                <th>Fecha fin</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($beneficios as $beneficio): ?>
                <tr>
                    <td><?= e($beneficio['id_benef']) ?></td>
                    <td><?= e($beneficio['nombre_tipo']) ?></td>
                    <td><?= e($beneficio['nombre_estado']) ?></td>
                    <td><?= e($beneficio['cupos_benef']) ?></td>
                    <td><?= e($beneficio['cupos_disponibles']) ?></td>
                    <td><?= $beneficio['valor_bene'] !== null ? '$' . e(number_format((float) $beneficio['valor_bene'], 2, ',', '.')) : '—' ?></td>
                    <td><?= e($beneficio['condiciones']) ?></td>
                    <td><?= $beneficio['fecha_fin'] ? e($beneficio['fecha_fin']) : '—' ?></td>
                    <td class="acciones">
                        <a class="boton boton-pequeno" href="index.php?ruta=beneficios/editar&id=<?= urlencode($beneficio['id_benef']) ?>">Editar</a>
                        <form method="post" action="index.php?ruta=beneficios/eliminar">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="id_benef" value="<?= e($beneficio['id_benef']) ?>">
                            <button class="boton boton-pequeno boton-peligro" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
