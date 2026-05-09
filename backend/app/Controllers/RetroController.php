<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\JsonResponse;
use App\Services\RetroService;
use App\Validators\RetroValidator;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class RetroController
{
    public function __construct(private RetroService $service, private RetroValidator $validator) {}
    public function create(Request $request, Response $response): Response { $d=(array)$request->getParsedBody();$this->validator->validate($d);$id=$this->service->create($d);return JsonResponse::success($response,'Operación exitosa',['id'=>$id],201); }
    public function bySprint(Request $request, Response $response, array $args): Response { return JsonResponse::success($response,'Operación exitosa',$this->service->bySprint((int)$args['sprintId'])); }
    public function pending(Request $request, Response $response): Response { return JsonResponse::success($response,'Operación exitosa',$this->service->pending()); }
    public function complete(Request $request, Response $response, array $args): Response { $this->service->complete((int)$args['id']); return JsonResponse::success($response,'Operación exitosa'); }
    public function update(Request $request, Response $response, array $args): Response { $d=(array)$request->getParsedBody();$this->validator->validate($d);$this->service->update((int)$args['id'],$d);return JsonResponse::success($response,'Operación exitosa'); }
    public function delete(Request $request, Response $response, array $args): Response { $this->service->delete((int)$args['id']); return JsonResponse::success($response,'Operación exitosa'); }
    public function statistics(Request $request, Response $response): Response { return JsonResponse::success($response,'Operación exitosa',$this->service->stats()); }
}
