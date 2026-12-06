<?php

declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Http;

use JsonException;

final readonly class Request
{
    public function __construct(
        public string $method,
        public string $path,
        public string $contentType,
        public string $body,
    ) {}

    public static function fromGlobals(): self
    {
        $url = $_SERVER['REQUEST_URI'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $contentType = explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0];
        $contentType = strtolower(trim($contentType));
        $body = file_get_contents('php://input');

        if ($body === false) {
            $body = '';
        }

        $path = parse_url($url, PHP_URL_PATH);

        if (!is_string($path)) {
            $path = '/';
        }

        return new self(
            method: $method,
            path: $path,
            contentType: $contentType,
            body: $body,
        );
    }

    /**
     * @return array<mixed>
     */
    public function json(): array
    {

        if ($this->contentType !== 'application/json') {
            throw new HttpException(415, 'Content-Type inválido. Deve ser application/json.');
        }

        try {
            $data = json_decode($this->body, associative: true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw HttpException::badRequest('JSON inválido.', $e);
        }

        if (!is_array($data)) {
            throw HttpException::badRequest('O corpo da requisição deve ser um objeto JSON.');
        }

        return $data;
    }
}
