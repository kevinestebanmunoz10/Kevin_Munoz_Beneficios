<?php
// Controlador de reportes

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Reporte.php';

function reportes_index()
{
    $resumen = reporte_resumen();
    require __DIR__ . '/../views/reportes/index.php';
}

function reportes_sin_beneficio()
{
    $aprendices = reporte_aprendices_sin_beneficio_activo();
    require __DIR__ . '/../views/reportes/sin_beneficio.php';
}

function reportes_por_programa()
{
    $programas = reporte_aprendices_por_programa();
    require __DIR__ . '/../views/reportes/por_programa.php';
}

function reportes_historial()
{
    $documento = trim($_GET['documento'] ?? '');
    $historial = reporte_historial_beneficios($documento !== '' ? $documento : null);
    require __DIR__ . '/../views/reportes/historial.php';
}
