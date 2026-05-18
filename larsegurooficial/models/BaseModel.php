<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

if (!function_exists('model_connection')) {
    function model_connection(?PDO $connection = null): PDO
    {
        return $connection instanceof PDO ? $connection : db_connection();
    }
}

if (!function_exists('model_filter_fillable')) {
    function model_filter_fillable(array $data, array $fillable): array
    {
        return array_intersect_key($data, array_flip($fillable));
    }
}

if (!function_exists('model_sanitize_order_by')) {
    function model_sanitize_order_by(string $orderBy): string
    {
        if (!preg_match('/^[a-zA-Z0-9_,\s]+$/', $orderBy)) {
            throw new InvalidArgumentException('O criterio de ordenacao fornecido nao e valido.');
        }

        return $orderBy;
    }
}

if (!function_exists('model_find_all')) {
    function model_find_all(string $table, ?string $orderBy = null, ?PDO $connection = null): array
    {
        $sql = 'SELECT * FROM ' . $table;

        if ($orderBy !== null && trim($orderBy) !== '') {
            $sql .= ' ORDER BY ' . model_sanitize_order_by($orderBy);
        }

        return model_connection($connection)->query($sql)->fetchAll();
    }
}

if (!function_exists('model_find_by_id')) {
    function model_find_by_id(string $table, string $primaryKey, int $id, ?PDO $connection = null): ?array
    {
        $statement = model_connection($connection)->prepare(
            'SELECT * FROM ' . $table . ' WHERE ' . $primaryKey . ' = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $result = $statement->fetch();

        return $result !== false ? $result : null;
    }
}

if (!function_exists('model_create')) {
    function model_create(string $table, array $fillable, array $data, ?PDO $connection = null): int
    {
        $pdo = model_connection($connection);
        $payload = model_filter_fillable($data, $fillable);

        if ($payload === []) {
            throw new InvalidArgumentException('Nenhum campo valido foi fornecido para insercao.');
        }

        $columns = array_keys($payload);
        $placeholders = array_map(static fn(string $column): string => ':' . $column, $columns);
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $statement = $pdo->prepare($sql);
        $statement->execute($payload);

        return (int) $pdo->lastInsertId();
    }
}

if (!function_exists('model_update')) {
    function model_update(string $table, string $primaryKey, array $fillable, int $id, array $data, ?PDO $connection = null): bool
    {
        $payload = model_filter_fillable($data, $fillable);

        if ($payload === []) {
            throw new InvalidArgumentException('Nenhum campo valido foi fornecido para atualizacao.');
        }

        $assignments = [];
        foreach (array_keys($payload) as $column) {
            $assignments[] = $column . ' = :' . $column;
        }

        $payload['model_id'] = $id;
        $sql = sprintf(
            'UPDATE %s SET %s WHERE %s = :model_id',
            $table,
            implode(', ', $assignments),
            $primaryKey
        );

        $statement = model_connection($connection)->prepare($sql);
        return $statement->execute($payload);
    }
}

if (!function_exists('model_delete')) {
    function model_delete(string $table, string $primaryKey, int $id, ?PDO $connection = null): bool
    {
        $statement = model_connection($connection)->prepare(
            'DELETE FROM ' . $table . ' WHERE ' . $primaryKey . ' = :id'
        );

        return $statement->execute(['id' => $id]);
    }
}

if (!function_exists('model_fetch_one')) {
    function model_fetch_one(string $sql, array $params = [], ?PDO $connection = null): ?array
    {
        $statement = model_connection($connection)->prepare($sql);
        $statement->execute($params);
        $result = $statement->fetch();

        return $result !== false ? $result : null;
    }
}

if (!function_exists('model_fetch_all_rows')) {
    function model_fetch_all_rows(string $sql, array $params = [], ?PDO $connection = null): array
    {
        $statement = model_connection($connection)->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }
}

if (!function_exists('model_execute')) {
    function model_execute(string $sql, array $params = [], ?PDO $connection = null): bool
    {
        $statement = model_connection($connection)->prepare($sql);
        return $statement->execute($params);
    }
}
