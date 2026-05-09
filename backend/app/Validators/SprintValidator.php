<?php

declare(strict_types=1);

namespace App\Validators;

use App\Exceptions\HttpException;

class SprintValidator
{
    public function validate(array $data): void
    {
        if (empty($data['nombre'])) {
            throw new HttpException('Nombre sprint obligatorio', 422);
        }
        if (empty($data['fecha_inicio']) || empty($data['fecha_fin'])) {
            throw new HttpException('Fechas obligatorias', 422);
        }
        if (strtotime($data['fecha_inicio']) >= strtotime($data['fecha_fin'])) {
            throw new HttpException('Fecha inicio debe ser menor a fecha fin', 422);
        }
    }
}
