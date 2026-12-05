<?php
// Controlador de asignaciones

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Asignacion.php';
require_once __DIR__ . '/../models/Beneficio.php';

function asignaciones_index()
{
    $asignaciones = asignacion_all();
    require __DIR__ . '/../views/asignaciones/index.php';
}

function asignaciones_finalizar()
{
    $id = (int) ($_POST['id_asignacion'] ?? 0);
    $asignacion = asignacion_find($id);

    if ($asignacion === null) {
        $_SESSION['flash_error'] = 'La asignación no existe.';
    } elseif ($asignacion['estado'] !== 'Activa') {
        $_SESSION['flash_error'] = 'Solo se pueden finalizar asignaciones activas.';
    } else {
        try {
            $beneficio = beneficio_find((int) $asignacion['id_benef']);
            $fechaFin = $beneficio['fecha_fin'] ?? $asignacion['fecha_fin'] ?? date('Y-m-d');
            asignacion_finalizar($id, $fechaFin);
            $_SESSION['flash_ok'] = 'Asignación finalizada.';
        } catch (PDOException $e) {
            $_SESSION['flash_error'] = 'No se pudo finalizar: ' . $e->getMessage();
        }
    }

    header('Location: index.php?ruta=asignaciones');
    exit;
}
