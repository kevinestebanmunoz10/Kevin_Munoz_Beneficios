<?php
// Controlador de usuarios (aprendices)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Formacion.php';

// Estados académicos permitidos
function usuarios_estados(): array
{
    return ['En formación', 'Retirado', 'Graduado'];
}

// Normaliza el texto del estado académico
function usuarios_normalizar_estado(string $estado): string
{
    $texto = mb_strtolower(trim($estado));
    $texto = str_replace(['á', 'é', 'í', 'ó', 'ú'], ['a', 'e', 'i', 'o', 'u'], $texto);

    if (str_contains($texto, 'formacion')) {
        return 'En formación';
    }
    if (str_contains($texto, 'retirado')) {
        return 'Retirado';
    }
    if (str_contains($texto, 'graduado')) {
        return 'Graduado';
    }

    return trim($estado);
}

// Valida los datos del formulario
function usuarios_validar(array $datos, bool $esEdicion = false): array
{
    $errores = [];

    if ($datos['documento'] === '') {
        $errores[] = 'El documento es obligatorio.';
    } elseif (!$esEdicion && usuario_existe_documento($datos['documento'])) {
        $errores[] = 'Ya existe un usuario con ese documento.';
    }

    if ($datos['nombres_aprendiz'] === '') {
        $errores[] = 'El nombre es obligatorio.';
    }

    if ($datos['correo_apre'] === '' || !filter_var($datos['correo_apre'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo no es válido.';
    } else {
        $otro = usuario_find_por_correo($datos['correo_apre']);
        if ($otro !== null && $otro['documento'] !== $datos['documento']) {
            $errores[] = 'El correo ya está registrado en otro usuario.';
        }
    }

    if (!in_array($datos['estado_apre'], usuarios_estados(), true)) {
        $errores[] = 'El estado académico no es válido.';
    }

    if ($datos['ficha'] === '' || formacion_find($datos['ficha']) === null) {
        $errores[] = 'La ficha de formación no existe.';
    }

    if (!$esEdicion && mb_strlen($datos['contrasena']) < 6) {
        $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
    }

    return $errores;
}

function usuarios_index()
{
    $usuarios = usuario_all();
    require __DIR__ . '/../views/usuarios/index.php';
}

function usuarios_crear()
{
    $modo = 'crear';
    $valores = [
        'documento'        => '',
        'nombres_aprendiz' => '',
        'correo_apre'      => '',
        'tel_apre'         => '',
        'id_rol'           => '',
        'estado_apre'      => 'En formación',
        'ficha'            => '',
        'contrasena'       => '',
    ];
    $errores = [];
    $roles = usuario_roles();
    $formaciones = formacion_all();
    $estados = usuarios_estados();

    require __DIR__ . '/../views/usuarios/form.php';
}

function usuarios_guardar()
{
    $valores = [
        'documento'        => trim($_POST['documento'] ?? ''),
        'nombres_aprendiz' => trim($_POST['nombres_aprendiz'] ?? ''),
        'correo_apre'      => trim($_POST['correo_apre'] ?? ''),
        'tel_apre'         => trim($_POST['tel_apre'] ?? ''),
        'id_rol'           => 'Aprendiz',
        'estado_apre'      => usuarios_normalizar_estado($_POST['estado_apre'] ?? ''),
        'ficha'            => trim($_POST['ficha'] ?? ''),
        'contrasena'       => (string) ($_POST['contrasena'] ?? ''),
    ];

    $errores = usuarios_validar($valores, false);

    if (empty($errores)) {
        try {
            $valores['contrasena_hash'] = password_hash($valores['contrasena'], PASSWORD_DEFAULT);
            usuario_crear($valores);
            $_SESSION['flash_ok'] = 'Usuario creado correctamente.';
            header('Location: index.php?ruta=usuarios');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo guardar: ' . $e->getMessage();
        }
    }

    $modo = 'crear';
    $roles = usuario_roles();
    $formaciones = formacion_all();
    $estados = usuarios_estados();

    require __DIR__ . '/../views/usuarios/form.php';
}

function usuarios_editar()
{
    $usuario = usuario_find((string) ($_GET['documento'] ?? ''));

    if ($usuario === null) {
        $_SESSION['flash_error'] = 'El usuario no existe.';
        header('Location: index.php?ruta=usuarios');
        exit;
    }

    $modo = 'editar';
    $valores = $usuario;
    $valores['contrasena'] = '';
    $errores = [];
    $roles = usuario_roles();
    $formaciones = formacion_all();
    $estados = usuarios_estados();

    require __DIR__ . '/../views/usuarios/form.php';
}

function usuarios_actualizar()
{
    $documento = trim($_POST['documento'] ?? '');
    $usuario = usuario_find($documento);

    if ($usuario === null) {
        $_SESSION['flash_error'] = 'El usuario no existe.';
        header('Location: index.php?ruta=usuarios');
        exit;
    }

    $valores = [
        'documento'        => $documento,
        'nombres_aprendiz' => trim($_POST['nombres_aprendiz'] ?? ''),
        'correo_apre'      => trim($_POST['correo_apre'] ?? ''),
        'tel_apre'         => trim($_POST['tel_apre'] ?? ''),
        'id_rol'           => 'Aprendiz',
        'estado_apre'      => usuarios_normalizar_estado($_POST['estado_apre'] ?? ''),
        'ficha'            => trim($_POST['ficha'] ?? ''),
        'contrasena'       => (string) ($_POST['contrasena'] ?? ''),
    ];

    $errores = usuarios_validar($valores, true);

    if (empty($errores) && $valores['contrasena'] !== '' && mb_strlen($valores['contrasena']) < 6) {
        $errores[] = 'La nueva contraseña debe tener al menos 6 caracteres.';
    }

    if (empty($errores)) {
        try {
            $hash = $valores['contrasena'] !== ''
                ? password_hash($valores['contrasena'], PASSWORD_DEFAULT)
                : null;

            usuario_actualizar_completo($documento, $valores, $hash);

            $_SESSION['flash_ok'] = 'Usuario actualizado correctamente.';
            header('Location: index.php?ruta=usuarios');
            exit;
        } catch (Throwable $e) {
            $errores[] = 'No se pudo actualizar: ' . $e->getMessage();
        }
    }

    $modo = 'editar';
    $roles = usuario_roles();
    $formaciones = formacion_all();
    $estados = usuarios_estados();

    require __DIR__ . '/../views/usuarios/form.php';
}

function usuarios_eliminar()
{
    try {
        usuario_eliminar((string) ($_POST['documento'] ?? ''));
        $_SESSION['flash_ok'] = 'Usuario eliminado.';
    } catch (PDOException $e) {
        $_SESSION['flash_error'] = 'No se puede eliminar: tiene postulaciones asociadas.';
    }

    header('Location: index.php?ruta=usuarios');
    exit;
}

function usuarios_importar()
{
    require __DIR__ . '/../views/usuarios/importar.php';
}

function usuarios_procesar_importacion()
{
    if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['flash_error'] = 'Debes seleccionar un archivo CSV válido.';
        header('Location: index.php?ruta=usuarios/importar');
        exit;
    }

    $extension = strtolower(pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ['csv', 'txt'], true)) {
        $_SESSION['flash_error'] = 'El archivo debe ser .csv o .txt';
        header('Location: index.php?ruta=usuarios/importar');
        exit;
    }

    $handle = fopen($_FILES['archivo']['tmp_name'], 'r');
    if ($handle === false) {
        $_SESSION['flash_error'] = 'No se pudo abrir el archivo.';
        header('Location: index.php?ruta=usuarios/importar');
        exit;
    }

    $cabecera = fgetcsv($handle);
    $cabecera = array_map(fn($c) => strtolower(trim((string) $c)), $cabecera ?: []);

    $requeridas = ['documento', 'nombres_aprendiz', 'correo_apre', 'tel_apre', 'estado_apre', 'ficha'];
    $faltantes = array_diff($requeridas, $cabecera);

    if (!empty($faltantes)) {
        fclose($handle);
        $_SESSION['flash_error'] = 'Faltan columnas: ' . implode(', ', $faltantes);
        header('Location: index.php?ruta=usuarios/importar');
        exit;
    }

    $creados = 0;
    $errores = [];
    $fila = 1;

    while (($datos = fgetcsv($handle)) !== false) {
        $fila++;

        if (count($datos) === 1 && trim((string) $datos[0]) === '') {
            continue;
        }

        $datos = array_pad($datos, count($cabecera), '');
        $registro = array_combine($cabecera, $datos);

        $documento = trim((string) ($registro['documento'] ?? ''));
        $nombres = trim((string) ($registro['nombres_aprendiz'] ?? ''));
        $correo = trim((string) ($registro['correo_apre'] ?? ''));
        $telefono = trim((string) ($registro['tel_apre'] ?? ''));
        $rol = 'Aprendiz';
        $estado = usuarios_normalizar_estado((string) ($registro['estado_apre'] ?? ''));
        $ficha = trim((string) ($registro['ficha'] ?? ''));
        $contrasena = trim((string) ($registro['contrasena'] ?? '')) ?: $documento;

        if ($documento === '' || $nombres === '' || $correo === '' || $ficha === '') {
            $errores[] = "Fila $fila: faltan datos obligatorios.";
            continue;
        }
        if (usuario_existe_documento($documento)) {
            $errores[] = "Fila $fila: el documento $documento ya existe.";
            continue;
        }
        if (usuario_existe_correo($correo)) {
            $errores[] = "Fila $fila: el correo $correo ya existe.";
            continue;
        }
        if (formacion_find($ficha) === null) {
            $errores[] = "Fila $fila: la ficha $ficha no existe.";
            continue;
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "Fila $fila: el correo no es válido.";
            continue;
        }
        if (!in_array($estado, usuarios_estados(), true)) {
            $errores[] = "Fila $fila: el estado académico no es válido.";
            continue;
        }
        if (mb_strlen($contrasena) < 6) {
            $errores[] = "Fila $fila: la contraseña debe tener al menos 6 caracteres.";
            continue;
        }

        try {
            usuario_crear([
                'documento'        => $documento,
                'nombres_aprendiz' => $nombres,
                'correo_apre'      => $correo,
                'tel_apre'         => $telefono,
                'contrasena_hash'  => password_hash($contrasena, PASSWORD_DEFAULT),
                'id_rol'           => $rol,
                'estado_apre'      => $estado,
                'ficha'            => $ficha,
            ]);
            $creados++;
        } catch (PDOException $e) {
            $errores[] = "Fila $fila: " . $e->getMessage();
        }
    }

    fclose($handle);

    $_SESSION['import_resumen'] = ['creados' => $creados, 'errores' => $errores];
    $_SESSION['flash_ok'] = "Importación finalizada. Usuarios creados: $creados.";
    header('Location: index.php?ruta=usuarios');
    exit;
}
