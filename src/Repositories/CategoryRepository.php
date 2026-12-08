<?php

declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Repositories;

use PDO;

final class CategoryRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * Informa se a cateria existe e está ativa.
     */
    public function existNActive(int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM categories WHERE id = :id AND active = 1');
        $stmt->execute(['id' => $id]);

        return $stmt->fetchColumn() !== false;
    }
}
