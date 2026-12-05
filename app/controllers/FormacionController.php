<?php
// Controlador de formaciones (crear, listar, editar, eliminar)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Formacion.php';

// Valida los datos del formulario
function formaciones_validar(array $datos): array
{
    // Reúne las omisiones detectadas para mostrarlas en una sola respuesta.
    $errores = [];

    // Exige la ficha que identifica a la formación.
    if ($datos['ficha_forma'] === '') {
        $errores[] = 'El número de ficha es obligatorio.';
    }
    // Exige los datos descriptivos y de organización del programa.
    if ($datos['nom_forma'] === '') {
        $errores[] = 'El nombre de la formación es obligatorio.';
    }
    if ($datos['nivel_forma'] === '') {
        $errores[] = 'El nivel de formación es obligatorio.';
    }
    if ($datos['jornada'] === '') {
        $errores[] = 'La jornada es obligatoria.';
    }
    if ($datos['ambiente'] === '') {
        $errores[] = 'El ambiente es obligatorio.';
    }

    return $errores;
}

function formaciones_index()
{
    // Obtiene las formaciones registradas para mostrarlas en la vista.
    $formaciones = formacion_all();
    require __DIR__ . '/../views/formaciones/index.php';
}

function formaciones_crear()
{
    // Prepara un formulario vacío con las opciones existentes.
    $formacion = null;
    $valores = [
        'ficha_forma' => '',
        'nom_forma'   => '',
        'nivel_forma' => '',
        'jornada'     => '',
        'ambiente'    => '',
    ];
    $errores = [];
    $jornadas = formacion_jornadas();
    $ambientes = formacion_ambientes();

    require __DIR__ . '/../views/formaciones/form.php';
}

function formaciones_guardar()
{
    // Recibe y valida los datos antes de crear una formación.
    $valores = [
        'ficha_forma' => trim($_POST['ficha_forma'] ?? ''),
        'nom_forma'   => trim($_POST['nom_forma'] ?? ''),
        'nivel_forma' => trim($_POST['nivel_forma'] ?? ''),
        'jornada'     => trim($_POST['jornada'] ?? ''),
        'ambiente'    => trim($_POST['ambiente'] ?? ''),
    ];

    // Detiene la escritura si falta algún campo requerido.
    $errores = formaciones_validar($valores);

    if (empty($errores)) {
        try {
            // Crea la formación y comunica el resultado mediante un mensaje temporal.
            formacion_crear($valores);
            $_SESSION['flash_ok'] = 'Formación creada correctamente.';
            header('Location: index.php?ruta=formaciones');
            exit;
        } catch (PDOException $e) {
            $errores[] = $e->getCode() === '23000'
                ? 'Ya existe una formación con esa ficha.'
                : 'No se pudo guardar: ' . $e->getMessage();
        }
    }

    $formacion = null;
    $jornadas = formacion_jornadas();
    $ambientes = formacion_ambientes();

    require __DIR__ . '/../views/formaciones/form.php';
}

function formaciones_editar()
{
    // Busca la formación seleccionada y carga sus datos para edición.
    $formacion = formacion_find((string) ($_GET['ficha'] ?? ''));

    if ($formacion === null) {
        $_SESSION['flash_error'] = 'La formación no existe.';
        header('Location: index.php?ruta=formaciones');
        exit;
    }

    $valores = [
        'ficha_forma' => $formacion['ficha_forma'],
        'nom_forma'   => $formacion['nom_forma'],
        'nivel_forma' => $formacion['nivel_forma'],
        'jornada'     => $formacion['nombre_jornada'],
        'ambiente'    => $formacion['nombre_ambiente'],
    ];
    $errores = [];
    $jornadas = formacion_jornadas();
    $ambientes = formacion_ambientes();

    require __DIR__ . '/../views/formaciones/form.php';
}

function formaciones_actualizar()
{
    // Valida y guarda los cambios de una formación existente.
    $ficha = trim($_POST['ficha_forma'] ?? '');
    $formacion = formacion_find($ficha);

    if ($formacion === null) {
        $_SESSION['flash_error'] = 'La formación no existe.';
        header('Location: index.php?ruta=formaciones');
        exit;
    }

    $valores = [
        'ficha_forma' => $ficha,
        'nom_forma'   => trim($_POST['nom_forma'] ?? ''),
        'nivel_forma' => trim($_POST['nivel_forma'] ?? ''),
        'jornada'     => trim($_POST['jornada'] ?? ''),
        'ambiente'    => trim($_POST['ambiente'] ?? ''),
    ];

    // Valida los cambios antes de actualizar la ficha existente.
    $errores = formaciones_validar($valores);

    if (empty($errores)) {
        try {
            formacion_actualizar($ficha, $valores);
            $_SESSION['flash_ok'] = 'Formación actualizada correctamente.';
            header('Location: index.php?ruta=formaciones');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo actualizar: ' . $e->getMessage();
        }
    }

    $jornadas = formacion_jornadas();
    $ambientes = formacion_ambientes();

    require __DIR__ . '/../views/formaciones/form.php';
}

function formaciones_eliminar()
{
    // Elimina una formación si no tiene aprendices asociados.
    try {
        formacion_eliminar((string) ($_POST['ficha_forma'] ?? ''));
        $_SESSION['flash_ok'] = 'Formación eliminada.';
    } catch (PDOException $e) {
        $_SESSION['flash_error'] = 'No se puede eliminar: tiene aprendices asociados.';
    }

    header('Location: index.php?ruta=formaciones');
    exit;
}
