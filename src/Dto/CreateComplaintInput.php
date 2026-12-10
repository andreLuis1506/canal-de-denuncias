<?php

declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Dto;

/**
 * Entrada de "criar denúncia" já validada e normalizada (sem UUID nem senha, que o Service gera).
 * Atenção: reporterName/reporterEmail identificam o relator. Nunca registre este
 * objeto em log nem em mensagem de erro.
 */

final readonly class CreateComplaintInput
{
    public function __construct(
        public string $title,
        public string $description,
        public int $categoryId,
        public ?string $reporterName,
        public ?string $reporterEmail,
    ) {}
}
