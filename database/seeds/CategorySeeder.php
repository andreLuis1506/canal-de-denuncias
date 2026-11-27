<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * Categorias iniciais. Rodar com: vendor/bin/phinx seed:run -s CategorySeeder
 *
 * Seeds NÃO são versionados no phinxlog como as migrations: podem ser
 * executados várias vezes. Por isso usamos INSERT IGNORE (apoiado no índice
 * único de description) para o seed ser idempotente.
 */
final class CategorySeeder extends AbstractSeed
{
    private const CATEGORIES = [
        'Assédio moral',
        'Assédio sexual',
        'Discriminação',
        'Fraude',
        'Corrupção',
        'Vazamento de dados',
        'Conflito de interesses',
        'Outros',
    ];

    public function run(): void
    {
        $stmt = $this->getAdapter()->getConnection()->prepare(
            'INSERT IGNORE INTO categories (description, active) VALUES (:description, 1)'
        );

        foreach (self::CATEGORIES as $description) {
            $stmt->execute(['description' => $description]);
        }
    }
}
