<?php
declare(strict_types=1);

// Consultas y operaciones de persistencia para programas de formación.
// Lista las formaciones junto con la jornada y el ambiente asociados.
function formacion_all(): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT f.ficha_forma, f.nom_forma, f.nivel_forma,
                   j.nombre_jornada, a.nombre_ambiente
            FROM formacion f
            INNER JOIN jornada_formacion j ON j.id_jorn_forma = f.id_jorn_forma
            INNER JOIN ambiente a ON a.id_ambiente = f.id_ambiente
            ORDER BY f.ficha_forma';

    return $pdo->query($sql)->fetchAll();
}

// Busca una formación por ficha y devuelve null cuando no existe.
function formacion_find(string $ficha): ?array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT f.ficha_forma, f.nom_forma, f.nivel_forma,
                   j.nombre_jornada, a.nombre_ambiente
            FROM formacion f
            INNER JOIN jornada_formacion j ON j.id_jorn_forma = f.id_jorn_forma
            INNER JOIN ambiente a ON a.id_ambiente = f.id_ambiente
            WHERE f.ficha_forma = :ficha';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['ficha' => $ficha]);
    $row = $stmt->fetch();

    return $row ?: null;
}

// Devuelve los nombres de jornadas ordenados alfabéticamente.
function formacion_jornadas(): array
{
    $pdo = (new database())->conectar();

    return $pdo
        ->query('SELECT nombre_jornada FROM jornada_formacion ORDER BY nombre_jornada')
        ->fetchAll(PDO::FETCH_COLUMN);
}

// Devuelve los nombres de ambientes ordenados alfabéticamente.
function formacion_ambientes(): array
{
    $pdo = (new database())->conectar();

    return $pdo
        ->query('SELECT nombre_ambiente FROM ambiente ORDER BY nombre_ambiente')
        ->fetchAll(PDO::FETCH_COLUMN);
}

// Resuelve el ID de una jornada y la registra si aún no existe.
function formacion_resolver_jornada(string $nombre): int
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('SELECT id_jorn_forma FROM jornada_formacion WHERE nombre_jornada = :n');
    $stmt->execute(['n' => $nombre]);
    $id = $stmt->fetchColumn();

    if ($id !== false) {
        return (int) $id;
    }

    $stmt = $pdo->prepare('INSERT INTO jornada_formacion (nombre_jornada) VALUES (:n)');
    $stmt->execute(['n' => $nombre]);

    return (int) $pdo->lastInsertId();
}

// Resuelve el ID de un ambiente y lo registra si aún no existe.
function formacion_resolver_ambiente(string $nombre): int
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('SELECT id_ambiente FROM ambiente WHERE nombre_ambiente = :n');
    $stmt->execute(['n' => $nombre]);
    $id = $stmt->fetchColumn();

    if ($id !== false) {
        return (int) $id;
    }

    $stmt = $pdo->prepare('INSERT INTO ambiente (nombre_ambiente) VALUES (:n)');
    $stmt->execute(['n' => $nombre]);

    return (int) $pdo->lastInsertId();
}

// Inserta una formación y devuelve su ficha generada/registrada.
function formacion_crear(array $datos): int
{
    $pdo = (new database())->conectar();

    $sql = 'INSERT INTO formacion (ficha_forma, nom_forma, nivel_forma, id_jorn_forma, id_ambiente)
            VALUES (:ficha, :nombre, :nivel, :jornada, :ambiente)';

    $pdo->prepare($sql)->execute([
        'ficha'    => $datos['ficha_forma'],
        'nombre'   => $datos['nom_forma'],
        'nivel'    => $datos['nivel_forma'],
        'jornada'  => formacion_resolver_jornada($datos['jornada']),
        'ambiente' => formacion_resolver_ambiente($datos['ambiente']),
    ]);

    return (int) $pdo->lastInsertId();
}

// Actualiza los datos descriptivos y catálogos asociados a una ficha.
function formacion_actualizar(string $ficha, array $datos): bool
{
    $pdo = (new database())->conectar();

    $sql = 'UPDATE formacion
            SET nom_forma = :nombre,
                nivel_forma = :nivel,
                id_jorn_forma = :jornada,
                id_ambiente = :ambiente
            WHERE ficha_forma = :ficha';

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'ficha'    => $ficha,
        'nombre'   => $datos['nom_forma'],
        'nivel'    => $datos['nivel_forma'],
        'jornada'  => formacion_resolver_jornada($datos['jornada']),
        'ambiente' => formacion_resolver_ambiente($datos['ambiente']),
    ]);
}

// Elimina una formación por ficha; la base de datos protege sus relaciones.
function formacion_eliminar(string $ficha): bool
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('DELETE FROM formacion WHERE ficha_forma = :ficha');

    return $stmt->execute(['ficha' => $ficha]);
}
