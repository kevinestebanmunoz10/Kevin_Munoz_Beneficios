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

    $directorio = __DIR__ . '/../../otros/uploads';
    if (!is_dir($directorio) && !mkdir($directorio, 0777, true) && !is_dir($directorio)) {
        return ['No se pudo crear la carpeta de cargas.', null, null];
    }

    $nombreOriginal = trim(basename((string) $archivo['name']));
    if ($nombreOriginal === '') {
        $nombreOriginal = 'soporte.pdf';
    }
    $nombreOriginal = mb_substr($nombreOriginal, 0, 255);

    $base = pathinfo($nombreOriginal, PATHINFO_FILENAME);
    $base = trim((string) preg_replace('/[^A-Za-z0-9_-]+/u', '_', $base), '_');
    if ($base === '') {
        $base = 'soporte';
    }
    $base = mb_substr($base, 0, 100);

    $nombreDisco = $base . '_' . uniqid('', true) . '.pdf';
    $destino = $directorio . DIRECTORY_SEPARATOR . $nombreDisco;

    if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
        return ['No se pudo guardar el archivo.', null, null];
    }

    return [null, $nombreOriginal, 'otros/uploads/' . $nombreDisco];
}

function postulaciones_index()
{
    $postulaciones = postulacion_all();
    $pendientes = postulacion_pendientes();
    require __DIR__ . '/../views/postulaciones/index.php';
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
        $errores[] = 'El documento no corresponde a un aprendiz registrado.';
    } elseif ($aprendiz['estado_apre'] !== 'En formación') {
        $errores[] = 'Solo los aprendices en formación pueden postularse.';
    }

    $beneficio = $valores['id_benef'] !== '' ? beneficio_find((int) $valores['id_benef']) : null;

    if ($beneficio === null) {
        $errores[] = 'El beneficio seleccionado no existe.';
    } elseif ($beneficio['nombre_estado'] === 'Finalizado') {
        $errores[] = 'El beneficio está finalizado y no acepta postulaciones.';
    } elseif ($beneficio['nombre_estado'] !== 'Disponible') {
        $errores[] = 'El beneficio no está disponible.';
    } elseif ((int) $beneficio['cupos_disponibles'] <= 0) {
        $errores[] = 'El beneficio no tiene cupos disponibles.';
    }

    if (empty($errores) && postulacion_existe_pendiente($valores['documento'], (int) $valores['id_benef'])) {
        $errores[] = 'El aprendiz ya tiene una postulación pendiente para este beneficio.';
    }

    if (empty($errores)) {
        [$errorPdf, $nombreArchivo, $rutaArchivo] = postulaciones_guardar_pdf($_FILES['soporte'] ?? []);
        if ($errorPdf !== null) {
            $errores[] = $errorPdf;
        }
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
            header('Location: index.php?ruta=home#postulacion');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo registrar: ' . $e->getMessage();
        }
    }

    $_SESSION['postulacion_errores'] = $errores;
    $_SESSION['postulacion_valores'] = $valores;
    header('Location: index.php?ruta=home#postulacion');
    exit;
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
    $id = (int) ($_POST['id_postulacion'] ?? 0);
    $postulacion = postulacion_find($id);

    if ($postulacion === null) {
        $_SESSION['flash_error'] = 'La postulación no existe.';
        header('Location: index.php?ruta=postulaciones');
        exit;
    }

    try {
        postulacion_eliminar($id);

        $ruta = $postulacion['ruta_archivo'] ?? '';
        if ($ruta !== '') {
            $base = realpath(__DIR__ . '/../../otros/uploads');
            $archivo = realpath(__DIR__ . '/../../' . $ruta);

            if ($base !== false && $archivo !== false
                && str_starts_with($archivo, $base . DIRECTORY_SEPARATOR)
                && is_file($archivo)) {
                @unlink($archivo);
            }
        }

        $_SESSION['flash_ok'] = 'Postulación eliminada.';
    } catch (PDOException $e) {
        $_SESSION['flash_error'] = 'No se puede eliminar: tiene una asignación asociada.';
    }

    header('Location: index.php?ruta=postulaciones');
    exit;
}
