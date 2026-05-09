<?php

declare(strict_types=1);

namespace App\Views;

use Psr\Http\Message\ResponseInterface as Response;

class JsonView
{
    public static function render(Response $response, array $payload, int $status = 200): Response
    {
        $response->getBody()->write((string) json_encode($payload, JSON_UNESCAPED_UNICODE));
        return $response->withHeader('Content-Type', 'application/json')->withStatus($status);
    }
}
