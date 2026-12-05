<?php
// Controlador de reportes

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Reporte.php';

function reportes_index()
{
    // Prepara los indicadores generales y la navegación de reportes.
    $resumen = reporte_resumen();
    require __DIR__ . '/../views/reportes/index.php';
}

function reportes_sin_beneficio()
{
    // Lista aprendices que no tienen una asignación activa.
    $aprendices = reporte_aprendices_sin_beneficio_activo();
    require __DIR__ . '/../views/reportes/sin_beneficio.php';
}

function reportes_por_programa()
{
    // Agrupa la cantidad de aprendices por programa de formación.
    $programas = reporte_aprendices_por_programa();
    require __DIR__ . '/../views/reportes/por_programa.php';
}

function reportes_historial()
{
    // Aplica, si se indicó, un filtro de historial por documento.
    $documento = trim($_GET['documento'] ?? '');
    // Si no se recibe documento, genera el historial sin filtrar.
    $historial = reporte_historial_beneficios($documento !== '' ? $documento : null);
    require __DIR__ . '/../views/reportes/historial.php';
}
