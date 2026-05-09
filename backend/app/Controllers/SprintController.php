<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\JsonResponse;
use App\Services\SprintService;
use App\Validators\SprintValidator;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class SprintController
{
    public function __construct(private SprintService $service, private SprintValidator $validator) {}
    public function create(Request $request, Response $response): Response { $d=(array)$request->getParsedBody();$this->validator->validate($d);return JsonResponse::success($response,'Operación exitosa',$this->service->create($d),201); }
    public function index(Request $request, Response $response): Response { return JsonResponse::success($response,'Operación exitosa',$this->service->list()); }
    public function show(Request $request, Response $response, array $args): Response { return JsonResponse::success($response,'Operación exitosa',$this->service->get((int)$args['id'])); }
    public function update(Request $request, Response $response, array $args): Response { $d=(array)$request->getParsedBody();$this->validator->validate($d);return JsonResponse::success($response,'Operación exitosa',$this->service->update((int)$args['id'],$d)); }
    public function delete(Request $request, Response $response, array $args): Response { $this->service->delete((int)$args['id']); return JsonResponse::success($response,'Operación exitosa'); }
}
