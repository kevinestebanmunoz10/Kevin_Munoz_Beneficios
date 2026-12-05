<?php
// Instrucciones y formulario de carga masiva de aprendices desde CSV.
$titulo = 'Importar usuarios';
require __DIR__ . '/../layouts/header.php';
?>
<h1>Importar usuarios por CSV</h1>
<!-- Indica los nombres de columnas que debe incluir el archivo de entrada. -->
<p class="subtitulo">El archivo debe tener las columnas: <code>documento, nombres_aprendiz, correo_apre, tel_apre, estado_apre, ficha</code>. Opcional: <code>contrasena</code>.</p>
<!-- Explica el rol asignado y la contraseña usada si el CSV no especifica una. -->
<p class="subtitulo">Todos los usuarios se registran con el rol APRENDIZ. Si no se envía contraseña, se usa el número de documento.</p>

<!-- Envía el archivo seleccionado a la acción que procesa la importación. -->
<form class="formulario" method="post" action="index.php?ruta=usuarios/procesar_importacion" enctype="multipart/form-data">
    <?= csrf_campo() ?>
    <label>
        Archivo CSV
        <input type="file" name="archivo" accept=".csv,.txt" required>
    </label>
    <div class="acciones-formulario">
        <button class="boton" type="submit">Importar</button>
        <a class="boton boton-secundario" href="index.php?ruta=usuarios">Cancelar</a>
    </div>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
