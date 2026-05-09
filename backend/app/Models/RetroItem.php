<?php

declare(strict_types=1);

namespace App\Models;

class RetroItem
{
    public function __construct(
        public ?int $id,
        public int $sprint_id,
        public string $categoria,
        public string $descripcion,
        public ?bool $cumplida = null,
        public ?string $fecha_revision = null
    ) {
    }
}
