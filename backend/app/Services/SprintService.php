<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\HttpException;
use App\Repositories\SprintRepository;

class SprintService
{
    public function __construct(private SprintRepository $repo) {}
    public function create(array $data): array { $id=$this->repo->create($data); return $this->get($id); }
    public function list(): array { return $this->repo->all(); }
    public function get(int $id): array { $item=$this->repo->find($id); if(!$item) throw new HttpException('Sprint no encontrado',404); return $item; }
    public function update(int $id,array $d): array { $this->get($id); $this->repo->update($id,$d); return $this->get($id); }
    public function delete(int $id): void { $this->get($id); $this->repo->delete($id); }
}
