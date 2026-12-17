<?php
// Conexión mysqli con excepciones y utilidades de consulta preparada.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = new mysqli(DB_HOST, DB_USUARIO, DB_CLAVE, DB_NOMBRE, DB_PUERTO);
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    error_log('Error de conexión: ' . $ex->getMessage());
    exit(MODO_DEBUG ? 'Error de conexión: ' . e($ex->getMessage())
                    : 'El servicio no está disponible por el momento. Intenta más tarde.');
}

/** Ejecuta una consulta preparada y regresa el statement. */
function db_stmt(string $sql, string $tipos = '', array $params = []): mysqli_stmt {
    global $db;
    $st = $db->prepare($sql);
    if ($tipos !== '') {
        $st->bind_param($tipos, ...$params);
    }
    $st->execute();
    return $st;
}

/** Regresa todas las filas como arreglo asociativo. */
function db_todos(string $sql, string $tipos = '', array $params = []): array {
    $st = db_stmt($sql, $tipos, $params);
    $filas = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $st->close();
    return $filas;
}

/** Regresa una fila o null. */
function db_uno(string $sql, string $tipos = '', array $params = []): ?array {
    $st = db_stmt($sql, $tipos, $params);
    $fila = $st->get_result()->fetch_assoc();
    $st->close();
    return $fila ?: null;
}

/** INSERT/UPDATE/DELETE. Regresa [filas afectadas, id insertado]. */
function db_exec(string $sql, string $tipos = '', array $params = []): array {
    $st = db_stmt($sql, $tipos, $params);
    $res = [$st->affected_rows, $st->insert_id];
    $st->close();
    return $res;
}
