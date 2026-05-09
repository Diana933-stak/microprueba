<?php

declare(strict_types=1);

namespace App\Validators;

use App\Exceptions\HttpException;

class RetroValidator
{
    private array $allowed = ['accion', 'logro', 'impedimento', 'comentario', 'otro'];

    public function validate(array $data): void
    {
        if (empty($data['sprint_id'])) {
            throw new HttpException('Sprint existente requerido', 422);
        }
        if (empty($data['categoria']) || !in_array($data['categoria'], $this->allowed, true)) {
            throw new HttpException('Categoría inválida', 422);
        }
        if (empty($data['descripcion'])) {
            throw new HttpException('Descripción obligatoria', 422);
        }
    }
}
