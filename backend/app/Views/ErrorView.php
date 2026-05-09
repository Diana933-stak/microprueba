<?php

declare(strict_types=1);

namespace App\Views;

use Psr\Http\Message\ResponseInterface as Response;

class ErrorView
{
    public static function render(Response $response, string $message, int $status): Response
    {
        return JsonView::render($response, ['success' => false, 'message' => $message], $status);
    }
}
