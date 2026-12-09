<?php

declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Validation;

use RuntimeException;

/**
 * Entrada do usuário inválida. As mensagens por campo são PÚBLICAS (vão para o
 * cliente): escreva textos fixos e nunca inclua o valor que foi enviado.
 */
final class ValidationException extends RuntimeException
{
    /**
     * @param array<string, string> $errors campo => mensagem
     */
    public function __construct(public readonly array $errors)
    {
        parent::__construct('Dados inválidos.');
    }
}
