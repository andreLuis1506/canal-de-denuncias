<?php


declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Security;

use SensitiveParameter;

final class AccessPasswordGenerator
{
    // Sem I, O, 0 e 1: são fáceis de confundir quando o relator anota à mão.
    // 32 símbolos x 16 posições = 80 bits de entropia.
    private const string ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    private const int LENGTH = 16;
    private const int GROUP_SIZE = 4;

    /**
     * Gera uma senha aleatória no formato XXXX-XXXX-XXXX-XXXX (para exibir ao relator).
     */

    public static function generate(): string
    {
        $lastIndex = strlen(self::ALPHABET) - 1;
        $raw = '';

        for ($i = 0; $i < self::LENGTH; $i++) {
            $raw .= self::ALPHABET[random_int(0, $lastIndex)];
        }

        return implode('-', str_split($raw, self::GROUP_SIZE));
    }

    /**
    * Forma canônica (sem hífens/espaços, em maiúsculas). É ESTA forma que vai
    * para o password_hash e para o password_verify.
    */

    public static function normalize(#[SensitiveParameter] string $password): string
    {
        return strtoupper(str_replace(['-', ' '], '', trim($password)));
    }
}
