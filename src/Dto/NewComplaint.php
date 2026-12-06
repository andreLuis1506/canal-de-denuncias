<?php

declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Dto;

/**
 * Dados de uma denúncia nova, já validados e prontos para gravar.
 * Atenção: reporterName/reporterEmail identificam o relator. Nunca registre
 * este objeto em log nem em mensagem de erro.
 */
final readonly class NewComplaint
{
    public function __construct(
        public string $uuid,
        public string $title,
        public string $description,
        public int $categoryId,
        public string $accessPasswordHash,
        public ?string $reporterName = null,
        public ?string $reporterEmail = null,
    ) {}
}
