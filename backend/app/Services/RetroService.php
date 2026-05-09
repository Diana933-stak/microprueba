<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\HttpException;
use App\Repositories\RetroRepository;
use App\Repositories\SprintRepository;

class RetroService
{
    public function __construct(private RetroRepository $repo, private SprintRepository $sprintRepo) {}
    private function ensureSprint(int $id): void { if (!$this->sprintRepo->find($id)) throw new HttpException('Sprint existente requerido',422); }
    public function create(array $d): int { $this->ensureSprint((int)$d['sprint_id']); return $this->repo->create($d); }
    public function bySprint(int $s): array { $this->ensureSprint($s); return $this->repo->bySprint($s); }
    public function pending(): array { return $this->repo->pendingActions(); }
    public function complete(int $id): void { $this->repo->complete($id); }
    public function update(int $id,array $d): void { $this->ensureSprint((int)$d['sprint_id']); $this->repo->update($id,$d); }
    public function delete(int $id): void { $this->repo->delete($id); }
    public function stats(): array { return $this->repo->statistics(); }
}
