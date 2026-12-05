<?php
declare(strict_types=1);

// Consultas y operaciones de persistencia para postulaciones y sus estados.
// Lista postulaciones con el aprendiz, beneficio, estado y posible asignación.
function postulacion_all(): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT p.id_postulacion, p.documento, p.fecha_postulacion, p.fecha_revision,
                   p.nombre_archivo, u.nombres_aprendiz, b.id_benef,
                   t.nombre_tipo, e.nombre_estado AS estado_solicitud,
                   a.id_asignacion, a.estado AS estado_asignacion
            FROM postulacion p
            INNER JOIN usuario u ON u.documento = p.documento
            INNER JOIN beneficios b ON b.id_benef = p.id_benef
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            INNER JOIN estado_solicitud e ON e.id_estado_solicitud = p.id_estado_solicitud
            LEFT JOIN asignacion a ON a.id_postulacion = p.id_postulacion
            ORDER BY p.fecha_postulacion DESC';

    return $pdo->query($sql)->fetchAll();
}

// Recupera el detalle de una postulación y las relaciones asociadas.
function postulacion_find(int $id): ?array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT p.*, u.nombres_aprendiz, b.id_benef, t.nombre_tipo,
                   e.nombre_estado AS estado_solicitud,
                   rev.nombres_aprendiz AS nombre_revisor,
                   a.id_asignacion, a.estado AS estado_asignacion,
                   a.fecha_inicio, a.fecha_fin
            FROM postulacion p
            INNER JOIN usuario u ON u.documento = p.documento
            INNER JOIN beneficios b ON b.id_benef = p.id_benef
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            INNER JOIN estado_solicitud e ON e.id_estado_solicitud = p.id_estado_solicitud
            LEFT JOIN usuario rev ON rev.documento = p.documento_revisor
            LEFT JOIN asignacion a ON a.id_postulacion = p.id_postulacion
            WHERE p.id_postulacion = :id';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();

    return $row ?: null;
}

// Obtiene las postulaciones que todavía requieren revisión.
function postulacion_pendientes(): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT p.id_postulacion, p.documento, p.fecha_postulacion,
                   p.nombre_archivo, u.nombres_aprendiz, b.id_benef, t.nombre_tipo
            FROM postulacion p
            INNER JOIN usuario u ON u.documento = p.documento
            INNER JOIN beneficios b ON b.id_benef = p.id_benef
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            INNER JOIN estado_solicitud e ON e.id_estado_solicitud = p.id_estado_solicitud
            WHERE e.nombre_estado = \'Pendiente\'
            ORDER BY p.fecha_postulacion ASC';

    return $pdo->query($sql)->fetchAll();
}

// Lista las postulaciones pertenecientes a un aprendiz.
function postulacion_por_aprendiz(string $documento): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT p.id_postulacion, p.fecha_postulacion,
                   p.nombre_archivo, t.nombre_tipo,
                   e.nombre_estado AS estado_solicitud,
                   a.id_asignacion, a.estado AS estado_asignacion
            FROM postulacion p
            INNER JOIN beneficios b ON b.id_benef = p.id_benef
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            INNER JOIN estado_solicitud e ON e.id_estado_solicitud = p.id_estado_solicitud
            LEFT JOIN asignacion a ON a.id_postulacion = p.id_postulacion
            WHERE p.documento = :documento
            ORDER BY p.fecha_postulacion DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['documento' => $documento]);

    return $stmt->fetchAll();
}

// Registra una nueva solicitud y la deja en estado pendiente.
function postulacion_crear(array $datos): int
{
    $pdo = (new database())->conectar();

    $sql = 'INSERT INTO postulacion
                (documento, id_benef, documento_revisor, fecha_postulacion,
                 fecha_revision, id_estado_solicitud, nombre_archivo, ruta_archivo, fecha_carga)
            VALUES
                (:documento, :beneficio, NULL, NOW(),
                 NULL, :estado, :nombre_archivo, :ruta_archivo, NOW())';

    $pdo->prepare($sql)->execute([
        'documento'      => $datos['documento'],
        'beneficio'      => (int) $datos['id_benef'],
        'estado'         => postulacion_estado_id('Pendiente'),
        'nombre_archivo' => $datos['nombre_archivo'],
        'ruta_archivo'   => $datos['ruta_archivo'],
    ]);

    return (int) $pdo->lastInsertId();
}

// Cambia el estado de una solicitud y registra quién y cuándo la revisó.
function postulacion_actualizar_estado(int $id, string $estado, ?string $revisor): bool
{
    $pdo = (new database())->conectar();

    $sql = 'UPDATE postulacion
            SET id_estado_solicitud = :estado,
                documento_revisor = :revisor,
                fecha_revision = NOW()
            WHERE id_postulacion = :id';

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'id'      => $id,
        'estado'  => postulacion_estado_id($estado),
        'revisor' => $revisor,
    ]);
}

// Elimina una postulación usando su identificador.
function postulacion_eliminar(int $id): bool
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('DELETE FROM postulacion WHERE id_postulacion = :id');

    return $stmt->execute(['id' => $id]);
}

// Devuelve el catálogo de estados de postulación.
function postulacion_estados(): array
{
    $pdo = (new database())->conectar();

    return $pdo
        ->query('SELECT id_estado_solicitud, nombre_estado FROM estado_solicitud ORDER BY id_estado_solicitud')
        ->fetchAll();
}

