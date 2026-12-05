<?php
declare(strict_types=1);

// Consultas y operaciones de persistencia para beneficios y sus catálogos.
// Recupera todos los beneficios y calcula los cupos que aún están disponibles.
function beneficio_all(): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT b.id_benef, b.cupos_benef, b.valor_bene, b.condiciones, b.fecha_fin,
                   t.nombre_tipo, e.nombre_estado,
                   (b.cupos_benef - COALESCE((
                       SELECT COUNT(*)
                       FROM asignacion a
                       INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                       WHERE p.id_benef = b.id_benef AND a.estado = \'Activa\'
                   ), 0)) AS cupos_disponibles
            FROM beneficios b
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            INNER JOIN estado_beneficio e ON e.id_estado_benef = b.id_estado_benef
            ORDER BY t.nombre_tipo';

    return $pdo->query($sql)->fetchAll();
}

// Busca un beneficio por ID, incluyendo su tipo, estado y cupos disponibles.
function beneficio_find(int $id): ?array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT b.id_benef, b.cupos_benef, b.valor_bene, b.condiciones, b.fecha_fin,
                   t.nombre_tipo, e.nombre_estado,
                   (b.cupos_benef - COALESCE((
                       SELECT COUNT(*)
                       FROM asignacion a
                       INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                       WHERE p.id_benef = b.id_benef AND a.estado = \'Activa\'
                   ), 0)) AS cupos_disponibles
            FROM beneficios b
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            INNER JOIN estado_beneficio e ON e.id_estado_benef = b.id_estado_benef
            WHERE b.id_benef = :id';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();

    return $row ?: null;
}

// Lista beneficios disponibles que todavía tienen cupos.
function beneficio_disponibles(): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT b.id_benef, b.cupos_benef, b.valor_bene, b.condiciones, b.fecha_fin,
                   t.nombre_tipo, e.nombre_estado,
                   (b.cupos_benef - COALESCE((
                       SELECT COUNT(*)
                       FROM asignacion a
                       INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                       WHERE p.id_benef = b.id_benef AND a.estado = \'Activa\'
                   ), 0)) AS cupos_disponibles
            FROM beneficios b
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            INNER JOIN estado_beneficio e ON e.id_estado_benef = b.id_estado_benef
            WHERE e.nombre_estado = \'Disponible\'
            HAVING cupos_disponibles > 0
            ORDER BY t.nombre_tipo';

    return $pdo->query($sql)->fetchAll();
}

// Obtiene los beneficios que se pueden mostrar en el formulario de postulación.
function beneficio_para_postular(): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT b.id_benef, b.cupos_benef, b.valor_bene, b.condiciones, b.fecha_fin,
                   t.nombre_tipo, e.nombre_estado,
                   (b.cupos_benef - COALESCE((
                       SELECT COUNT(*)
                       FROM asignacion a
                       INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                       WHERE p.id_benef = b.id_benef AND a.estado = \'Activa\'
                   ), 0)) AS cupos_disponibles
            FROM beneficios b
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            INNER JOIN estado_beneficio e ON e.id_estado_benef = b.id_estado_benef
            WHERE e.nombre_estado = \'Disponible\'
            HAVING cupos_disponibles > 0
            ORDER BY t.nombre_tipo';

    return $pdo->query($sql)->fetchAll();
}

// Calcula los cupos restantes de un beneficio específico.
function beneficio_cupos_disponibles(int $id): int
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT b.cupos_benef - COALESCE((
                SELECT COUNT(*)
                FROM asignacion a
                INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                WHERE p.id_benef = b.id_benef AND a.estado = \'Activa\'
            ), 0)
            FROM beneficios b
            WHERE b.id_benef = :id';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $valor = $stmt->fetchColumn();

    return $valor === false ? 0 : (int) $valor;
}

// Detecta si ya existe un beneficio con los mismos datos principales.
function beneficio_existe_duplicado(array $datos): bool
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT 1
            FROM beneficios b
            INNER JOIN tipo_beneficio t ON t.id_tip_beneficio = b.id_tip_beneficio
            INNER JOIN estado_beneficio e ON e.id_estado_benef = b.id_estado_benef
            WHERE t.nombre_tipo = :tipo
              AND e.nombre_estado = :estado
              AND b.cupos_benef = :cupos
              AND (b.valor_bene <=> :valor)
              AND COALESCE(b.condiciones, \'\') = :condiciones
              AND (b.fecha_fin <=> :fecha_fin)
            LIMIT 1';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'tipo'         => $datos['tipo_beneficio'],
        'estado'       => $datos['estado_beneficio'],
        'cupos'        => (int) $datos['cupos_benef'],
        'valor'        => $datos['valor_bene'] === '' ? null : $datos['valor_bene'],
        'condiciones'  => $datos['condiciones'],
        'fecha_fin'    => $datos['fecha_fin'] === '' ? null : $datos['fecha_fin'],
    ]);

    return (bool) $stmt->fetchColumn();
}

