<?php
// Controlador de postulaciones

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Postulacion.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Beneficio.php';

// Devuelve el documento del usuario que revisa (si hay sesión iniciada)
function postulaciones_revisor(): ?string
{
    return $_SESSION['usuario']['documento'] ?? null;
}

// Valida y guarda el archivo PDF cargado. Devuelve [error, nombre, ruta]
function postulaciones_guardar_pdf(array $archivo): array
{
    if ($archivo === [] || ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['Debes adjuntar el soporte en PDF.', null, null];
    }

    $extension = strtolower(pathinfo((string) $archivo['name'], PATHINFO_EXTENSION));
    if ($extension !== 'pdf') {
        return ['El soporte debe tener extensión .pdf', null, null];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($archivo['tmp_name']);
    if ($mime !== 'application/pdf') {
        return ['El archivo no es un PDF válido.', null, null];
    }

    $firma = file_get_contents($archivo['tmp_name'], false, null, 0, 5);
    if ($firma !== '%PDF-') {
        return ['El archivo no es un PDF válido.', null, null];
    }

    $directorio = __DIR__ . '/../../uploads';
    if (!is_dir($directorio) && !mkdir($directorio, 0777, true) && !is_dir($directorio)) {
        return ['No se pudo crear la carpeta de cargas.', null, null];
    }

    $nombre = 'postulacion_' . uniqid('', true) . '.pdf';
    $destino = $directorio . DIRECTORY_SEPARATOR . $nombre;

    if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
        return ['No se pudo guardar el archivo.', null, null];
    }

    return [null, $nombre, 'uploads/' . $nombre];
}

function postulaciones_index()
{
    $postulaciones = postulacion_all();
    $pendientes = postulacion_pendientes();
    require __DIR__ . '/../views/postulaciones/index.php';
}

function postulaciones_crear()
{
    $aprendices = usuario_all();
    $beneficios = beneficio_disponibles();
    $errores = [];
    $valores = ['documento' => '', 'id_benef' => ''];

    require __DIR__ . '/../views/postulaciones/form.php';
}

function postulaciones_guardar()
{
    $valores = [
        'documento' => trim($_POST['documento'] ?? ''),
        'id_benef'  => trim($_POST['id_benef'] ?? ''),
    ];

    $errores = [];
    $aprendiz = usuario_find($valores['documento']);

    if ($aprendiz === null) {
        $errores[] = 'Debes seleccionar un aprendiz válido.';
    } elseif ($aprendiz['estado_apre'] !== 'En formación') {
        $errores[] = 'Solo los aprendices en formación pueden postularse.';
    }

    $beneficio = $valores['id_benef'] !== '' ? beneficio_find((int) $valores['id_benef']) : null;

    if ($beneficio === null) {
        $errores[] = 'Debes seleccionar un beneficio válido.';
    } elseif ($beneficio['nombre_estado'] !== 'Disponible') {
        $errores[] = 'El beneficio no está disponible.';
    } elseif ((int) $beneficio['cupos_disponibles'] <= 0) {
        $errores[] = 'El beneficio no tiene cupos disponibles.';
    }

    if (empty($errores) && postulacion_existe_pendiente($valores['documento'], (int) $valores['id_benef'])) {
        $errores[] = 'El aprendiz ya tiene una postulación pendiente para este beneficio.';
    }

    [$errorPdf, $nombreArchivo, $rutaArchivo] = postulaciones_guardar_pdf($_FILES['soporte'] ?? []);
    if ($errorPdf !== null) {
        $errores[] = $errorPdf;
    }

    if (empty($errores)) {
        try {
            postulacion_crear([
                'documento'      => $valores['documento'],
                'id_benef'       => (int) $valores['id_benef'],
                'nombre_archivo' => $nombreArchivo,
                'ruta_archivo'   => $rutaArchivo,
            ]);

            $_SESSION['flash_ok'] = 'Postulación registrada correctamente.';
            header('Location: index.php?ruta=postulaciones');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo registrar: ' . $e->getMessage();
        }
    }

    $aprendices = usuario_all();
    $beneficios = beneficio_disponibles();

    require __DIR__ . '/../views/postulaciones/form.php';
}

function postulaciones_ver()
{
    $postulacion = postulacion_find((int) ($_GET['id'] ?? 0));

    if ($postulacion === null) {
        $_SESSION['flash_error'] = 'La postulación no existe.';
        header('Location: index.php?ruta=postulaciones');
        exit;
    }

    require __DIR__ . '/../views/postulaciones/ver.php';
}

function postulaciones_aprobar()
{
    $resultado = postulacion_aprobar((int) ($_POST['id_postulacion'] ?? 0), postulaciones_revisor());

    if ($resultado['ok']) {
        $_SESSION['flash_ok'] = $resultado['mensaje'];
    } else {
        $_SESSION['flash_error'] = $resultado['mensaje'];
    }

    header('Location: index.php?ruta=postulaciones');
    exit;
}

function postulaciones_rechazar()
{
    $id = (int) ($_POST['id_postulacion'] ?? 0);
    $postulacion = postulacion_find($id);

    if ($postulacion === null) {
        $_SESSION['flash_error'] = 'La postulación no existe.';
    } elseif ($postulacion['estado_solicitud'] !== 'Pendiente') {
        $_SESSION['flash_error'] = 'Solo se pueden rechazar postulaciones pendientes.';
    } else {
        try {
            postulacion_actualizar_estado($id, 'Rechazado', postulaciones_revisor());
            $_SESSION['flash_ok'] = 'Postulación rechazada.';
        } catch (PDOException $e) {
            $_SESSION['flash_error'] = 'No se pudo rechazar: ' . $e->getMessage();
        }
    }

    header('Location: index.php?ruta=postulaciones');
    exit;
}

function postulaciones_eliminar()
{
    try {
        postulacion_eliminar((int) ($_POST['id_postulacion'] ?? 0));
        $_SESSION['flash_ok'] = 'Postulación eliminada.';
    } catch (PDOException $e) {
        $_SESSION['flash_error'] = 'No se puede eliminar: tiene una asignación asociada.';
    }

    header('Location: index.php?ruta=postulaciones');
    exit;
}
