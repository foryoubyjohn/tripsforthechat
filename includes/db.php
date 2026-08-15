<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function tftc_pdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function db_query(string $sql, array $params = []): PDOStatement
{
    $stmt = tftc_pdo()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function db_all(string $sql, array $params = []): array
{
    return db_query($sql, $params)->fetchAll();
}

function db_one(string $sql, array $params = []): ?array
{
    $row = db_query($sql, $params)->fetch();
    return $row === false ? null : $row;
}

function db_value(string $sql, array $params = []): mixed
{
    $value = db_query($sql, $params)->fetchColumn();
    return $value === false ? null : $value;
}

function db_insert(string $sql, array $params = []): string
{
    db_query($sql, $params);
    return tftc_pdo()->lastInsertId();
}

function setting(string $key, ?string $default = null): ?string
{
    $row = db_one('SELECT v FROM settings WHERE k = ?', [$key]);
    return $row['v'] ?? $default;
}