// Inserta un beneficio y devuelve el ID generado por la base de datos.
function beneficio_crear(array $datos): int
{
    $pdo = (new database())->conectar();

    $sql = 'INSERT INTO beneficios
                (id_tip_beneficio, id_estado_benef, cupos_benef, valor_bene, condiciones, fecha_fin)
            VALUES
                (:tipo, :estado, :cupos, :valor, :condiciones, :fecha_fin)';

    $pdo->prepare($sql)->execute([
        'tipo'        => beneficio_resolver_tipo($datos['tipo_beneficio']),
        'estado'      => beneficio_resolver_estado($datos['estado_beneficio']),
        'cupos'       => (int) $datos['cupos_benef'],
        'valor'       => $datos['valor_bene'] === '' ? null : $datos['valor_bene'],
        'condiciones' => $datos['condiciones'],
        'fecha_fin'   => $datos['fecha_fin'] === '' ? null : $datos['fecha_fin'],
    ]);

    return (int) $pdo->lastInsertId();
}

// Actualiza un beneficio y finaliza sus asignaciones si cambia a estado finalizado.
function beneficio_actualizar(int $id, array $datos): bool
{
    $pdo = (new database())->conectar();

    try {
        $pdo->beginTransaction();

        $sql = 'UPDATE beneficios
                SET id_tip_beneficio = :tipo,
                    id_estado_benef = :estado,
                    cupos_benef = :cupos,
                    valor_bene = :valor,
                    condiciones = :condiciones,
                    fecha_fin = :fecha_fin
                WHERE id_benef = :id';

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id'          => $id,
            'tipo'        => beneficio_resolver_tipo($datos['tipo_beneficio']),
            'estado'      => beneficio_resolver_estado($datos['estado_beneficio']),
            'cupos'       => (int) $datos['cupos_benef'],
            'valor'       => $datos['valor_bene'] === '' ? null : $datos['valor_bene'],
            'condiciones' => $datos['condiciones'],
            'fecha_fin'   => $datos['fecha_fin'] === '' ? null : $datos['fecha_fin'],
        ]);

        if ($datos['estado_beneficio'] === 'Finalizado') {
            $sql = 'UPDATE asignacion a
                    INNER JOIN postulacion p ON p.id_postulacion = a.id_postulacion
                    INNER JOIN beneficios b ON b.id_benef = p.id_benef
                    SET a.estado = \'Finalizada\',
                        a.fecha_fin = COALESCE(b.fecha_fin, CURDATE())
                    WHERE p.id_benef = :id AND a.estado = \'Activa\'';

            $pdo->prepare($sql)->execute(['id' => $id]);
        }

        $pdo->commit();

        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}

// Elimina un beneficio identificado por su ID.
function beneficio_eliminar(int $id): bool
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('DELETE FROM beneficios WHERE id_benef = :id');

    return $stmt->execute(['id' => $id]);
}

// Recupera el catálogo de tipos de beneficio para los formularios.
function beneficio_tipos(): array
{
    $pdo = (new database())->conectar();

    return $pdo
        ->query('SELECT id_tip_beneficio, nombre_tipo FROM tipo_beneficio ORDER BY nombre_tipo')
        ->fetchAll();
}

// Recupera los estados disponibles y garantiza la existencia de "Finalizado".
function beneficio_estados(): array
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('SELECT 1 FROM estado_beneficio WHERE nombre_estado = :n');
    $stmt->execute(['n' => 'Finalizado']);

    if ($stmt->fetchColumn() === false) {
        $pdo->prepare('INSERT INTO estado_beneficio (nombre_estado) VALUES (:n)')
            ->execute(['n' => 'Finalizado']);
    }

    return $pdo
        ->query('SELECT id_estado_benef, nombre_estado FROM estado_beneficio ORDER BY nombre_estado')
        ->fetchAll();
}

// Busca el tipo por nombre o lo crea si todavía no está registrado.
function beneficio_resolver_tipo(string $nombre): int
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('SELECT id_tip_beneficio FROM tipo_beneficio WHERE nombre_tipo = :n');
    $stmt->execute(['n' => $nombre]);
    $id = $stmt->fetchColumn();

    if ($id !== false) {
        return (int) $id;
    }

    $stmt = $pdo->prepare('INSERT INTO tipo_beneficio (nombre_tipo) VALUES (:n)');
    $stmt->execute(['n' => $nombre]);

    return (int) $pdo->lastInsertId();
}

// Busca el estado por nombre o lo crea si todavía no está registrado.
function beneficio_resolver_estado(string $nombre): int
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('SELECT id_estado_benef FROM estado_beneficio WHERE nombre_estado = :n');
    $stmt->execute(['n' => $nombre]);
    $id = $stmt->fetchColumn();

    if ($id !== false) {
        return (int) $id;
    }

    $stmt = $pdo->prepare('INSERT INTO estado_beneficio (nombre_estado) VALUES (:n)');
    $stmt->execute(['n' => $nombre]);

    return (int) $pdo->lastInsertId();
}
