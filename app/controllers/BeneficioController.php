<?php
// Controlador de beneficios (cargados por CSV)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Beneficio.php';

// Valida los datos editables de un beneficio
function beneficios_validar(array $datos): array
{
    // Acumula los errores para mostrarlos juntos en el formulario.
    $errores = [];

    // Comprueba que se haya seleccionado el tipo de beneficio.
    if ($datos['tipo_beneficio'] === '') {
        $errores[] = 'El tipo de beneficio es obligatorio.';
    }

    // Comprueba que se haya seleccionado el estado del beneficio.
    if ($datos['estado_beneficio'] === '') {
        $errores[] = 'El estado del beneficio es obligatorio.';
    }

    // Valida que los cupos sean un entero igual o mayor que cero.
    if ($datos['cupos_benef'] === '' || !ctype_digit((string) $datos['cupos_benef'])) {
        $errores[] = 'Los cupos deben ser un número entero.';
    } elseif ((int) $datos['cupos_benef'] < 0) {
        $errores[] = 'Los cupos no pueden ser negativos.';
    }

    // Acepta el valor opcional solo cuando tiene formato numérico.
    if ($datos['valor_bene'] !== '' && !is_numeric($datos['valor_bene'])) {
        $errores[] = 'El valor debe ser numérico.';
    }

    // Comprueba que la fecha exista y respete el formato ISO esperado.
    $fechaFin = $datos['fecha_fin'] ?? '';
    $fecha = DateTime::createFromFormat('Y-m-d', (string) $fechaFin);

    if ($fechaFin === '') {
        $errores[] = 'La fecha de fin es obligatoria.';
    } elseif ($fecha === false || $fecha->format('Y-m-d') !== $fechaFin) {
        $errores[] = 'La fecha de fin no es válida.';
    }

    return $errores;
}

function beneficios_index()
{
    // Carga el listado de beneficios para su consulta y gestión.
    $beneficios = beneficio_all();
    require __DIR__ . '/../views/beneficios/index.php';
}

function beneficios_importar()
{
    // Presenta el formulario de carga masiva de beneficios.
    require __DIR__ . '/../views/beneficios/importar.php';
}

function beneficios_crear()
{
    // Prepara un beneficio vacío para el registro manual.
    $beneficio = null;
    $valores = [
        'tipo_beneficio'   => '',
        'estado_beneficio' => 'Disponible',
        'cupos_benef'      => '',
        'valor_bene'       => '',
        'condiciones'      => '',
        'fecha_fin'        => '',
    ];
    $errores = [];
    $tipos = beneficio_tipos();
    $estados = beneficio_estados();

    require __DIR__ . '/../views/beneficios/form.php';
}

function beneficios_guardar()
{
    // Recibe y valida los datos antes de crear un beneficio manualmente.
    $valores = [
        'tipo_beneficio'   => trim($_POST['tipo_beneficio'] ?? ''),
        'estado_beneficio' => trim($_POST['estado_beneficio'] ?? ''),
        'cupos_benef'      => trim($_POST['cupos_benef'] ?? ''),
        'valor_bene'       => trim($_POST['valor_bene'] ?? ''),
        'condiciones'      => trim($_POST['condiciones'] ?? ''),
        'fecha_fin'        => trim($_POST['fecha_fin'] ?? ''),
    ];

    $errores = beneficios_validar($valores);

    if (empty($errores) && beneficio_existe_duplicado($valores)) {
        $errores[] = 'Ya existe un beneficio con los mismos datos.';
    }

    if (empty($errores)) {
        try {
            beneficio_crear($valores);
            $_SESSION['flash_ok'] = 'Beneficio creado correctamente.';
            header('Location: index.php?ruta=beneficios');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo guardar: ' . $e->getMessage();
        }
    }

    $beneficio = null;
    $tipos = beneficio_tipos();
    $estados = beneficio_estados();

    require __DIR__ . '/../views/beneficios/form.php';
}

