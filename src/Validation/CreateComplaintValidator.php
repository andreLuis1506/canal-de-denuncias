<?php

declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Validation;

use Andre\CanalDeDenuncias\Dto\CreateComplaintInput;

final class CreateComplaintValidator
{
    private const int TITLE_MAX_LENGTH = 200;
    private const int DESCRIPTION_MAX_LENGTH = 5000;
    private const int NAME_MAX_LENGTH = 120;
    private const int EMAIL_MAX_LENGTH = 180;

    /**
    * Valida o corpo do JSON e devolve os dados já limpos. Lança ValidationException
    * com TODOS os erros de uma vez.
    *
    * Só lê as chaves da allowlist abaixo: qualquer outra (status, priority,
    * assigned_user_id, uuid...) é ignorada, para o cliente não definir esses campos.
    *
    * @param array<mixed> $input
    */

    public function validate(array $input): CreateComplaintInput
    {
        $errors = [];

        $title = $this->requiredText($input['title'] ?? null, self::TITLE_MAX_LENGTH, 'title', $errors);
        $description = $this->requiredText($input['description'] ?? null, self::DESCRIPTION_MAX_LENGTH, 'description', $errors);
        $reporterName = $this->optionalText($input['reporter_name'] ?? null, self::NAME_MAX_LENGTH, 'reporter_name', $errors);
        $reporterEmail = $this->optionalText($input['reporter_email'] ?? null, self::EMAIL_MAX_LENGTH, 'reporter_email', $errors);

        if ($reporterEmail !== null && !isset($errors['reporter_email']) && filter_var($reporterEmail, FILTER_VALIDATE_EMAIL) === false) {
            $errors['reporter_email'] = 'O e-mail do relator é inválido.';
        }

        $rawCategoryId = $input['category_id'] ?? null;
        $categoryId = is_int($rawCategoryId) && $rawCategoryId > 0 ? $rawCategoryId : 0;

        if ($categoryId === 0) {
            $errors['category_id'] = 'A categoria é inválida.';
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        return new CreateComplaintInput($title, $description, $categoryId, $reporterName, $reporterEmail);
    }

    /**
    * Texto obrigatório. Em caso de erro, registra a mensagem e devolve '' (o
    * validate() lança a exceção no final, então esse valor nunca é usado).
    *
    * @param array<string, string> $errors
    */
    private function requiredText(mixed $value, int $max, string $field, array  &$errors): string
    {
        if ($value === null) {
            $errors[$field] = 'Campo é obrigatório.';
            return '';
        }

        if (!is_string($value)) {
            $errors[$field] = 'Deve ser texto.';
            return '';
        }

        $text = trim($value);

        if ($text === '') {
            $errors[$field] = 'Campo é obrigatório.';
            return '';
        }

        if (mb_strlen($text) > $max) {
            $errors[$field] = "Máximo de {$max} caracteres.";
            return '';
        }

        return $text;
    }

    /**
     * Texto opcional: ausente, null ou vazio viram null (relator anônimo).
     *
     * @param array<string, string> $errors
     */
    private function optionalText(mixed $value, int $max, string $field, array  &$errors): ?string
    {
        if ($value === null) {
            return null;
        }

        if (!is_string($value)) {
            $errors[$field] = 'Deve ser texto.';
            return null;
        }

        $text = trim($value);

        if ($text === '') {
            return null;
        }

        if (mb_strlen($text) > $max) {
            $errors[$field] = "Máximo de {$max} caracteres.";
            return null;
        }

        return $text;
    }
}
