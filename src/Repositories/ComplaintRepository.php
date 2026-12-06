<?php

declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Repositories;

use Andre\CanalDeDenuncias\Dto\NewComplaint;
use PDO;

final class ComplaintRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function create(NewComplaint $complaint): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO complaints
            (uuid, title, description, category_id, access_password_hash, reporter_name, reporter_email)
            VALUES
            (:uuid, :title, :description, :category_id, :access_password_hash, :reporter_name, :reporter_email)',
        );

        $stmt->execute([
            'uuid' => $complaint->uuid,
            'title' => $complaint->title,
            'description' => $complaint->description,
            'category_id' => $complaint->categoryId,
            'access_password_hash' => $complaint->accessPasswordHash,
            'reporter_name' => $complaint->reporterName,
            'reporter_email' => $complaint->reporterEmail,
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}