function beneficios_procesar_importacion()
{
    // Verifica el archivo CSV y procesa cada beneficio de forma independiente.
    // Rechaza la solicitud si no se cargó un archivo correctamente.
    if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['flash_error'] = 'Debes seleccionar un archivo CSV válido.';
        header('Location: index.php?ruta=beneficios/importar');
        exit;
    }

    // Limita la importación a extensiones CSV o TXT.
    $extension = strtolower(pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ['csv', 'txt'], true)) {
        $_SESSION['flash_error'] = 'El archivo debe ser .csv o .txt';
        header('Location: index.php?ruta=beneficios/importar');
        exit;
    }

    // Abre el archivo para leer sus filas como datos CSV.
    $handle = fopen($_FILES['archivo']['tmp_name'], 'r');
    if ($handle === false) {
        $_SESSION['flash_error'] = 'No se pudo abrir el archivo.';
        header('Location: index.php?ruta=beneficios/importar');
        exit;
    }

    // Normaliza los encabezados y comprueba las columnas mínimas necesarias.
    $cabecera = fgetcsv($handle);
    $cabecera = array_map(fn($c) => strtolower(trim((string) $c)), $cabecera ?: []);

    $requeridas = ['tipo_beneficio', 'cupos_benef', 'fecha_fin'];
    $faltantes = array_diff($requeridas, $cabecera);

    if (!empty($faltantes)) {
        fclose($handle);
        $_SESSION['flash_error'] = 'Faltan columnas: ' . implode(', ', $faltantes);
        header('Location: index.php?ruta=beneficios/importar');
        exit;
    }

    // Inicializa el recuento y la colección de errores por fila.
    $creados = 0;
    $errores = [];
    $fila = 1;

    while (($datos = fgetcsv($handle)) !== false) {
        // Incrementa el número de fila para identificar errores del archivo.
        $fila++;

        // Omite las filas vacías del CSV.
        if (count($datos) === 1 && trim((string) $datos[0]) === '') {
            continue;
        }

        // Alinea cada campo de la fila con el nombre de su columna.
        $datos = array_pad($datos, count($cabecera), '');
        $registro = array_combine($cabecera, $datos);

        $beneficio = [
            'tipo_beneficio'   => trim((string) ($registro['tipo_beneficio'] ?? '')),
            'estado_beneficio' => trim((string) ($registro['estado_beneficio'] ?? '')),
            'cupos_benef'      => trim((string) ($registro['cupos_benef'] ?? '')),
            'valor_bene'       => trim((string) ($registro['valor_bene'] ?? '')),
            'condiciones'      => trim((string) ($registro['condiciones'] ?? '')),
            'fecha_fin'        => trim((string) ($registro['fecha_fin'] ?? '')),
        ];

        // Asigna un estado predeterminado cuando la columna está vacía.
        if ($beneficio['estado_beneficio'] === '') {
            $beneficio['estado_beneficio'] = 'Disponible';
        }

        // Omite filas no válidas o repetidas y conserva su motivo en el resumen.
        $erroresFila = beneficios_validar($beneficio);
        if (!empty($erroresFila)) {
            $errores[] = "Fila $fila: " . implode(' ', $erroresFila);
            continue;
        }
        if (beneficio_existe_duplicado($beneficio)) {
            $errores[] = "Fila $fila: ya existe un beneficio con los mismos datos.";
            continue;
        }

        // Inserta los datos de la fila y registra fallos sin detener la importación.
        try {
            beneficio_crear($beneficio);
            $creados++;
        } catch (PDOException $e) {
            $errores[] = "Fila $fila: " . $e->getMessage();
        }
    }

    fclose($handle);

    $_SESSION['import_resumen'] = ['creados' => $creados, 'errores' => $errores];
    $_SESSION['flash_ok'] = "Importación finalizada. Beneficios creados: $creados.";
    header('Location: index.php?ruta=beneficios');
    exit;
}

function beneficios_editar()
{
    // Busca el beneficio y prepara los valores iniciales del formulario.
    $beneficio = beneficio_find((int) ($_GET['id'] ?? 0));

    if ($beneficio === null) {
        $_SESSION['flash_error'] = 'El beneficio no existe.';
        header('Location: index.php?ruta=beneficios');
        exit;
    }

    $id = (int) $beneficio['id_benef'];
    $valores = [
        'tipo_beneficio'   => $beneficio['nombre_tipo'],
        'estado_beneficio' => $beneficio['nombre_estado'],
        'cupos_benef'      => $beneficio['cupos_benef'],
        'valor_bene'       => $beneficio['valor_bene'] ?? '',
        'condiciones'      => $beneficio['condiciones'] ?? '',
        'fecha_fin'        => $beneficio['fecha_fin'] ?? '',
    ];
    $errores = [];
    $tipos = beneficio_tipos();
    $estados = beneficio_estados();

    require __DIR__ . '/../views/beneficios/form.php';
}

function beneficios_actualizar()
{
    // Valida los cambios antes de actualizar el beneficio en la base de datos.
    $id = (int) ($_POST['id_benef'] ?? 0);
    $beneficio = beneficio_find($id);

    if ($beneficio === null) {
        $_SESSION['flash_error'] = 'El beneficio no existe.';
        header('Location: index.php?ruta=beneficios');
        exit;
    }

    $valores = [
        'tipo_beneficio'   => trim($_POST['tipo_beneficio'] ?? ''),
        'estado_beneficio' => trim($_POST['estado_beneficio'] ?? ''),
        'cupos_benef'      => trim($_POST['cupos_benef'] ?? ''),
        'valor_bene'       => trim($_POST['valor_bene'] ?? ''),
        'condiciones'      => trim($_POST['condiciones'] ?? ''),
        'fecha_fin'        => trim($_POST['fecha_fin'] ?? ''),
    ];

    // Verifica todos los campos antes de intentar guardar los cambios.
    $errores = beneficios_validar($valores);

    if (empty($errores)) {
        try {
            beneficio_actualizar($id, $valores);
            $_SESSION['flash_ok'] = 'Beneficio actualizado correctamente.';
            header('Location: index.php?ruta=beneficios');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo actualizar: ' . $e->getMessage();
        }
    }

    $tipos = beneficio_tipos();
    $estados = beneficio_estados();

    require __DIR__ . '/../views/beneficios/form.php';
}

function beneficios_eliminar()
{
    // Elimina el beneficio y comunica si existen registros relacionados.
    try {
        beneficio_eliminar((int) ($_POST['id_benef'] ?? 0));
        $_SESSION['flash_ok'] = 'Beneficio eliminado.';
    } catch (PDOException $e) {
        $_SESSION['flash_error'] = 'No se puede eliminar: tiene postulaciones asociadas.';
    }

    header('Location: index.php?ruta=beneficios');
    exit;
}
