<?php

declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Database;

use PDO;
use RuntimeException;
use SensitiveParameter;

final class Connection
{
    public static function fromEnvironment(): PDO
    {
        return self::create(
            host: self::env('DB_HOST'),
            port: (int) self::env('DB_PORT'),
            database: self::env('DB_NAME'),
            user: self::env('DB_USER'),
            password: self::env('DB_PASSWORD'),
        );
    }

    public static function create(
        string $host,
        int $port,
        string $database,
        string $user,
        #[SensitiveParameter]
        string $password,
    ): PDO {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $database);

        return new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    private static function env(string $name): string
    {
        $value = getenv($name);

        if ($value === false || $value === '') {
            throw new RuntimeException("Variável de ambiente obrigatória não definida: {$name}");
        }

        return $value;
    }
}
