<?php
// Instrucciones y formulario de carga masiva de beneficios desde CSV.
$titulo = 'Importar beneficios';
require __DIR__ . '/../layouts/header.php';
?>
<h1>Importar beneficios por CSV</h1>
<!-- Enumera las columnas requeridas por el procesador de importación. -->
<p class="subtitulo">El archivo debe tener las columnas: <code>tipo_beneficio, estado_beneficio, cupos_benef, valor_bene, condiciones, fecha_fin</code>.</p>
<!-- Explica el valor por defecto y el formato de fecha esperado. -->
<p class="subtitulo">Si no se envía <code>estado_beneficio</code>, se usa <code>Disponible</code>. La <code>fecha_fin</code> debe tener formato AAAA-MM-DD y será la fecha de finalización de las asignaciones.</p>

<!-- Envía el archivo CSV al controlador de importación. -->
<form class="formulario" method="post" action="index.php?ruta=beneficios/procesar_importacion" enctype="multipart/form-data">
    <?= csrf_campo() ?>
    <label>
        Archivo CSV
        <input type="file" name="archivo" accept=".csv,.txt" required>
    </label>
    <div class="acciones-formulario">
        <button class="boton" type="submit">Importar</button>
        <a class="boton boton-secundario" href="index.php?ruta=beneficios">Cancelar</a>
    </div>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
