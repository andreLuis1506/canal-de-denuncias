<?php

declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Http;

final readonly class JsonResponse
{
    /**
     * @param array<string, mixed> $data
     */
    public function __construct(
        public array $data,
        public int $status = 200,
    ) {
    }

    /**
     * @param array<string, string> $errors campo => mensagem
     */
    public static function error(int $status, string $message, array $errors = []): self
    {
        $data = ['message' => $message];

        if ($errors !== []) {
            $data['errors'] = $errors;
        }

        return new self($data, $status);
    }

    public function send(): void
    {
        $json = json_encode($this->data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

        http_response_code($this->status);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');

        echo $json;
    }
}
