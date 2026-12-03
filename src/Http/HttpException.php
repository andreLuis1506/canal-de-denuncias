<?php

declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Http;

use RuntimeException;
use Throwable;

/**
 * Erro que deve virar uma resposta HTTP 4xx.
 * ATENÇÃO: a mensagem é PÚBLICA (vai para o cliente). Nunca coloque detalhes internos nela.
 */
final class HttpException extends RuntimeException
{
    public function __construct(
        public readonly int $status,
        string $message,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    public static function badRequest(string $message, ?Throwable $previous = null): self
    {
        return new self(400, $message, $previous);
    }

    public static function notFound(string $message): self
    {
        return new self(404, $message);
    }

    public static function methodNotAllowed(string $message): self
    {
        return new self(405, $message);
    }
}
