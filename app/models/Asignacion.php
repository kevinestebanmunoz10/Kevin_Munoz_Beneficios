<?php
declare(strict_types=1);

// Consultas y operaciones de persistencia del ciclo de vida de asignaciones.
// Recupera todas las asignaciones junto con los datos del aprendiz y beneficio.
function asignacion_all(): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT a.id_asignacion, a.fecha_inicio, a.fecha_fin,
                   a.estado AS estado_asignacion,
                   p.id_postulacion, u.documento, u.nombres_aprendiz,
                   b.id_benef, t.nombre_tipo
            FROM asignacion a
            INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
            INNER JOIN usuario u ON u.documento = p.documento
            INNER JOIN beneficios b ON b.id_benef = p.id_benef
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            ORDER BY a.fecha_inicio DESC';

    return $pdo->query($sql)->fetchAll();
}

// Busca una asignación por su identificador y devuelve null si no existe.
function asignacion_find(int $id): ?array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT a.*, p.documento, u.nombres_aprendiz, p.id_benef, t.nombre_tipo
            FROM asignacion a
            INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
            INNER JOIN usuario u ON u.documento = p.documento
            INNER JOIN beneficios b ON b.id_benef = p.id_benef
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            WHERE a.id_asignacion = :id';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();

    return $row ?: null;
}

// Obtiene la asignación activa más reciente de un aprendiz.
function asignacion_activa_por_aprendiz(string $documento): ?array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT a.*, p.id_benef, t.nombre_tipo
            FROM asignacion a
            INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
            INNER JOIN beneficios b ON b.id_benef = p.id_benef
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            WHERE p.documento = :documento AND a.estado = \'Activa\'
            ORDER BY a.fecha_inicio DESC
            LIMIT 1';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['documento' => $documento]);
    $row = $stmt->fetch();

    return $row ?: null;
}

// Crea una asignación activa vinculada a una postulación aprobada.
function asignacion_crear(int $idPostulacion, string $fechaInicio, ?string $fechaFin = null): int
{
    $pdo = (new database())->conectar();

    $sql = 'INSERT INTO asignacion (id_postulacion, fecha_inicio, fecha_fin, estado)
            VALUES (:postulacion, :fecha_inicio, :fecha_fin, \'Activa\')';

    $pdo->prepare($sql)->execute([
        'postulacion'  => $idPostulacion,
        'fecha_inicio' => $fechaInicio,
        'fecha_fin'    => $fechaFin,
    ]);

    return (int) $pdo->lastInsertId();
}

// Marca como finalizada una asignación que actualmente esté activa.
function asignacion_finalizar(int $id, string $fechaFin): bool
{
    $pdo = (new database())->conectar();

    $sql = 'UPDATE asignacion
            SET fecha_fin = :fecha_fin, estado = \'Finalizada\'
            WHERE id_asignacion = :id AND estado = \'Activa\'';

    $stmt = $pdo->prepare($sql);

    return $stmt->execute(['id' => $id, 'fecha_fin' => $fechaFin]);
}

// Comprueba si una postulación ya generó una asignación.
function asignacion_existe_por_postulacion(int $idPostulacion): bool
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('SELECT 1 FROM asignacion WHERE id_postulacion = :id');
    $stmt->execute(['id' => $idPostulacion]);

    return (bool) $stmt->fetchColumn();
}

// Cuenta las asignaciones activas que consumen cupos de un beneficio.
function asignacion_activa_por_beneficio(int $idBeneficio): int
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT COUNT(*)
            FROM asignacion a
            INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
            WHERE p.id_benef = :beneficio AND a.estado = \'Activa\'';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['beneficio' => $idBeneficio]);

    return (int) $stmt->fetchColumn();
}

