<?php

declare(strict_types=1);

use App\Config\Database;
use App\Controllers\RetroController;
use App\Controllers\SprintController;
use App\Exceptions\HttpException;
use App\Helpers\JsonResponse;
use App\Middleware\CorsMiddleware;
use App\Repositories\RetroRepository;
use App\Repositories\SprintRepository;
use App\Services\RetroService;
use App\Services\SprintService;
use App\Validators\RetroValidator;
use App\Validators\SprintValidator;
use Dotenv\Dotenv;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$app = AppFactory::create();
$app->addBodyParsingMiddleware();
$app->add(new CorsMiddleware());

$pdo = Database::connection();
$sprintRepo = new SprintRepository($pdo);
$retroRepo = new RetroRepository($pdo);

$sprintController = new SprintController(new SprintService($sprintRepo), new SprintValidator());
$retroController = new RetroController(new RetroService($retroRepo, $sprintRepo), new RetroValidator());

(require __DIR__ . '/../app/Routes/api.php')($app, $sprintController, $retroController);

$errorMiddleware = $app->addErrorMiddleware((bool)($_ENV['APP_DEBUG'] ?? false), true, true);
$errorMiddleware->setDefaultErrorHandler(function ($request, Throwable $exception) use ($app) {
    $response = $app->getResponseFactory()->createResponse();
    $status = $exception instanceof HttpException ? $exception->getCode() : 500;
    $status = $status > 0 ? $status : 500;
    return JsonResponse::error($response, $exception->getMessage() ?: 'Error encontrado', $status);
});

$app->run();
