<?php

declare(strict_types=1);

namespace App\Models;

class Sprint
{
    public function __construct(
        public ?int $id,
        public string $nombre,
        public string $fecha_inicio,
        public string $fecha_fin
    ) {
    }
}
