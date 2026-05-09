<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Views\ErrorView;
use App\Views\SuccessView;
use Psr\Http\Message\ResponseInterface as Response;

class JsonResponse
{
    public static function success(Response $response, string $message, mixed $data = null, int $status = 200): Response
    {
        return SuccessView::render($response, $message, $data, $status);
    }

    public static function error(Response $response, string $message, int $status = 400): Response
    {
        return ErrorView::render($response, $message, $status);
    }
}
