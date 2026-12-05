<?php
declare(strict_types=1);

// Consultas agregadas que alimentan los reportes del sistema.
// Cuenta aprendices, formaciones, beneficios, postulaciones y asignaciones.
function reporte_resumen(): array
{
    $pdo = (new database())->conectar();

    return [
        'aprendices'   => (int) $pdo->query('SELECT COUNT(*) FROM usuario')->fetchColumn(),
        'formaciones'  => (int) $pdo->query('SELECT COUNT(*) FROM formacion')->fetchColumn(),
        'beneficios'   => (int) $pdo->query('SELECT COUNT(*) FROM beneficios')->fetchColumn(),
        'postulaciones' => (int) $pdo->query('SELECT COUNT(*) FROM postulacion')->fetchColumn(),
        'asignaciones_activas' => (int) $pdo->query(
            "SELECT COUNT(*) FROM asignacion WHERE estado = 'Activa'"
        )->fetchColumn(),
        'asignaciones_finalizadas' => (int) $pdo->query(
            "SELECT COUNT(*) FROM asignacion WHERE estado = 'Finalizada'"
        )->fetchColumn(),
    ];
}

// Lista aprendices que no tienen una asignación activa.
function reporte_aprendices_sin_beneficio_activo(): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT u.documento, u.nombres_aprendiz, u.correo_apre, u.estado_apre,
                   f.ficha_forma, f.nom_forma
            FROM usuario u
            INNER JOIN rol r ON r.id_rol = u.id_rol
            INNER JOIN formacion f ON f.ficha_forma = u.ficha
            WHERE r.nombre_rol = \'Aprendiz\'
              AND NOT EXISTS (
                  SELECT 1
                  FROM asignacion a
                  INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                  WHERE p.documento = u.documento AND a.estado = \'Activa\'
              )
            ORDER BY u.nombres_aprendiz';

    return $pdo->query($sql)->fetchAll();
}

// Agrupa el total de aprendices por programa de formación.
function reporte_aprendices_por_programa(): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT f.ficha_forma, f.nom_forma, COUNT(u.documento) AS total_aprendices
            FROM formacion f
            LEFT JOIN usuario u ON u.ficha = f.ficha_forma
            GROUP BY f.ficha_forma, f.nom_forma
            ORDER BY f.nom_forma, f.ficha_forma';

    return $pdo->query($sql)->fetchAll();
}

// Devuelve el historial completo o limitado a un documento específico.
function reporte_historial_beneficios(?string $documento = null): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT p.id_postulacion, p.documento, u.nombres_aprendiz,
                   p.fecha_postulacion, p.fecha_revision,
                   t.nombre_tipo, e.nombre_estado AS estado_solicitud,
                   a.id_asignacion, a.fecha_inicio, a.fecha_fin,
                   a.estado AS estado_asignacion
            FROM postulacion p
            INNER JOIN usuario u ON u.documento = p.documento
            INNER JOIN beneficios b ON b.id_benef = p.id_benef
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            INNER JOIN estado_solicitud e ON e.id_estado_solicitud = p.id_estado_solicitud
            LEFT JOIN asignacion a ON a.id_postulacion = p.id_postulacion';

    $parametros = [];

    if ($documento !== null && $documento !== '') {
        $sql .= ' WHERE p.documento = :documento';
        $parametros['documento'] = $documento;
    }

    $sql .= ' ORDER BY u.nombres_aprendiz, p.fecha_postulacion DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametros);

    return $stmt->fetchAll();
}
