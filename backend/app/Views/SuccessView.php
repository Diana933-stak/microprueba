<?php

declare(strict_types=1);

namespace App\Views;

use Psr\Http\Message\ResponseInterface as Response;

class SuccessView
{
    public static function render(Response $response, string $message, mixed $data = null, int $status = 200): Response
    {
        return JsonView::render($response, [
            'success' => true,
            'message' => $message,
            'data' => $data ?? new \stdClass(),
        ], $status);
    }
}
