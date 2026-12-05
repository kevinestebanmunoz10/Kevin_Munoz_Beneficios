<?php
declare(strict_types=1);

// Consultas y operaciones de persistencia para aprendices y roles.
// Lista aprendices con información de su rol y formación.
function usuario_all(): array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT u.documento, u.nombres_aprendiz, u.correo_apre, u.tel_apre,
                   u.estado_apre, r.nombre_rol, f.ficha_forma, f.nom_forma
            FROM usuario u
            INNER JOIN rol r ON r.id_rol = u.id_rol
            INNER JOIN formacion f ON f.ficha_forma = u.ficha
            ORDER BY u.nombres_aprendiz';

    return $pdo->query($sql)->fetchAll();
}

// Busca un aprendiz por documento e incluye los datos para autenticación.
function usuario_find(string $documento): ?array
{
    $pdo = (new database())->conectar();

    $sql = 'SELECT u.documento, u.nombres_aprendiz, u.correo_apre, u.tel_apre,
                   u.contrasena_hash, u.id_rol, u.estado_apre, u.ficha,
                   r.nombre_rol, f.nom_forma
            FROM usuario u
            INNER JOIN rol r ON r.id_rol = u.id_rol
            INNER JOIN formacion f ON f.ficha_forma = u.ficha
            WHERE u.documento = :documento';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['documento' => $documento]);
    $row = $stmt->fetch();

    return $row ?: null;
}

// Busca un usuario por correo electrónico.
function usuario_find_por_correo(string $correo): ?array
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('SELECT * FROM usuario WHERE correo_apre = :correo');
    $stmt->execute(['correo' => $correo]);
    $row = $stmt->fetch();

    return $row ?: null;
}

// Comprueba si el documento ya está registrado.
function usuario_existe_documento(string $documento): bool
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('SELECT 1 FROM usuario WHERE documento = :documento');
    $stmt->execute(['documento' => $documento]);

    return (bool) $stmt->fetchColumn();
}

// Comprueba si el correo ya está asociado a un usuario.
function usuario_existe_correo(string $correo): bool
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('SELECT 1 FROM usuario WHERE correo_apre = :correo');
    $stmt->execute(['correo' => $correo]);

    return (bool) $stmt->fetchColumn();
}

// Inserta un aprendiz y relaciona su rol y ficha de formación.
function usuario_crear(array $datos): void
{
    $pdo = (new database())->conectar();

    $sql = 'INSERT INTO usuario
                (documento, nombres_aprendiz, correo_apre, tel_apre,
                 contrasena_hash, id_rol, estado_apre, ficha)
            VALUES
                (:documento, :nombres, :correo, :telefono,
                 :hash, :rol, :estado, :ficha)';

    $pdo->prepare($sql)->execute([
        'documento' => $datos['documento'],
        'nombres'   => $datos['nombres_aprendiz'],
        'correo'    => $datos['correo_apre'],
        'telefono'  => $datos['tel_apre'],
        'hash'      => $datos['contrasena_hash'],
        'rol'       => usuario_resolver_rol($datos['id_rol']),
        'estado'    => $datos['estado_apre'],
        'ficha'     => $datos['ficha'],
    ]);
}

// Actualiza los datos de un aprendiz sin modificar su contraseña.
function usuario_actualizar(string $documento, array $datos): bool
{
    $pdo = (new database())->conectar();

    $sql = 'UPDATE usuario
            SET nombres_aprendiz = :nombres,
                correo_apre = :correo,
                tel_apre = :telefono,
                id_rol = :rol,
                estado_apre = :estado,
                ficha = :ficha
            WHERE documento = :documento';

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'documento' => $documento,
        'nombres'   => $datos['nombres_aprendiz'],
        'correo'    => $datos['correo_apre'],
        'telefono'  => $datos['tel_apre'],
        'rol'       => usuario_resolver_rol($datos['id_rol']),
        'estado'    => $datos['estado_apre'],
        'ficha'     => $datos['ficha'],
    ]);
}

// Actualiza los datos y, opcionalmente, la contraseña dentro de una transacción.
function usuario_actualizar_completo(string $documento, array $datos, ?string $hash = null): bool
{
    $pdo = (new database())->conectar();

    try {
        $pdo->beginTransaction();

        $sql = 'UPDATE usuario
                SET nombres_aprendiz = :nombres,
                    correo_apre = :correo,
                    tel_apre = :telefono,
                    id_rol = :rol,
                    estado_apre = :estado,
                    ficha = :ficha
                WHERE documento = :documento';

        $pdo->prepare($sql)->execute([
            'documento' => $documento,
            'nombres'   => $datos['nombres_aprendiz'],
            'correo'    => $datos['correo_apre'],
            'telefono'  => $datos['tel_apre'],
            'rol'       => usuario_resolver_rol($datos['id_rol']),
            'estado'    => $datos['estado_apre'],
            'ficha'     => $datos['ficha'],
        ]);

        if ($hash !== null) {
            $stmt = $pdo->prepare('UPDATE usuario SET contrasena_hash = :hash WHERE documento = :documento');
            $stmt->execute(['hash' => $hash, 'documento' => $documento]);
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

// Guarda el hash de una contraseña nueva para el documento indicado.
function usuario_actualizar_contrasena(string $documento, string $hash): bool
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('UPDATE usuario SET contrasena_hash = :hash WHERE documento = :documento');

    return $stmt->execute(['hash' => $hash, 'documento' => $documento]);
}

// Elimina un usuario; las relaciones existentes pueden impedir la operación.
function usuario_eliminar(string $documento): bool
{
    $pdo = (new database())->conectar();

    $stmt = $pdo->prepare('DELETE FROM usuario WHERE documento = :documento');

    return $stmt->execute(['documento' => $documento]);
}

// Recupera los roles y crea el rol Aprendiz si la tabla aún está vacía.
function usuario_roles(): array
{
    $pdo = (new database())->conectar();

    $roles = $pdo->query('SELECT id_rol, nombre_rol FROM rol ORDER BY id_rol')->fetchAll();

    // El único rol del sistema es Aprendiz; se crea si aún no existe
    if ($roles === []) {
        $pdo->prepare('INSERT INTO rol (nombre_rol) VALUES (:nombre)')->execute(['nombre' => 'Aprendiz']);
        $roles = $pdo->query('SELECT id_rol, nombre_rol FROM rol ORDER BY id_rol')->fetchAll();
    }

    return $roles;
}

// Convierte el identificador o nombre de rol recibido en un ID válido.
function usuario_resolver_rol($rol): int
{
    $pdo = (new database())->conectar();

    if (is_numeric($rol)) {
        $stmt = $pdo->prepare('SELECT id_rol FROM rol WHERE id_rol = :id');
        $stmt->execute(['id' => (int) $rol]);
        $id = $stmt->fetchColumn();

        if ($id !== false) {
            return (int) $id;
        }
    }

    $nombre = is_string($rol) ? $rol : 'Aprendiz';
    $stmt = $pdo->prepare('SELECT id_rol FROM rol WHERE nombre_rol = :nombre');
    $stmt->execute(['nombre' => $nombre]);
    $id = $stmt->fetchColumn();

    if ($id !== false) {
        return (int) $id;
    }

    $stmt = $pdo->prepare('INSERT INTO rol (nombre_rol) VALUES (:nombre)');
    $stmt->execute(['nombre' => $nombre]);

    return (int) $pdo->lastInsertId();
}
