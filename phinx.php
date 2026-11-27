<?php

declare(strict_types=1);

/**
 * Configuração do Phinx.
 *
 * Usamos phinx.php (em vez de phinx.yml) para poder ler as credenciais das
 * variáveis de ambiente. Dentro do container, o docker-compose injeta o .env
 * via "env_file", então getenv() já enxerga DB_HOST, DB_NAME etc.
 * Assim nenhuma senha fica versionada no repositório.
 */

$env = static function (string $key, ?string $default = null): string {
    $value = getenv($key);

    if ($value === false || $value === '') {
        if ($default === null) {
            throw new RuntimeException("Variável de ambiente obrigatória não definida: {$key}");
        }

        return $default;
    }

    return $value;
};

return [
    'paths' => [
        'migrations' => '%%PHINX_CONFIG_DIR%%/database/migrations',
        'seeds' => '%%PHINX_CONFIG_DIR%%/database/seeds',
    ],

    // Flags que mudam comportamentos padrão do Phinx 0.16:
    'feature_flags' => [
        // Por padrão o Phinx cria colunas NULL. Invertendo, toda coluna é
        // NOT NULL a menos que a migration diga 'null' => true explicitamente.
        'column_null_default' => false,
        // addTimestamps() passa a criar DATETIME em vez de TIMESTAMP
        // (TIMESTAMP no MySQL estoura em 2038 e é afetado pelo fuso da sessão).
        'add_timestamps_use_datetime' => true,
    ],

    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => 'development',

        'development' => [
            'adapter' => 'mysql',
            'host' => $env('DB_HOST', 'database'),
            'port' => (int) $env('DB_PORT', '3306'),
            'name' => $env('DB_NAME'),
            'user' => $env('DB_USER'),
            'pass' => $env('DB_PASSWORD'),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_0900_ai_ci',
        ],
    ],

    'version_order' => 'creation',
];