// Obtiene el ID de un estado o lo inserta si no existe.
function postulacion_estado_id(string $nombre): int
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('SELECT id_estado_solicitud FROM estado_solicitud WHERE nombre_estado = :n');
    $stmt->execute(['n' => $nombre]);
    $id = $stmt->fetchColumn();

    if ($id !== false) {
        return (int) $id;
    }

    $stmt = $pdo->prepare('INSERT INTO estado_solicitud (nombre_estado) VALUES (:n)');
    $stmt->execute(['n' => $nombre]);

    return (int) $pdo->lastInsertId();
}

// Comprueba si el aprendiz ya tiene una solicitud pendiente para ese beneficio.
function postulacion_existe_pendiente(string $documento, int $idBeneficio): bool
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT 1
            FROM postulacion p
            INNER JOIN estado_solicitud e ON e.id_estado_solicitud = p.id_estado_solicitud
            WHERE p.documento = :documento
              AND p.id_benef = :beneficio
              AND e.nombre_estado = \'Pendiente\'';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['documento' => $documento, 'beneficio' => $idBeneficio]);

    return (bool) $stmt->fetchColumn();
}

// Aprueba una postulación: finaliza la asignación activa, crea la nueva y cambia el estado.
// Todo se ejecuta en una sola conexión para que sea atómico.
function postulacion_aprobar(int $id, ?string $revisor): array
{
    $pdo = (new database())->conectar();

    try {
        $pdo->beginTransaction();

        $sql = 'SELECT p.id_postulacion, p.documento, p.id_benef, e.nombre_estado
                FROM postulacion p
                INNER JOIN estado_solicitud e ON e.id_estado_solicitud = p.id_estado_solicitud
                WHERE p.id_postulacion = :id
                FOR UPDATE';

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $postulacion = $stmt->fetch();

        if ($postulacion === false) {
            $pdo->rollBack();
            return ['ok' => false, 'mensaje' => 'La postulación no existe.'];
        }

        if ($postulacion['nombre_estado'] !== 'Pendiente') {
            $pdo->rollBack();
            return ['ok' => false, 'mensaje' => 'Solo se pueden aprobar postulaciones pendientes.'];
        }

        $stmt = $pdo->prepare('SELECT estado_apre FROM usuario WHERE documento = :documento');
        $stmt->execute(['documento' => $postulacion['documento']]);
        $estadoAprendiz = $stmt->fetchColumn();

        if ($estadoAprendiz !== 'En formación') {
            $pdo->rollBack();
            return ['ok' => false, 'mensaje' => 'El aprendiz no se encuentra en formación.'];
        }

        $sql = 'SELECT b.cupos_benef - COALESCE((
                    SELECT COUNT(*)
                    FROM asignacion a
                    INNER JOIN postulacion p2 ON p2.id_postulacion = a.id_postulacion
                    WHERE p2.id_benef = b.id_benef AND a.estado = \'Activa\'
                ), 0) AS disponibles,
                e.nombre_estado, b.fecha_fin
                FROM beneficios b
                INNER JOIN estado_beneficio e ON e.id_estado_benef = b.id_estado_benef
                WHERE b.id_benef = :id';

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $postulacion['id_benef']]);
        $beneficio = $stmt->fetch();

        if ($beneficio === false || $beneficio['nombre_estado'] !== 'Disponible') {
            $pdo->rollBack();
            return ['ok' => false, 'mensaje' => 'El beneficio no está disponible.'];
        }

        if ((int) $beneficio['disponibles'] <= 0) {
            $pdo->rollBack();
            return ['ok' => false, 'mensaje' => 'El beneficio no tiene cupos disponibles.'];
        }

        $sql = 'UPDATE asignacion a
                INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                INNER JOIN beneficios b ON b.id_benef = p.id_benef
                SET a.estado = \'Finalizada\',
                    a.fecha_fin = COALESCE(a.fecha_fin, b.fecha_fin, CURDATE())
                WHERE p.documento = :documento AND a.estado = \'Activa\'';

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['documento' => $postulacion['documento']]);

        $sql = 'INSERT INTO asignacion (id_postulacion, fecha_inicio, fecha_fin, estado)
                VALUES (:postulacion, CURDATE(), :fecha_fin, \'Activa\')';

        $pdo->prepare($sql)->execute([
            'postulacion' => $id,
            'fecha_fin'   => $beneficio['fecha_fin'],
        ]);

        $stmt = $pdo->prepare('SELECT id_estado_solicitud FROM estado_solicitud WHERE nombre_estado = :n');
        $stmt->execute(['n' => 'Aprobada']);
        $estadoId = $stmt->fetchColumn();

        if ($estadoId === false) {
            $pdo->exec('INSERT INTO estado_solicitud (nombre_estado) VALUES (\'Aprobada\')');
            $estadoId = (int) $pdo->lastInsertId();
        }

        $sql = 'UPDATE postulacion
                SET id_estado_solicitud = :estado,
                    documento_revisor = :revisor,
                    fecha_revision = NOW()
                WHERE id_postulacion = :id';

        $pdo->prepare($sql)->execute([
            'estado'  => (int) $estadoId,
            'revisor' => $revisor,
            'id'      => $id,
        ]);

        $pdo->commit();

        return ['ok' => true, 'mensaje' => 'Postulación aprobada y beneficio asignado.'];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        return ['ok' => false, 'mensaje' => 'Error al aprobar: ' . $e->getMessage()];
    }
}
